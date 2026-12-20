<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Membership;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = Membership::with(['user', 'processor'])->latest();

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('member_code', 'like', "%{$search}%")
                    ->orWhere('member_name', 'like', "%{$search}%")
                    ->orWhere('member_phone', 'like', "%{$search}%")
                    ->orWhere('member_email', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($source = $request->input('source')) {
            $query->where('registration_source', $source);
        }

        if ($payment = $request->input('payment_status')) {
            $query->where('payment_status', $payment);
        }

        $memberships = $query->paginate(15)->withQueryString();

        $stats = [
            'total' => Membership::count(),
            'active' => Membership::where('status', 'active')->count(),
            'offline' => Membership::where('registration_source', 'offline')->count(),
            'pending_payment' => Membership::where('payment_status', 'pending')->count(),
        ];

        return view('admin.members.index', compact('memberships', 'stats'));
    }

    public function create()
    {
        $users = User::where('role', 'customer')->doesntHave('membership')->orderBy('name')->get(['id', 'name', 'email', 'phone']);
        return view('admin.members.create', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_name' => ['required', 'string', 'max:150'],
            'member_phone' => ['required', 'string', 'max:30'],
            'member_email' => ['nullable', 'email', 'max:150'],
            'member_address' => ['nullable', 'string', 'max:500'],
            'member_code' => ['nullable', 'string', 'max:32', 'alpha_dash', Rule::unique('memberships', 'member_code')],
            'joined_at' => ['required', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:joined_at'],
            'registration_source' => ['required', 'in:online,offline'],
            'payment_status' => ['required', 'in:pending,paid,failed'],
            'payment_amount' => ['nullable', 'integer', 'min:0'],
            'payment_method' => ['nullable', 'string', 'max:30'],
            'payment_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
            'user_id' => ['nullable', 'integer', 'exists:users,id', Rule::unique('memberships', 'user_id')],
        ]);

        $joinedAt = Carbon::parse($validated['joined_at']);
        $expiresAt = !empty($validated['expires_at']) ? Carbon::parse($validated['expires_at']) : $joinedAt->copy()->addYear();
        $paymentStatus = $validated['payment_status'];
        $paid = $paymentStatus === 'paid';

        if ($paid && empty($validated['payment_amount'])) {
            $validated['payment_amount'] = 200000;
        }
        if ($paid && empty($validated['payment_date'])) {
            $validated['payment_date'] = $joinedAt->toDateString();
        }

        $status = $paid ? 'active' : 'pending';

        // Extra guard for duplicate by name+phone when no user linked and no code provided
        if (empty($validated['user_id'])) {
            $duplicate = Membership::whereNull('user_id')
                ->where('member_phone', $validated['member_phone'])
                ->whereRaw('LOWER(member_name) = ?', [mb_strtolower($validated['member_name'])])
                ->exists();
            if ($duplicate) {
                return back()->withInput()->withErrors(['member_phone' => 'Data member dengan nama dan nomor HP ini sudah terdaftar.']);
            }
        }

        $membership = Membership::create([
            'user_id' => $validated['user_id'] ?? null,
            'member_name' => $validated['member_name'],
            'member_phone' => $validated['member_phone'],
            'member_email' => $validated['member_email'] ?? null,
            'member_address' => $validated['member_address'] ?? null,
            'member_code' => $validated['member_code'] ? strtoupper(trim($validated['member_code'])) : Membership::generateCode(),
            'status' => $status,
            'registration_source' => $validated['registration_source'],
            'payment_status' => $paymentStatus,
            'payment_amount' => $validated['payment_amount'] ?? null,
            'payment_method' => $validated['payment_method'] ?? null,
            'payment_date' => !empty($validated['payment_date']) ? Carbon::parse($validated['payment_date']) : null,
            'processed_by' => Auth::id(),
            'discount_rate' => config('payment.member_discount_rate', 10),
            'joined_at' => $joinedAt,
            'expires_at' => $expiresAt,
            'notes' => $validated['notes'] ?? null,
        ]);

        $msg = $paid
            ? "Member {$membership->member_code} berhasil didaftarkan dan diaktifkan."
            : "Data member {$membership->member_code} berhasil disimpan (menunggu konfirmasi pembayaran).";

        return redirect()->route('admin.members.show', $membership)->with('success', $msg);
    }

    public function show(Membership $membership)
    {
        $membership->load(['user', 'processor']);
        $linkableUsers = User::where('role', 'customer')
            ->where(function ($q) use ($membership) {
                $q->doesntHave('membership');
                if ($membership->user_id) {
                    $q->orWhere('id', $membership->user_id);
                }
            })
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'phone']);

        return view('admin.members.show', compact('membership', 'linkableUsers'));
    }

    public function update(Request $request, Membership $membership)
    {
        $validated = $request->validate([
            'member_name' => ['required', 'string', 'max:150'],
            'member_phone' => ['required', 'string', 'max:30'],
            'member_email' => ['nullable', 'email', 'max:150'],
            'member_address' => ['nullable', 'string', 'max:500'],
            'member_code' => ['required', 'string', 'max:32', 'alpha_dash', Rule::unique('memberships', 'member_code')->ignore($membership->id)],
            'joined_at' => ['required', 'date'],
            'expires_at' => ['required', 'date', 'after_or_equal:joined_at'],
            'registration_source' => ['required', 'in:online,offline'],
            'payment_status' => ['required', 'in:pending,paid,failed'],
            'payment_amount' => ['nullable', 'integer', 'min:0'],
            'payment_method' => ['nullable', 'string', 'max:30'],
            'payment_date' => ['nullable', 'date'],
            'status' => ['required', 'in:active,pending,inactive'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        // Safety: don't activate without paid confirmation.
        if ($validated['status'] === 'active' && $validated['payment_status'] !== 'paid') {
            return back()->withInput()->withErrors(['status' => 'Membership tidak dapat diaktifkan sebelum pembayaran dikonfirmasi (status pembayaran harus Lunas).']);
        }
        if ($validated['payment_status'] === 'paid' && $validated['status'] === 'pending') {
            $validated['status'] = 'active';
        }

        $membership->update([
            'member_name' => $validated['member_name'],
            'member_phone' => $validated['member_phone'],
            'member_email' => $validated['member_email'] ?? null,
            'member_address' => $validated['member_address'] ?? null,
            'member_code' => strtoupper(trim($validated['member_code'])),
            'joined_at' => Carbon::parse($validated['joined_at']),
            'expires_at' => Carbon::parse($validated['expires_at']),
            'registration_source' => $validated['registration_source'],
            'payment_status' => $validated['payment_status'],
            'payment_amount' => $validated['payment_amount'] ?? null,
            'payment_method' => $validated['payment_method'] ?? null,
            'payment_date' => !empty($validated['payment_date']) ? Carbon::parse($validated['payment_date']) : null,
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('admin.members.show', $membership)->with('success', 'Data membership berhasil diperbarui.');
    }

    public function linkUser(Request $request, Membership $membership)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        $user = User::where('role', 'customer')->findOrFail($validated['user_id']);

        $existing = Membership::where('user_id', $user->id)->first();
        if ($existing && $existing->id !== $membership->id) {
            return back()->withErrors(['user_id' => 'Akun ini sudah memiliki membership lain. ID Member tidak boleh ganda.']);
        }

        if ($membership->user_id && (int) $membership->user_id !== (int) $user->id) {
            return back()->withErrors(['user_id' => 'Membership ini sudah terhubung ke akun lain. Lepaskan tautan lebih dulu bila diperlukan.']);
        }

        $membership->update([
            'user_id' => $user->id,
            'member_name' => $membership->member_name ?: $user->name,
            'member_phone' => $membership->member_phone ?: $user->phone,
            'member_email' => $membership->member_email ?: $user->email,
            'member_address' => $membership->member_address ?: $user->address,
        ]);

        return back()->with('success', "Membership {$membership->member_code} berhasil dihubungkan ke akun {$user->name}.");
    }

    public function unlinkUser(Membership $membership)
    {
        if (! $membership->user_id) {
            return back();
        }
        $membership->update(['user_id' => null]);
        return back()->with('success', 'Tautan akun website berhasil dilepas. Data membership tetap tersimpan.');
    }

    public function toggle(Request $request, Membership $membership)
    {
        $nextStatus = $membership->status === 'active' ? 'inactive' : 'active';
        if ($nextStatus === 'active' && $membership->payment_status !== 'paid') {
            return back()->with('error', 'Membership tidak dapat diaktifkan sebelum pembayaran dikonfirmasi lunas.');
        }

        $membership->update([
            'status' => $nextStatus,
            'joined_at' => $membership->joined_at ?? now(),
            'expires_at' => $membership->expires_at ?? now()->addYear(),
        ]);

        $label = $nextStatus === 'active' ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Keanggotaan {$membership->member_code} ({$membership->displayName()}) berhasil {$label}.");
    }
}
