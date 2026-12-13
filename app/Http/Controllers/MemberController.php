<?php

namespace App\Http\Controllers;

use App\Models\Membership;
use Illuminate\Http\Request;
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

    public function register(Request $request)
    {
        $user = Auth::user()->load('membership');

        if ($user->membership) {
            if (! $user->membership->isActive()) {
                $user->membership->update([
                    'status' => 'active',
                    'joined_at' => $user->membership->joined_at ?? now(),
                ]);

                return redirect()->route('member.index')
                    ->with('success', 'Keanggotaan Anda sudah ada dan kini kembali aktif.');
            }

            return redirect()->route('member.index')
                ->with('success', 'Akun Anda sudah terdaftar sebagai member Zahra Bursa Kerudung.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:15'],
        ]);

        $user->update($validated);

        $membership = Membership::create([
            'user_id' => $user->id,
            'member_code' => Membership::generateCode(),
            'status' => 'active',
            'discount_rate' => config('payment.member_discount_rate', 10),
            'joined_at' => now(),
            'notes' => 'Pendaftaran mandiri melalui halaman Member.',
        ]);

        return redirect()->route('member.index')
            ->with('success', "Selamat! Pendaftaran member berhasil. ID Member Anda: {$membership->member_code}.");
    }

    public function verify(Request $request)
    {
        $validated = $request->validate([
            'member_code' => ['required', 'string', 'max:32'],
        ]);

        $code = strtoupper(trim($validated['member_code']));
        $user = Auth::user();

        // Validasi langsung ke tabel memberships, bukan hanya mengandalkan
        // relasi akun yang sedang login.
        $membership = Membership::whereRaw('UPPER(member_code) = ?', [$code])->first();

        if (! $membership) {
            throw ValidationException::withMessages([
                'member_code' => 'ID Member tidak ditemukan di database. Periksa kembali kode Anda.',
            ]);
        }

        if ((int) $membership->user_id !== (int) $user->id) {
            throw ValidationException::withMessages([
                'member_code' => 'ID Member ini terdaftar pada akun lain dan tidak dapat digunakan.',
            ]);
        }

        if (! $membership->isActive()) {
            $membership->update([
                'status' => 'active',
                'joined_at' => $membership->joined_at ?? now(),
            ]);
        }

        return redirect()->route('member.index')
            ->with('success', "ID Member {$membership->member_code} berhasil diverifikasi dan keanggotaan Anda aktif.");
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
