<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(
        private CartService $cartService,
        private PaymentGatewayService $paymentGatewayService
    ) {}

    public function createOrderFromCart(User $user, Cart $cart, array $data): Order
    {
        $cart->load('items.product', 'items.variant');

        if ($cart->items->isEmpty()) {
            throw ValidationException::withMessages([
                'cart' => 'Keranjang belanja masih kosong.',
            ]);
        }

        return DB::transaction(function () use ($user, $cart, $data) {
            $subtotal = 0;
            $preparedItems = [];

            foreach ($cart->items as $cartItem) {
                $variant = ProductVariant::with('product')
                    ->whereKey($cartItem->product_variant_id)
                    ->lockForUpdate()
                    ->first();

                if (! $variant || ! $variant->is_active || ! $variant->product || ! $variant->product->is_active) {
                    throw ValidationException::withMessages([
                        'cart' => 'Salah satu produk di keranjang sudah tidak tersedia.',
                    ]);
                }

                if ($variant->stock < $cartItem->quantity) {
                    throw ValidationException::withMessages([
                        'cart' => "Stok {$variant->product->name} ({$variant->color_name}) tersisa {$variant->stock} pcs.",
                    ]);
                }

                $unitPrice = (int) $variant->product->price;
                $lineTotal = $unitPrice * $cartItem->quantity;
                $subtotal += $lineTotal;

                $preparedItems[] = [
                    'variant' => $variant,
                    'quantity' => $cartItem->quantity,
                    'unit_price' => $unitPrice,
                    'line_total' => $lineTotal,
                ];
            }

            $isMember = $user->hasActiveMembership();
            $discountRate = $isMember ? $user->memberDiscountRate() : 0.0;
            $discountAmount = $isMember ? (int) round($subtotal * ($discountRate / 100)) : 0;

            $deliveryMethod = $data['delivery_method'] ?? 'shipping';
            $shippingCost = $deliveryMethod === 'pickup' ? 0 : $this->calculateShippingCost($data['courier'] ?? 'JNE Reguler');
            $totalAmount = max(0, $subtotal - $discountAmount + $shippingCost);

            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id' => $user->id,
                'customer_name' => $data['customer_name'],
                'customer_phone' => $data['customer_phone'],
                'customer_email' => $user->email,
                'delivery_method' => $deliveryMethod,
                'shipping_address' => $deliveryMethod === 'pickup'
                    ? config('payment.store.address')
                    : ($data['shipping_address'] ?? $user->address),
                'shipping_city' => $deliveryMethod === 'pickup' ? 'Kabupaten Garut' : ($data['shipping_city'] ?? $user->city),
                'shipping_postal_code' => $deliveryMethod === 'pickup' ? '44117' : ($data['shipping_postal_code'] ?? $user->postal_code),
                'courier' => $deliveryMethod === 'pickup' ? 'Ambil di Toko' : ($data['courier'] ?? 'JNE Reguler'),
                'subtotal' => $subtotal,
                'member_discount_rate' => $discountRate,
                'discount_amount' => $discountAmount,
                'shipping_cost' => $shippingCost,
                'total_amount' => $totalAmount,
                'member_code_used' => $isMember ? $user->membership->member_code : null,
                'status' => 'pending_payment',
                'payment_status' => 'pending',
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($preparedItems as $itemData) {
                /** @var ProductVariant $variant */
                $variant = $itemData['variant'];
                $qty = $itemData['quantity'];

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $variant->product_id,
                    'product_variant_id' => $variant->id,
                    'product_name' => $variant->product->name,
                    'color_name' => $variant->color_name,
                    'unit_price' => $itemData['unit_price'],
                    'quantity' => $qty,
                    'line_total' => $itemData['line_total'],
                ]);

                $stockBefore = $variant->stock;
                $variant->decrement('stock', $qty);
                $stockAfter = $stockBefore - $qty;

                StockMovement::create([
                    'product_variant_id' => $variant->id,
                    'user_id' => $user->id,
                    'type' => 'order',
                    'quantity' => -$qty,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'reference' => $order->order_number,
                    'notes' => "Pesanan online {$order->order_number}",
                ]);
            }

            $this->paymentGatewayService->createTransaction($order, $data['payment_channel']);

            $cart->items()->delete();

            return $order->fresh(['items', 'latestPayment']);
        });
    }

    public function restoreStockForOrder(Order $order, string $reason): void
    {
        $alreadyRestored = StockMovement::where('reference', $order->order_number)
            ->where('type', 'cancel')
            ->exists();

        if ($alreadyRestored) {
            return;
        }

        DB::transaction(function () use ($order, $reason) {
            $order->load('items');

            foreach ($order->items as $item) {
                if (! $item->product_variant_id) {
                    continue;
                }

                $variant = ProductVariant::whereKey($item->product_variant_id)->lockForUpdate()->first();
                if (! $variant) {
                    continue;
                }

                $before = $variant->stock;
                $variant->increment('stock', $item->quantity);

                StockMovement::create([
                    'product_variant_id' => $variant->id,
                    'user_id' => $order->user_id,
                    'type' => 'cancel',
                    'quantity' => $item->quantity,
                    'stock_before' => $before,
                    'stock_after' => $before + $item->quantity,
                    'reference' => $order->order_number,
                    'notes' => $reason,
                ]);
            }
        });
    }

    public function calculateShippingCost(string $courier): int
    {
        return match ($courier) {
            'Kurir Lokal Garut' => 10000,
            'J&T Express' => 14000,
            'SiCepat REG' => 13000,
            default => 15000, // JNE Reguler
        };
    }
}

