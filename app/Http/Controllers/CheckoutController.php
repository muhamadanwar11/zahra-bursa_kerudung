<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function __construct(
        private CartService $cartService,
        private OrderService $orderService
    ) {}

    public function index()
    {
        $user = Auth::user();
        $cart = $this->cartService->getCurrentCart();
        $summary = $this->cartService->summarize($cart, $user);

        if ($summary['items']->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja Anda masih kosong. Silakan pilih produk terlebih dahulu.');
        }

        $channels = [
            'va_bca' => 'Virtual Account BCA',
            'va_bni' => 'Virtual Account BNI',
            'va_bri' => 'Virtual Account BRI',
            'va_mandiri' => 'Mandiri Bill / Virtual Account',
            'qris' => 'QRIS (Semua E-Wallet & Mobile Banking)',
            'gopay' => 'GoPay',
            'dana' => 'DANA',
            'credit_card' => 'Kartu Kredit / Debit Online',
        ];

        $couriers = [
            'JNE Reguler' => 15000,
            'J&T Express' => 14000,
            'SiCepat REG' => 13000,
            'Kurir Lokal Garut' => 10000,
        ];

        return view('checkout.index', compact('user', 'summary', 'channels', 'couriers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:150'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'delivery_method' => ['required', 'in:shipping,pickup'],
            'shipping_address' => ['required_if:delivery_method,shipping', 'nullable', 'string', 'max:500'],
            'shipping_city' => ['required_if:delivery_method,shipping', 'nullable', 'string', 'max:100'],
            'shipping_postal_code' => ['nullable', 'string', 'max:15'],
            'courier' => ['required_if:delivery_method,shipping', 'nullable', 'string', 'max:60'],
            'payment_channel' => ['required', 'in:va_bca,va_bni,va_bri,va_mandiri,qris,gopay,dana,credit_card'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $user = Auth::user();
        $cart = $this->cartService->getCurrentCart();

        if (! $cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja masih kosong.');
        }

        $order = $this->orderService->createOrderFromCart($user, $cart, $validated);

        return redirect()->route('payment.show', $order)
            ->with('success', "Pesanan {$order->order_number} berhasil dibuat. Silakan selesaikan pembayaran.");
    }
}

