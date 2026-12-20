<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Services\PaymentGatewayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function __construct(private PaymentGatewayService $paymentGatewayService) {}

    public function show(Order $order)
    {
        if ($order->user_id !== Auth::id() && ! Auth::user()->isAdmin()) {
            abort(403);
        }

        $order->load(['items', 'latestPayment', 'user.membership']);

        return view('payment.show', compact('order'));
    }

    /**
     * Simulate payment gateway webhook notification in Sandbox mode.
     */
    public function simulate(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id() && ! Auth::user()->isAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'transaction_status' => ['required', 'in:settlement,pending,expire,cancel'],
        ]);

        $payment = $order->latestPayment;
        if (! $payment) {
            return back()->with('error', 'Data transaksi payment gateway tidak ditemukan.');
        }

        $this->paymentGatewayService->handleCallback($payment, $validated['transaction_status'], [
            'simulation' => true,
            'triggered_by' => Auth::user()->email,
        ]);

        $order->refresh();
        $message = match ($validated['transaction_status']) {
            'settlement' => $order->delivery_method === 'shipping'
                ? 'Notifikasi Payment Gateway: Pembayaran produk LUNAS. Status pesanan diperbarui ke Menunggu Informasi Ongkir (admin akan menghubungi via WhatsApp).'
                : 'Notifikasi Payment Gateway: Pembayaran LUNAS! Status pesanan otomatis diperbarui ke Sedang Diproses.',
            'pending' => 'Status pembayaran tetap Menunggu Pembayaran.',
            'expire' => 'Notifikasi Payment Gateway: Pembayaran kedaluwarsa. Pesanan dibatalkan & stok dikembalikan.',
            'cancel' => 'Notifikasi Payment Gateway: Pembayaran dibatalkan. Pesanan dibatalkan & stok dikembalikan.',
        };

        return redirect()->route('payment.show', $order)->with('success', $message);
    }

    /**
     * Automated Payment Gateway Webhook / Callback Endpoint.
     */
    public function webhook(Request $request)
    {
        $validated = $request->validate([
            'payment_reference' => ['nullable', 'string'],
            'order_id' => ['nullable', 'string'],
            'transaction_status' => ['required', 'string'],
        ]);

        $payment = null;
        if (! empty($validated['payment_reference'])) {
            $payment = Payment::where('payment_reference', $validated['payment_reference'])->first();
        } elseif (! empty($validated['order_id'])) {
            $order = Order::where('order_number', $validated['order_id'])->first();
            $payment = $order?->latestPayment;
        }

        if (! $payment) {
            return response()->json(['message' => 'Transaksi pembayaran tidak ditemukan.'], 404);
        }

        $updated = $this->paymentGatewayService->handleCallback(
            $payment,
            $validated['transaction_status'],
            $request->all()
        );

        return response()->json([
            'status' => 'ok',
            'payment_reference' => $updated->payment_reference,
            'transaction_status' => $updated->transaction_status,
            'order_number' => $updated->order->order_number,
            'order_status' => $updated->order->status,
            'order_payment_status' => $updated->order->payment_status,
        ]);
    }
}

