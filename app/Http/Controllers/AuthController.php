<?php

namespace App\Http\Controllers;

use App\Models\Membership;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function __construct(private CartService $cartService) {}

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $previousSessionId = $request->session()->getId();

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi tidak sesuai.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();
        $user = Auth::user();
        $this->cartService->mergeSessionCartToUser($user, $previousSessionId);

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'))
                ->with('success', "Selamat datang kembali, {$user->name}.");
        }

        return redirect()->intended(route('home'))
            ->with('success', "Selamat datang kembali, {$user->name}!");
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:100'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'join_member' => ['nullable', 'boolean'],
        ]);

        $previousSessionId = $request->session()->getId();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? 'Garut',
            'role' => 'customer',
            'password' => $validated['password'],
        ]);

        if ($request->boolean('join_member')) {
            Membership::create([
                'user_id' => $user->id,
                'member_code' => Membership::generateCode(),
                'status' => 'active',
                'discount_rate' => config('payment.member_discount_rate', 10),
                'joined_at' => now(),
                'notes' => 'Pendaftaran keanggotaan digital saat registrasi akun.',
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();
        $this->cartService->mergeSessionCartToUser($user, $previousSessionId);

        $msg = $request->boolean('join_member')
            ? 'Akun & Kartu Member Digital (Diskon 10%) berhasil diaktifkan!'
            : 'Registrasi akun berhasil. Selamat berbelanja di Zahra Bursa Kerudung!';

        return redirect()->route('home')->with('success', $msg);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah keluar dari akun.');
    }
}

