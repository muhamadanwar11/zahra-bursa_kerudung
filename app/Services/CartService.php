<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class CartService
{
    public function getOrCreateCart(): Cart
    {
        if (Auth::check()) {
            return Cart::firstOrCreate(['user_id' => Auth::id()]);
        }

        $sessionId = session()->getId();

        return Cart::firstOrCreate(['session_id' => $sessionId]);
    }

    public function getCurrentCart(): ?Cart
    {
        if (Auth::check()) {
            return Cart::with(['items.product.category', 'items.variant'])
                ->where('user_id', Auth::id())
                ->first();
        }

        return Cart::with(['items.product.category', 'items.variant'])
            ->where('session_id', session()->getId())
            ->first();
    }

    public function mergeSessionCartToUser(User $user, string $previousSessionId): void
    {
        $sessionCart = Cart::with('items')
            ->where('session_id', $previousSessionId)
            ->first();

        if (! $sessionCart || $sessionCart->items->isEmpty()) {
            return;
        }

        $userCart = Cart::firstOrCreate(['user_id' => $user->id]);

        foreach ($sessionCart->items as $sessionItem) {
            $variant = ProductVariant::find($sessionItem->product_variant_id);
            if (! $variant || ! $variant->is_active || $variant->stock < 1) {
                continue;
            }

            $existing = CartItem::where('cart_id', $userCart->id)
                ->where('product_variant_id', $variant->id)
                ->first();

            if ($existing) {
                $existing->quantity = min($variant->stock, $existing->quantity + $sessionItem->quantity);
                $existing->save();
            } else {
                CartItem::create([
                    'cart_id' => $userCart->id,
                    'product_id' => $sessionItem->product_id,
                    'product_variant_id' => $variant->id,
                    'quantity' => min($variant->stock, $sessionItem->quantity),
                ]);
            }
        }

        $sessionCart->delete();
    }

    public function addItem(ProductVariant $variant, int $quantity): CartItem
    {
        if (! $variant->is_active || ! $variant->product || ! $variant->product->is_active) {
            throw ValidationException::withMessages([
                'variant_id' => 'Produk atau varian warna ini sedang tidak tersedia.',
            ]);
        }

        if ($variant->stock < 1) {
            throw ValidationException::withMessages([
                'variant_id' => "Stok warna {$variant->color_name} sedang habis.",
            ]);
        }

        $cart = $this->getOrCreateCart();
        $item = CartItem::where('cart_id', $cart->id)
            ->where('product_variant_id', $variant->id)
            ->first();

        $newQty = ($item ? $item->quantity : 0) + $quantity;
        if ($newQty > $variant->stock) {
            throw ValidationException::withMessages([
                'quantity' => "Stok warna {$variant->color_name} hanya tersisa {$variant->stock} pcs.",
            ]);
        }

        if ($item) {
            $item->update(['quantity' => $newQty]);

            return $item->fresh();
        }

        return CartItem::create([
            'cart_id' => $cart->id,
            'product_id' => $variant->product_id,
            'product_variant_id' => $variant->id,
            'quantity' => $newQty,
        ]);
    }

    public function updateItemQuantity(CartItem $item, int $quantity): void
    {
        $variant = $item->variant;
        if (! $variant || $quantity > $variant->stock) {
            $available = $variant ? $variant->stock : 0;
            throw ValidationException::withMessages([
                'quantity' => "Stok tersedia hanya {$available} pcs.",
            ]);
        }

        if ($quantity <= 0) {
            $item->delete();

            return;
        }

        $item->update(['quantity' => $quantity]);
    }

    /**
     * Calculate cart summary including automatic 10% member discount.
     * @param array<int> $selectedItemIds When non-null, only these cart item IDs are counted.
     */
    public function summarize(?Cart $cart, ?User $user = null, ?array $selectedItemIds = null): array
    {
        $items = $cart ? $cart->items->filter(fn ($i) => $i->product && $i->variant) : collect();
        $selectedItems = $items;
        if (is_array($selectedItemIds)) {
            $ids = array_map('intval', $selectedItemIds);
            $selectedItems = $items->filter(fn (CartItem $i) => in_array((int) $i->id, $ids, true));
        }

        $subtotal = (int) $selectedItems->sum(fn (CartItem $item) => $item->product->price * $item->quantity);
        $totalQuantity = (int) $selectedItems->sum('quantity');

        $isMember = $user?->hasActiveMembership() ?? false;
        $discountRate = $isMember ? $user->memberDiscountRate() : 0.0;
        $discountAmount = $isMember ? (int) round($subtotal * ($discountRate / 100)) : 0;
        $totalAfterDiscount = max(0, $subtotal - $discountAmount);

        return [
            'items' => $items,
            'selected_items' => $selectedItems,
            'selected_count' => $selectedItems->count(),
            'total_quantity' => $totalQuantity,
            'subtotal' => $subtotal,
            'is_member' => $isMember,
            'member_code' => $isMember ? $user->membership->member_code : null,
            'discount_rate' => $discountRate,
            'discount_amount' => $discountAmount,
            'total_after_discount' => $totalAfterDiscount,
        ];
    }

    public function itemCount(): int
    {
        $cart = $this->getCurrentCart();

        return $cart ? (int) $cart->items->sum('quantity') : 0;
    }
}

