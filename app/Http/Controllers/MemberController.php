<?php

namespace App\Http\Controllers;

use App\Models\Membership;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class MemberController extends Controller
{
    public function index()
    {
        $user = Auth::user()->load('membership');
        $totalDiscountSaved = (int) $user->orders()
            ->where('payment_status', 'paid')
            ->sum('discount_amount');
        $memberOrdersCount = $user->orders()
            ->whereNotNull('member_code_used')
            ->count();

        return view('member.index', compact('user', 'totalDiscountSaved', 'memberOrdersCount'));
    }

    public function showRegister()
    {
        $user = Auth::user()->load('membership');
        if ($user->hasActiveMembership()) {
            return redirect()->route('member.index');
        }

        return view('member.register', compact('user'));
    }

    public function showActivate()
    {
        $user = Auth::user()->load('membership');
        if ($user->hasActiveMembership()) {
            return redirect()->route('member.index');
        }

        return view('member.activate', compact('user'));
    }

    public function register(Request $request)
    {
        $user = Auth::user()->load('membership');

        if ($user->hasActiveMembership()) {
            return redirect()->route('member.index')
                ->with('success', 'Akun Anda sudah terdaftar sebagai member Zahra Bursa Kerudung.');
        }

        if ($user->membership) {
            return redirect()->route('member.activate.show')
                ->with('error', 'Data membership sudah ada untuk akun ini. Silakan gunakan aktivasi/verifikasi kartu member.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:15'],
            'payment_channel' => ['required', 'in:va_bca,va_bni,va_bri,va_mandiri,qris,gopay,dana,credit_card'],
        ]);

        $user->update(collect($validated)->except('payment_channel')->all());

        $reference = 'MBR-ZBK-' . now()->format('YmdHis') . '-' . strtoupper(substr((string) $user->id, 0, 4));
        $channel = $validated['payment_channel'];
        $paymentCode = match ($channel) {
            'va_bca' => '39010812' . str_pad((string) $user->id, 8, '0', STR_PAD_LEFT),
            'va_bni' => '88080812' . str_pad((string) $user->id, 8, '0', STR_PAD_LEFT),
            'va_bri' => '26215812' . str_pad((string) $user->id, 8, '0', STR_PAD_LEFT),
            'va_mandiri' => '70012812' . str_pad((string) $user->id, 8, '0', STR_PAD_LEFT),
            'qris' => 'QRIS-MBR-ZBK-' . strtoupper(substr(md5($user->id . microtime()), 0, 10)),
            'gopay' => 'GOPAY-MBR-' . str_pad((string) $user->id, 8, '0', STR_PAD_LEFT),
            'dana' => 'DANA-MBR-' . str_pad((string) $user->id, 8, '0', STR_PAD_LEFT),
            'credit_card' => 'CC-MBR-' . str_pad((string) $user->id, 8, '0', STR_PAD_LEFT),
            default => 'MBR-' . str_pad((string) $user->id, 8, '0', STR_PAD_LEFT),
        };

        session(['membership_registration' => [
            'reference' => $reference,
            'payment_channel' => $channel,
            'payment_code' => $paymentCode,
            'amount' => 200000,
            'status' => 'pending',
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? null,
            'postal_code' => $validated['postal_code'] ?? null,
            'created_at' => now()->toIso8601String(),
            'expires_at' => now()->addHours(24)->toIso8601String(),
        ]]);

        return redirect()->route('member.payment.show')
            ->with('success', 'Pendaftaran diterima. Selesaikan pembayaran untuk mengaktifkan keanggotaan.');
    }

    public function showPayment()
    {
        $user = Auth::user()->load('membership');
        if ($user->hasActiveMembership()) {
            return redirect()->route('member.index');
        }

        $registration = session('membership_registration');
        if (! $registration) {
            return redirect()->route('member.register.show')
                ->with('error', 'Silakan lengkapi pendaftaran member terlebih dahulu.');
        }

        if (($registration['status'] ?? 'pending') === 'pending' && ! empty($registration['expires_at'])) {
            if (now()->greaterThan(Carbon::parse($registration['expires_at']))) {
                $registration['status'] = 'expired';
                session(['membership_registration' => $registration]);
            }
        }

        return view('member.payment', compact('user', 'registration'));
    }

    public function simulatePayment(Request $request)
    {
        $user = Auth::user()->load('membership');
        if ($user->hasActiveMembership()) {
            session()->forget('membership_registration');
            return redirect()->route('member.index');
        }

        $registration = session('membership_registration');
        if (! $registration) {
            return redirect()->route('member.register.show')
                ->with('error', 'Data pendaftaran tidak ditemukan. Silakan ulangi pendaftaran.');
        }

        $validated = $request->validate([
            'transaction_status' => ['required', 'in:settlement,pending,expire,cancel'],
        ]);

        $status = $validated['transaction_status'];

        if ($status === 'pending') {
            $registration['status'] = 'pending';
            session(['membership_registration' => $registration]);
            return redirect()->route('member.payment.show')
                ->with('success', 'Status pembayaran masih menunggu. Silakan selesaikan pembayaran.');
        }

        if (in_array($status, ['expire', 'cancel'], true)) {
            $registration['status'] = $status === 'expire' ? 'expired' : 'failed';
            session(['membership_registration' => $registration]);
            $message = $status === 'expire'
                ? 'Pembayaran pendaftaran member kedaluwarsa. Anda dapat mengulang pendaftaran.'
                : 'Pembayaran pendaftaran member dibatalkan. Anda dapat mengulang pendaftaran.';
            return redirect()->route('member.payment.show')->with('error', $message);
        }

        // Settlement: verifikasi server-side & aktivasi idempotent.
        $existing = $user->membership;
        if ($existing && $existing->isActive()) {
            session()->forget('membership_registration');
            return redirect()->route('member.index');
        }

        $reference = (string) ($registration['reference'] ?? '');
        $alreadyProcessed = $existing && is_string($existing->notes) && $reference !== '' && str_contains($existing->notes, $reference) && $existing->isActive();
        if ($alreadyProcessed) {
            session()->forget('membership_registration');
            return redirect()->route('member.index');
        }

        $membership = Membership::updateOrCreate(
            ['user_id' => $user->id],
            [
                'member_code' => $existing?->member_code ?: Membership::generateCode(),
                'status' => 'active',
                'discount_rate' => config('payment.member_discount_rate', 10),
                'joined_at' => $existing?->joined_at ?: now(),
                'expires_at' => now()->addYear(),
                'notes' => 'Pendaftaran member baru (Rp200.000) terverifikasi. Ref: ' . $reference,
            ]
        );

        $registration['status'] = 'paid';
        $registration['paid_at'] = now()->toIso8601String();
        $registration['member_code'] = $membership->member_code;
        session(['membership_registration' => $registration]);
        session()->forget('membership_registration');

        return redirect()->route('member.index')
            ->with('success', 'Pembayaran berhasil diverifikasi. Keanggotaan Anda kini aktif.');
    }

    public function verify(Request $request)
    {
        $validated = $request->validate([
            'member_code' => ['required', 'string', 'max:32'],
        ]);

        $code = strtoupper(trim($validated['member_code']));
        $user = Auth::user();

        $membership = Membership::whereRaw('UPPER(member_code) = ?', [$code])->first();

        if (! $membership) {
            throw ValidationException::withMessages([
                'member_code' => 'ID Member tidak ditemukan. Periksa kembali kode pada kartu Anda.',
            ]);
        }

        if ((int) $membership->user_id !== (int) $user->id) {
            throw ValidationException::withMessages([
                'member_code' => 'ID Member ini terdaftar pada akun lain dan tidak dapat digunakan.',
            ]);
        }

        // Aktivasi kartu fisik lama: pertahankan joined_at/masa berlaku asli.
        if (! $membership->isActive()) {
            $updates = ['status' => 'active'];
            if (! $membership->joined_at) {
                $updates['joined_at'] = now();
            }
            if ($membership->expires_at && $membership->expires_at->isPast()) {
                $updates['expires_at'] = now()->addYear();
            }
            $membership->update($updates);
        }

        return redirect()->route('member.index')
            ->with('success', "Kartu member {$membership->member_code} berhasil diaktifkan.");
    }

    public function verifyCard(string $code)
    {
        $code = strtoupper(trim($code));
        $membership = Membership::with('user:id,name')->whereRaw('UPPER(member_code) = ?', [$code])->first();

        if (! $membership) {
            return response()->json(['valid' => false, 'message' => 'Kartu member tidak ditemukan.'], 404);
        }

        $isActive = $membership->isActive();

        return response()->json([
            'valid' => $isActive,
            'store' => 'Zahra Bursa Kerudung',
            'member_code' => $membership->member_code,
            'member_name' => $membership->user?->name,
            'status' => $isActive ? 'active' : $membership->status,
            'discount_rate' => (float) $membership->discount_rate,
            'joined_at' => optional($membership->joined_at)->toDateString(),
            'expires_at' => optional($membership->expires_at)->toDateString(),
            'checked_at' => now()->toIso8601String(),
        ]);
    }

    public function activate(Request $request)
    {
        // Backward-compatible endpoint: behave like register for users without membership.
        $user = Auth::user()->load('membership');
        if ($user->membership) {
            if (! $user->membership->isActive()) {
                $user->membership->update([
                    'status' => 'active',
                    'joined_at' => $user->membership->joined_at ?? now(),
                ]);
                return redirect()->route('member.index')->with('success', 'Kartu Member Digital Anda kembali aktif!');
            }
            return redirect()->route('member.index')->with('success', 'Anda sudah terdaftar sebagai Member Digital Zahra Bursa Kerudung.');
        }

        $membership = Membership::create([
            'user_id' => $user->id,
            'member_code' => Membership::generateCode(),
            'status' => 'active',
            'discount_rate' => config('payment.member_discount_rate', 10),
            'joined_at' => now(),
            'notes' => 'Aktivasi mandiri melalui portal Keanggotaan Digital.',
        ]);

        return redirect()->route('member.index')->with('success', "Selamat! Kartu Member Digital {$membership->member_code} aktif dengan diskon 10%.");
    }

    public function profile()
    {
        $user = Auth::user()->load('membership');

        $ordersCount = $user->orders()->count();
        $completedOrdersCount = $user->orders()->where('status', 'completed')->count();
        $totalSpent = (int) $user->orders()
            ->where('payment_status', 'paid')
            ->sum('total_amount');

        return view('member.profile', compact(
            'user',
            'ordersCount',
            'completedOrdersCount',
            'totalSpent',
        ));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:15'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? null,
            'postal_code' => $validated['postal_code'] ?? null,
        ];

        if ($request->hasFile('avatar')) {
            $previousAvatar = $user->avatar_path;
            $data['avatar_path'] = $request->file('avatar')->store('avatars', 'public');

            if ($previousAvatar && ! str_starts_with($previousAvatar, 'http')) {
                Storage::disk('public')->delete($previousAvatar);
            }
        }

        // Selalu update instance user yang sedang login agar tidak pernah
        // menyentuh akun pelanggan lain.
        $user->update($data);

        return redirect()->route('member.profile')
            ->with('success', 'Profil dan foto akun berhasil diperbarui.');
    }
}
