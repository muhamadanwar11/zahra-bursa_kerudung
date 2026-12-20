<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\ProductVariant;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function __construct(private CartService $cartService) {}

    public function index()
    {
        $cart = $this->cartService->getCurrentCart();
        $summary = $this->cartService->summarize($cart, Auth::user());

        return view('cart.index', compact('cart', 'summary'));
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'variant_id' => ['required', 'integer', 'exists:product_variants,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $variant = ProductVariant::with('product')->findOrFail($validated['variant_id']);
        $this->cartService->addItem($variant, (int) $validated['quantity']);

        return redirect()->route('cart.index')
            ->with('success', "{$variant->product->name} ({$variant->color_name}) ditambahkan ke keranjang belanja.");
    }

    public function buyNow(Request $request)
    {
        $validated = $request->validate([
            'variant_id' => ['required', 'integer', 'exists:product_variants,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $variant = ProductVariant::with('product')->findOrFail($validated['variant_id']);

        if (! $variant->is_active || ! $variant->product || ! $variant->product->is_active) {
            return back()->with('error', 'Produk atau varian warna ini sedang tidak tersedia.');
        }
        if ($variant->stock < 1) {
            return back()->with('error', "Stok warna {$variant->color_name} sedang habis.");
        }
        if ((int) $validated['quantity'] > $variant->stock) {
            return back()->with('error', "Stok warna {$variant->color_name} hanya tersisa {$variant->stock} pcs.")->withInput();
        }

        session()->put('buy_now', [
            'variant_id' => $variant->id,
            'quantity' => (int) $validated['quantity'],
        ]);

        if (! Auth::check()) {
            session(['url.intended' => route('checkout.index')]);
            return redirect()->route('login')->with('success', 'Silakan masuk terlebih dahulu untuk melanjutkan pembelian.');
        }

        return redirect()->route('checkout.index');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        $this->authorizeCartItem($cartItem);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        $this->cartService->updateItemQuantity($cartItem, (int) $validated['quantity']);

        return redirect()->route('cart.index')->with('success', 'Jumlah barang di keranjang diperbarui.');
    }

    public function remove(CartItem $cartItem)
    {
        $this->authorizeCartItem($cartItem);
        $cartItem->delete();

        return redirect()->route('cart.index')->with('success', 'Item dihapus dari keranjang belanja.');
    }

    private function authorizeCartItem(CartItem $cartItem): void
    {
        $cart = $this->cartService->getCurrentCart();
        if (! $cart || $cartItem->cart_id !== $cart->id) {
            abort(403, 'Item keranjang tidak valid.');
        }
    }
}
