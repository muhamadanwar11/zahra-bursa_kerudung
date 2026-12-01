<?php

namespace App\Http\Controllers;

use App\Models\Membership;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

    public function activate(Request $request)
    {
        $user = Auth::user();

        if ($user->membership) {
            if ($user->membership->status !== 'active') {
                $user->membership->update([
                    'status' => 'active',
                    'joined_at' => $user->membership->joined_at ?? now(),
                ]);

                return redirect()->route('member.index')
                    ->with('success', 'Kartu Member Digital Anda kembali aktif! Nikmati diskon 10% otomatis.');
            }

            return redirect()->route('member.index')
                ->with('success', 'Anda sudah terdaftar sebagai Member Digital Zahra Bursa Kerudung.');
        }

        $membership = Membership::create([
            'user_id' => $user->id,
            'member_code' => Membership::generateCode(),
            'status' => 'active',
            'discount_rate' => config('payment.member_discount_rate', 10),
            'joined_at' => now(),
            'notes' => 'Aktivasi mandiri melalui portal Keanggotaan Digital.',
        ]);

        return redirect()->route('member.index')
            ->with('success', "Selamat! Kartu Member Digital {$membership->member_code} aktif dengan diskon 10%.");
    }

    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:15'],
        ]);

        Auth::user()->update($validated);

        return redirect()->route('member.index')->with('success', 'Profil & alamat pengiriman berhasil diperbarui.');
    }
}

