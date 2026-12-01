<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Membership;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ZahraEcommerceBlackBoxTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_01_authentication_register_login_and_logout_with_optional_digital_member(): void
    {
        // Registrasi pelanggan baru sekaligus aktivasi Member Digital 10%
        $registerResponse = $this->post(route('register.post'), [
            'name' => 'Fatimah Az-Zahra',
            'email' => 'fatimah@example.com',
            'phone' => '081299887766',
            'address' => 'Jl. Cimanuk No. 10, Garut',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'join_member' => '1',
        ]);

        $registerResponse->assertRedirect(route('home'));
        $this->assertAuthenticated();

        $user = User::where('email', 'fatimah@example.com')->firstOrFail();
        $this->assertTrue($user->hasActiveMembership());
        $this->assertEquals(10.0, $user->memberDiscountRate());

        // Logout
        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();

        // Login gagal dengan password salah
        $this->post(route('login.post'), [
            'email' => 'fatimah@example.com',
            'password' => 'salah',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        // Login berhasil
        $this->post(route('login.post'), [
            'email' => 'fatimah@example.com',
            'password' => 'rahasia123',
        ])->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_02_admin_access_protection_and_product_crud_with_color_variants(): void
    {
        $customer = User::where('email', 'pelanggan@zahrabursakerudung.id')->firstOrFail();
        $admin = User::where('email', 'admin@zahrabursakerudung.id')->firstOrFail();
        $category = Category::firstOrFail();

        // Pelanggan biasa ditolak masuk panel admin
        $this->actingAs($customer)->get(route('admin.dashboard'))->assertStatus(403);

        // Admin dapat membuka dashboard dan menambah produk dengan varian warna
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertStatus(200);

        $createResponse = $this->actingAs($admin)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'Pashmina Kaos Rayon Garut',
            'price' => 50000,
            'material' => 'Kaos Rayon Spandek',
            'size' => '175 x 70 cm',
            'description' => 'Adem dan tidak menerawang.',
            'is_active' => '1',
            'variants' => [
                ['color_name' => 'Latte', 'color_hex' => '#C8AD90', 'stock' => 12],
                ['color_name' => 'Hitam', 'color_hex' => '#1F2421', 'stock' => 0],
            ],
        ]);

        $createResponse->assertRedirect(route('admin.products.index'));

        $product = Product::where('name', 'Pashmina Kaos Rayon Garut')->firstOrFail();
        $this->assertCount(2, $product->variants);

        // Katalog & halaman detail menampilkan stok warna real-time
        $this->get(route('catalog.show', $product->slug))
            ->assertStatus(200)
            ->assertSee('Latte')
            ->assertSee('Stok: 12')
            ->assertSee('Habis');

        // Admin mengubah produk dan menambah stok warna
        $latte = $product->variants()->where('color_name', 'Latte')->firstOrFail();
        $this->actingAs($admin)->put(route('admin.products.update', $product), [
            'category_id' => $category->id,
            'name' => 'Pashmina Kaos Rayon Garut Premium',
            'sku' => $product->sku,
            'price' => 55000,
            'is_active' => '1',
            'variants' => [
                ['id' => $latte->id, 'color_name' => 'Latte', 'color_hex' => '#C8AD90', 'stock' => 20],
            ],
        ])->assertRedirect(route('admin.products.index'));

        $this->assertEquals(20, $latte->fresh()->stock);

        // Admin menghapus produk
        $this->actingAs($admin)->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_03_stock_availability_validation_and_cart_operations(): void
    {
        $product = Product::where('slug', 'pashmina-ceruty-babydoll-zahra-signature')->firstOrFail();
        $outOfStockVariant = $product->variants()->where('stock', 0)->firstOrFail();
        $limitedVariant = $product->variants()->where('stock', '>', 0)->firstOrFail();

        // Menolak memasukkan varian yang stoknya habis
        $this->post(route('cart.add'), [
            'variant_id' => $outOfStockVariant->id,
            'quantity' => 1,
        ])->assertSessionHasErrors('variant_id');

        // Menolak jumlah melebihi stok tersedia
        $this->post(route('cart.add'), [
            'variant_id' => $limitedVariant->id,
            'quantity' => $limitedVariant->stock + 5,
        ])->assertSessionHasErrors('quantity');

        // Berhasil menambahkan ke keranjang dan memperbarui jumlah
        $this->post(route('cart.add'), [
            'variant_id' => $limitedVariant->id,
            'quantity' => 2,
        ])->assertRedirect(route('cart.index'));

        $this->get(route('cart.index'))
            ->assertStatus(200)
            ->assertSee($product->name);
    }

    public function test_04_digital_membership_applies_10_percent_discount_on_checkout(): void
    {
        $memberUser = User::where('email', 'member@zahrabursakerudung.id')->firstOrFail();
        $variant = ProductVariant::where('stock', '>=', 5)->firstOrFail();
        $initialStock = $variant->stock;
        $unitPrice = $variant->product->price;

        $this->actingAs($memberUser)->post(route('cart.add'), [
            'variant_id' => $variant->id,
            'quantity' => 2,
        ])->assertRedirect(route('cart.index'));

        // Verifikasi diskon 10% di halaman keranjang
        $expectedSubtotal = $unitPrice * 2;
        $expectedDiscount = (int) round($expectedSubtotal * 0.10);
        $this->actingAs($memberUser)->get(route('cart.index'))
            ->assertStatus(200)
            ->assertSee('Diskon Member Digital (10%)')
            ->assertSee('ZBK-2026-0001');

        // Checkout dengan metode Ambil di Toko (ongkir Rp 0)
        $checkoutResponse = $this->actingAs($memberUser)->post(route('checkout.store'), [
            'customer_name' => $memberUser->name,
            'customer_phone' => $memberUser->phone,
            'delivery_method' => 'pickup',
            'payment_channel' => 'qris',
        ]);

        $order = Order::latest('id')->firstOrFail();
        $checkoutResponse->assertRedirect(route('payment.show', $order));

        $this->assertEquals($expectedSubtotal, $order->subtotal);
        $this->assertEquals(10.0, (float) $order->member_discount_rate);
        $this->assertEquals($expectedDiscount, $order->discount_amount);
        $this->assertEquals(0, $order->shipping_cost);
        $this->assertEquals($expectedSubtotal - $expectedDiscount, $order->total_amount);
        $this->assertEquals('ZBK-2026-0001', $order->member_code_used);

        // Stok varian otomatis berkurang 2 pcs
        $this->assertEquals($initialStock - 2, $variant->fresh()->stock);
    }

    public function test_05_non_member_can_activate_digital_member_and_gets_no_discount_before_activation(): void
    {
        $customer = User::where('email', 'pelanggan@zahrabursakerudung.id')->firstOrFail();
        $variant = ProductVariant::where('stock', '>=', 3)->firstOrFail();

        $this->assertFalse($customer->hasActiveMembership());

        // Checkout sebelum menjadi member -> diskon 0
        $this->actingAs($customer)->post(route('cart.add'), [
            'variant_id' => $variant->id,
            'quantity' => 1,
        ]);

        $this->actingAs($customer)->post(route('checkout.store'), [
            'customer_name' => $customer->name,
            'customer_phone' => $customer->phone,
            'delivery_method' => 'shipping',
            'shipping_address' => 'Jl. Ahmad Yani No. 12',
            'shipping_city' => 'Garut',
            'courier' => 'JNE Reguler',
            'payment_channel' => 'va_bca',
        ]);

        $order = Order::where('user_id', $customer->id)->latest('id')->firstOrFail();
        $this->assertEquals(0, $order->discount_amount);
        $this->assertNull($order->member_code_used);

        // Pelanggan mengaktifkan Kartu Member Digital
        $this->actingAs($customer)->post(route('member.activate'))
            ->assertRedirect(route('member.index'));

        $customer->refresh();
        $this->assertTrue($customer->hasActiveMembership());
        $this->assertStringStartsWith('ZBK-', $customer->membership->member_code);
    }

    public function test_06_payment_gateway_webhook_updates_status_and_restores_stock_on_expire(): void
    {
        $memberUser = User::where('email', 'member@zahrabursakerudung.id')->firstOrFail();
        $variant = ProductVariant::where('stock', '>=', 5)->firstOrFail();
        $stockBefore = $variant->stock;

        // Pesanan 1: Settlement via Webhook
        $this->actingAs($memberUser)->post(route('cart.add'), [
            'variant_id' => $variant->id,
            'quantity' => 2,
        ]);
        $this->actingAs($memberUser)->post(route('checkout.store'), [
            'customer_name' => $memberUser->name,
            'customer_phone' => $memberUser->phone,
            'delivery_method' => 'pickup',
            'payment_channel' => 'va_bni',
        ]);

        $paidOrder = Order::latest('id')->firstOrFail();
        $this->assertEquals('pending', $paidOrder->payment_status);

        $webhookResponse = $this->postJson(route('payment.webhook'), [
            'payment_reference' => $paidOrder->latestPayment->payment_reference,
            'transaction_status' => 'settlement',
        ]);

        $webhookResponse->assertStatus(200)
            ->assertJson([
                'status' => 'ok',
                'order_payment_status' => 'paid',
                'order_status' => 'processing',
            ]);

        $this->assertEquals('paid', $paidOrder->fresh()->payment_status);
        $this->assertEquals('processing', $paidOrder->fresh()->status);

        // Pesanan 2: Expire via Sandbox Simulation -> stok dikembalikan otomatis
        $stockAfterOrder1 = $variant->fresh()->stock;
        $this->assertEquals($stockBefore - 2, $stockAfterOrder1);

        $this->actingAs($memberUser)->post(route('cart.add'), [
            'variant_id' => $variant->id,
            'quantity' => 1,
        ]);
        $this->actingAs($memberUser)->post(route('checkout.store'), [
            'customer_name' => $memberUser->name,
            'customer_phone' => $memberUser->phone,
            'delivery_method' => 'pickup',
            'payment_channel' => 'va_bca',
        ]);

        $expiredOrder = Order::latest('id')->firstOrFail();
        $this->assertEquals($stockAfterOrder1 - 1, $variant->fresh()->stock);

        $this->actingAs($memberUser)->post(route('payment.simulate', $expiredOrder), [
            'transaction_status' => 'expire',
        ])->assertRedirect(route('payment.show', $expiredOrder));

        $this->assertEquals('expired', $expiredOrder->fresh()->payment_status);
        $this->assertEquals('cancelled', $expiredOrder->fresh()->status);
        $this->assertEquals($stockAfterOrder1, $variant->fresh()->stock);
    }

    public function test_07_admin_order_management_stock_adjustment_and_member_toggle(): void
    {
        $admin = User::where('email', 'admin@zahrabursakerudung.id')->firstOrFail();
        $customer = User::where('email', 'pelanggan@zahrabursakerudung.id')->firstOrFail();
        $order = Order::firstOrFail();
        $variant = ProductVariant::firstOrFail();

        // Admin update status pesanan & nomor resi
        $this->actingAs($admin)->patch(route('admin.orders.update-status', $order), [
            'status' => 'shipped',
            'tracking_number' => 'JNE-GARUT-998877',
        ])->assertRedirect(route('admin.orders.show', $order));

        $this->assertEquals('shipped', $order->fresh()->status);
        $this->assertEquals('JNE-GARUT-998877', $order->fresh()->tracking_number);

        // Admin restock varian warna
        $before = $variant->stock;
        $this->actingAs($admin)->post(route('admin.stock.adjust', $variant), [
            'action' => 'add',
            'quantity' => 15,
            'notes' => 'Restock dari supplier Bandung',
        ])->assertRedirect();
        $this->assertEquals($before + 15, $variant->fresh()->stock);

        // Admin menerbitkan / toggle keanggotaan digital pelanggan
        $this->actingAs($admin)->post(route('admin.members.toggle', $customer))->assertRedirect();
        $this->assertTrue($customer->fresh()->hasActiveMembership());

        $this->actingAs($admin)->post(route('admin.members.toggle', $customer))->assertRedirect();
        $this->assertFalse($customer->fresh()->hasActiveMembership());
        $this->assertEquals('inactive', Membership::where('user_id', $customer->id)->firstOrFail()->status);

        // Admin melihat laporan penjualan
        $this->actingAs($admin)->get(route('admin.reports.index'))->assertStatus(200);
    }

    public function test_08_all_storefront_and_admin_pages_render_cleanly(): void
    {
        $admin = User::where('email', 'admin@zahrabursakerudung.id')->firstOrFail();
        $member = User::where('email', 'member@zahrabursakerudung.id')->firstOrFail();
        $product = Product::firstOrFail();
        $order = Order::firstOrFail();
        $variant = ProductVariant::where('stock', '>', 0)->firstOrFail();

        // Public pages
        $this->get(route('home'))->assertStatus(200);
        $this->get(route('catalog.index'))->assertStatus(200);
        $this->get(route('catalog.index', ['q' => 'Pashmina', 'in_stock' => 1]))->assertStatus(200);
        $this->get(route('catalog.show', $product->slug))->assertStatus(200);
        $this->get(route('login'))->assertStatus(200);
        $this->get(route('register'))->assertStatus(200);
        $this->get(route('cart.index'))->assertStatus(200);

        // Customer pages (including checkout with an item in cart)
        $this->actingAs($member)->post(route('cart.add'), [
            'variant_id' => $variant->id,
            'quantity' => 1,
        ]);
        $this->actingAs($member)->get(route('checkout.index'))->assertStatus(200);
        $this->actingAs($member)->get(route('member.index'))->assertStatus(200);
        $this->actingAs($member)->get(route('orders.index'))->assertStatus(200);
        $this->actingAs($member)->get(route('orders.show', $order))->assertStatus(200);
        $this->actingAs($member)->get(route('orders.invoice', $order))->assertStatus(200);
        $this->actingAs($member)->get(route('payment.show', $order))->assertStatus(200);

        // Admin pages
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.categories.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.products.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.products.create'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.products.edit', $product))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.stock.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.orders.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.orders.show', $order))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.members.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.reports.index'))->assertStatus(200);
    }
}
