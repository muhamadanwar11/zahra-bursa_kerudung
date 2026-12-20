<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function __construct(private OrderService $orderService) {}

    public function index(Request $request)
    {
        $query = Order::with(['user', 'items', 'latestPayment'])->latest();

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($paymentStatus = $request->input('payment_status')) {
            $query->where('payment_status', $paymentStatus);
        }

        $orders = $query->paginate(12)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user.membership', 'items.product', 'payments', 'latestPayment', 'statusHistories.user']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending_payment,processing,shipped,completed,cancelled'],
            'tracking_number' => ['nullable', 'string', 'max:80'],
        ]);

        $order->loadMissing('latestPayment');

        $gatewayStatus = strtolower((string) ($order->latestPayment?->transaction_status ?? ''));
        $paymentConfirmed = $order->payment_status === 'paid' || in_array($gatewayStatus, ['settlement', 'capture'], true);

        if ($paymentConfirmed && $validated['status'] === 'pending_payment') {
            return redirect()->route('admin.orders.show', $order)
                ->with('error', 'Pesanan yang sudah dibayar tidak dapat dikembalikan ke status Menunggu Pembayaran.');
        }

        if ($order->status === 'cancelled' && $validated['status'] !== 'cancelled') {
            return redirect()->route('admin.orders.show', $order)
                ->with('error', 'Pesanan yang dibatalkan tidak dapat diubah ke status lain.');
        }

        $previousStatus = $order->status;
        $trackingChanged = ($validated['tracking_number'] ?? $order->tracking_number) !== $order->tracking_number;

        $order->update([
            'status' => $validated['status'],
            'tracking_number' => $validated['tracking_number'] ?? $order->tracking_number,
        ]);

        if ($validated['status'] === 'cancelled' && $previousStatus !== 'cancelled') {
            $this->orderService->restoreStockForOrder($order, 'Pesanan dibatalkan oleh Admin');
        }

        if ($previousStatus !== $validated['status'] || $trackingChanged) {
            $noteParts = [];
            if ($previousStatus !== $validated['status']) {
                $noteParts[] = 'Status diperbarui oleh admin.';
            }
            if ($trackingChanged) {
                $noteParts[] = 'Nomor resi diperbarui.';
            }
            OrderStatusHistory::create([
                'order_id' => $order->id,
                'user_id' => Auth::id(),
                'from_status' => $previousStatus,
                'to_status' => $validated['status'],
                'note' => implode(' ', $noteParts),
            ]);
        }

        return redirect()->route('admin.orders.show', $order)
            ->with('success', "Status pesanan {$order->order_number} diperbarui menjadi {$order->statusLabel()}.");
    }
}

