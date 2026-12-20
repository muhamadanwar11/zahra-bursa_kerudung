<?php

namespace App\Http\Controllers;

use App\Models\ProductVariant;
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

    public function index(Request $request)
    {
        $user = Auth::user();
        $buyNow = session('buy_now');
        $buyNowItem = null;

        if (is_array($buyNow) && ! empty($buyNow['variant_id'])) {
            $variant = ProductVariant::with('product.category')->find($buyNow['variant_id']);
            $qty = max(1, (int) ($buyNow['quantity'] ?? 1));
            if ($variant && $variant->is_active && $variant->product && $variant->product->is_active && $variant->stock >= $qty) {
                $buyNowItem = (object) [
                    'product' => $variant->product,
                    'variant' => $variant,
                    'quantity' => $qty,
                    'line_total' => (int) $variant->product->price * $qty,
                ];
            } else {
                session()->forget('buy_now');
            }
        }

        $selectedItemIds = null;
        if ($buyNowItem) {
            $subtotal = $buyNowItem->line_total;
            $isMember = $user?->hasActiveMembership() ?? false;
            $discountRate = $isMember ? $user->memberDiscountRate() : 0.0;
            $discountAmount = $isMember ? (int) round($subtotal * ($discountRate / 100)) : 0;
            $summary = [
                'items' => collect([$buyNowItem]),
                'total_quantity' => $buyNowItem->quantity,
                'subtotal' => $subtotal,
                'is_member' => $isMember,
                'member_code' => $isMember ? $user->membership->member_code : null,
                'discount_rate' => $discountRate,
                'discount_amount' => $discountAmount,
                'total_after_discount' => max(0, $subtotal - $discountAmount),
            ];
        } else {
            $cart = $this->cartService->getCurrentCart();
            $selectedItemIds = $this->normalizeSelectedItemIds($request->query('selected_items', null));
            if ($cart && $selectedItemIds !== null) {
                // keep only IDs that belong to this cart
                $owned = $cart->items->pluck('id')->map(fn ($id) => (int) $id)->all();
                $selectedItemIds = array_values(array_intersect($selectedItemIds, $owned));
                if (empty($selectedItemIds)) {
                    return redirect()->route('cart.index')->with('error', 'Pilih produk yang ingin dibeli terlebih dahulu.');
                }
                session(['checkout_selected_items' => $selectedItemIds]);
            } elseif ($cart && $selectedItemIds === null && session()->has('checkout_selected_items')) {
                $selectedItemIds = $this->normalizeSelectedItemIds(session('checkout_selected_items'));
                $owned = $cart->items->pluck('id')->map(fn ($id) => (int) $id)->all();
                $selectedItemIds = array_values(array_intersect($selectedItemIds ?? [], $owned));
                if (empty($selectedItemIds)) {
                    $selectedItemIds = null;
                    session()->forget('checkout_selected_items');
                }
            }
            $summary = $this->cartService->summarize($cart, $user, $selectedItemIds);
            if ($selectedItemIds !== null) {
                $summary['items'] = $summary['selected_items'];
            }
        }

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

        $addresses = $user->addresses()->orderByDesc('is_default')->orderByDesc('id')->get();
        $selectedId = (int) request()->query('selected_address', 0);
        $selectedAddress = $selectedId ? $addresses->firstWhere('id', $selectedId) : null;
        $defaultAddress = $selectedAddress ?? ($addresses->firstWhere('is_default', true) ?? $addresses->first());
        $isBuyNow = (bool) $buyNowItem;
        $selectedItemIds = $isBuyNow ? [] : ($selectedItemIds ?? []);
        return view('checkout.index', compact('user', 'summary', 'channels', 'isBuyNow', 'addresses', 'defaultAddress', 'selectedItemIds'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'selected_items' => ['nullable', 'array'],
            'selected_items.*' => ['integer'],
            'customer_name' => ['nullable', 'string', 'max:150'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'delivery_method' => ['required', 'in:shipping,pickup'],
            'address_id' => ['nullable', 'integer', 'exists:user_addresses,id'],
            'shipping_address' => ['nullable', 'string', 'max:500'],
            'shipping_city' => ['nullable', 'string', 'max:100'],
            'shipping_postal_code' => ['nullable', 'string', 'max:15'],
            'save_new_address' => ['nullable', 'boolean'],
            'new_label' => ['nullable', 'string', 'max:30'],
            'new_recipient_name' => ['nullable', 'string', 'max:150'],
            'new_phone' => ['nullable', 'string', 'max:30'],
            'new_province' => ['nullable', 'string', 'max:100'],
            'new_city' => ['nullable', 'string', 'max:100'],
            'new_district' => ['nullable', 'string', 'max:100'],
            'new_village' => ['nullable', 'string', 'max:100'],
            'new_postal_code' => ['nullable', 'string', 'max:15'],
            'new_street_name' => ['nullable', 'string', 'max:255'],
            'new_house_number' => ['nullable', 'string', 'max:50'],
            'new_rt_rw' => ['nullable', 'string', 'max:30'],
            'new_block_detail' => ['nullable', 'string', 'max:100'],
            'new_courier_note' => ['nullable', 'string', 'max:500'],
            'new_is_default' => ['nullable', 'boolean'],
            'payment_channel' => ['required', 'in:va_bca,va_bni,va_bri,va_mandiri,qris,gopay,dana,credit_card'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $user = Auth::user();
        $isPickup = $validated['delivery_method'] === 'pickup';

        if ($isPickup) {
            $request->validate([
                'customer_name' => ['required', 'string', 'max:150'],
                'customer_phone' => ['required', 'string', 'max:30'],
            ]);
            $validated['customer_name'] = $request->input('customer_name');
            $validated['customer_phone'] = $request->input('customer_phone');
        } else {
            // resolve selected/saved/new address into snapshot fields
            $addressSnapshot = $this->resolveShippingAddress($request, $user, $validated);
            $validated['customer_name'] = $addressSnapshot['recipient_name'];
            $validated['customer_phone'] = $addressSnapshot['phone'];
            $validated['shipping_address'] = $addressSnapshot['full_address'];
            $validated['shipping_city'] = $addressSnapshot['city'];
            $validated['shipping_postal_code'] = $addressSnapshot['postal_code'];
        }

        $buyNow = session('buy_now');
        if (is_array($buyNow) && ! empty($buyNow['variant_id'])) {
            $order = $this->orderService->createOrderFromBuyNow($user, (int) $buyNow['variant_id'], (int) ($buyNow['quantity'] ?? 1), $validated);
            session()->forget('buy_now');
        } else {
            $cart = $this->cartService->getCurrentCart();
            if (! $cart || $cart->items->isEmpty()) {
                return redirect()->route('cart.index')
                    ->with('error', 'Keranjang belanja masih kosong.');
            }
            $selectedItemIds = $this->normalizeSelectedItemIds($request->input('selected_items', session('checkout_selected_items')));
            if ($selectedItemIds !== null) {
                $owned = $cart->items->pluck('id')->map(fn ($id) => (int) $id)->all();
                $selectedItemIds = array_values(array_intersect($selectedItemIds, $owned));
            }
            if (empty($selectedItemIds)) {
                return redirect()->route('cart.index')->with('error', 'Pilih produk yang ingin dibeli terlebih dahulu.');
            }
            $order = $this->orderService->createOrderFromCart($user, $cart, $validated, $selectedItemIds);
            session()->forget('checkout_selected_items');
        }

        return redirect()->route('payment.show', $order)
            ->with('success', "Pesanan {$order->order_number} berhasil dibuat. Silakan selesaikan pembayaran.");
    }

    private function resolveShippingAddress(Request $request, $user, array $validated): array
    {
        $addressId = $validated['address_id'] ?? null;
        if ($addressId) {
            $address = $user->addresses()->whereKey($addressId)->first();
            if (! $address) {
                abort(403, 'Alamat tidak valid.');
            }
            return [
                'recipient_name' => $address->recipient_name,
                'phone' => $address->phone,
                'full_address' => $address->full_address . ($address->courier_note ? ' (Catatan: ' . $address->courier_note . ')' : ''),
                'city' => $address->city,
                'postal_code' => $address->postal_code,
            ];
        }

        // New address (from checkout)
        $request->validate([
            'new_recipient_name' => ['required', 'string', 'max:150'],
            'new_phone' => ['required', 'string', 'max:30'],
            'new_city' => ['required', 'string', 'max:100'],
            'new_street_name' => ['required', 'string', 'max:255'],
        ]);

        $payload = [
            'label' => $request->input('new_label', 'Rumah') ?: 'Rumah',
            'recipient_name' => $request->input('new_recipient_name'),
            'phone' => $request->input('new_phone'),
            'province' => $request->input('new_province'),
            'city' => $request->input('new_city'),
            'district' => $request->input('new_district'),
            'village' => $request->input('new_village'),
            'postal_code' => $request->input('new_postal_code'),
            'street_name' => $request->input('new_street_name'),
            'house_number' => $request->input('new_house_number'),
            'rt_rw' => $request->input('new_rt_rw'),
            'block_detail' => $request->input('new_block_detail'),
            'courier_note' => $request->input('new_courier_note'),
            'is_default' => false,
        ];

        $willDefault = $request->boolean('new_is_default') || ! $user->addresses()->exists();
        $address = null;
        \Illuminate\Support\Facades\DB::transaction(function () use ($user, $payload, $willDefault, &$address) {
            if ($willDefault) {
                $user->addresses()->update(['is_default' => false]);
            }
            $payload['is_default'] = $willDefault;
            $address = $user->addresses()->create($payload);
        });

        return [
            'recipient_name' => $address->recipient_name,
            'phone' => $address->phone,
            'full_address' => $address->full_address . ($address->courier_note ? ' (Catatan: ' . $address->courier_note . ')' : ''),
            'city' => $address->city,
            'postal_code' => $address->postal_code,
        ];
    }

    private function normalizeSelectedItemIds($value): ?array
    {
        if ($value === null || $value === '') {
            return null;
        }
        if (is_string($value)) {
            $value = explode(',', $value);
        }
        if (! is_array($value)) {
            return null;
        }
        $ids = array_values(array_unique(array_filter(array_map('intval', $value), fn ($n) => $n > 0)));
        return $ids;
    }
}
