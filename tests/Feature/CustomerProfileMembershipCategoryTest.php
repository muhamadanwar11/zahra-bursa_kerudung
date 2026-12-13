<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Membership;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CustomerProfileMembershipCategoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_customer_can_update_own_profile_with_avatar(): void
    {
        Storage::fake('public');

        $customer = User::where('email', 'pelanggan@zahrabursakerudung.id')->firstOrFail();
        $admin = User::where('email', 'admin@zahrabursakerudung.id')->firstOrFail();
        $adminNameBefore = $admin->name;
        $adminEmailBefore = $admin->email;

        $response = $this->actingAs($customer)->put(route('member.profile.update'), [
            'name' => 'Nadia Putri Rahmawati',
            'email' => 'nadia.putri@example.com',
            'phone' => '081200001111',
            'address' => 'Jl. Merdeka No. 21, Garut Kota',
            'city' => 'Kabupaten Garut',
            'postal_code' => '44113',
            'avatar' => UploadedFile::fake()->image('nadia.jpg', 300, 300),
        ]);

        $response->assertRedirect(route('member.profile'));
        $response->assertSessionHas('success');

        $customer->refresh();
        $this->assertSame('Nadia Putri Rahmawati', $customer->name);
        $this->assertSame('nadia.putri@example.com', $customer->email);
        $this->assertSame('081200001111', $customer->phone);
        $this->assertNotNull($customer->avatar_path);
        Storage::disk('public')->assertExists($customer->avatar_path);

        // Akun pengguna lain tidak boleh berubah.
        $admin->refresh();
        $this->assertSame($adminNameBefore, $admin->name);
        $this->assertSame($adminEmailBefore, $admin->email);

        // Halaman profil menampilkan data terbaru dan foto.
        $this->actingAs($customer)->get(route('member.profile'))
            ->assertStatus(200)
            ->assertSee('Nadia Putri Rahmawati')
            ->assertSee('nadia.putri@example.com')
            ->assertSee($customer->avatar_url);
    }

    public function test_profile_update_rejects_email_used_by_another_account(): void
    {
        $customer = User::where('email', 'pelanggan@zahrabursakerudung.id')->firstOrFail();
        $admin = User::where('email', 'admin@zahrabursakerudung.id')->firstOrFail();

        $response = $this->actingAs($customer)->put(route('member.profile.update'), [
            'name' => 'Nadia Putri',
            'email' => $admin->email,
            'phone' => '087855667788',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertSame('pelanggan@zahrabursakerudung.id', $customer->fresh()->email);
    }

    public function test_member_page_asks_status_and_does_not_auto_enroll_customer(): void
    {
        $customer = User::where('email', 'pelanggan@zahrabursakerudung.id')->firstOrFail();

        $this->actingAs($customer)->get(route('member.index'))
            ->assertStatus(200)
            ->assertSee('Apakah Anda sudah memiliki keanggotaan member?')
            ->assertSee('Belum Memiliki Member')
            ->assertSee('Sudah Memiliki Member');

        $this->assertDatabaseMissing('memberships', ['user_id' => $customer->id]);
        $this->assertFalse($customer->fresh()->hasActiveMembership());
    }

    public function test_member_id_verification_validates_database_and_activates_membership(): void
    {
        $customer = User::where('email', 'pelanggan@zahrabursakerudung.id')->firstOrFail();
        $otherCustomer = User::where('email', 'member@zahrabursakerudung.id')->firstOrFail();

        $membership = Membership::create([
            'user_id' => $customer->id,
            'member_code' => 'ZBK-2026-7777',
            'status' => 'inactive',
            'discount_rate' => 10,
            'joined_at' => now()->subMonth(),
            'notes' => 'Dibuat untuk pengujian verifikasi.',
        ]);

        // ID milik akun lain harus ditolak.
        $this->actingAs($customer)->post(route('member.verify'), [
            'member_code' => $otherCustomer->membership->member_code,
        ])->assertSessionHasErrors('member_code');

        // ID yang tidak ada di database juga ditolak.
        $this->actingAs($customer)->post(route('member.verify'), [
            'member_code' => 'ZBK-9999-9999',
        ])->assertSessionHasErrors('member_code');

        // ID milik sendiri berhasil diverifikasi dan status menjadi aktif.
        $this->actingAs($customer)->post(route('member.verify'), [
            'member_code' => 'zbk-2026-7777',
        ])->assertRedirect(route('member.index'))->assertSessionHas('success');

        $this->assertSame('active', $membership->fresh()->status);
        $this->assertTrue($customer->fresh()->hasActiveMembership());
    }

    public function test_cart_badge_reflects_total_quantity_on_storefront_navbar(): void
    {
        $customer = User::where('email', 'pelanggan@zahrabursakerudung.id')->firstOrFail();
        $variant = ProductVariant::where('stock', '>=', 2)->firstOrFail();

        $this->actingAs($customer)->post(route('cart.add'), [
            'variant_id' => $variant->id,
            'quantity' => 2,
        ])->assertRedirect(route('cart.index'));

        $this->actingAs($customer)->get(route('home'))
            ->assertStatus(200)
            ->assertSee('Keranjang belanja, 2 produk', false);

        $this->actingAs($customer)->get(route('cart.index'))
            ->assertStatus(200)
            ->assertSee($variant->product->name);
    }

    public function test_admin_can_search_edit_create_and_delete_categories_without_breaking_product_relation(): void
    {
        $admin = User::where('email', 'admin@zahrabursakerudung.id')->firstOrFail();
        $category = Category::where('slug', 'pashmina')->firstOrFail();
        $product = Product::where('category_id', $category->id)->firstOrFail();

        // Pencarian kategori.
        $this->actingAs($admin)->get(route('admin.categories.index', ['q' => 'pashmina']))
            ->assertStatus(200)
            ->assertSee('Pashmina');

        // Edit kategori tanpa memutus relasi produk.
        $this->actingAs($admin)->put(route('admin.categories.update', $category), [
            'name' => 'Pashmina Premium',
            'description' => 'Deskripsi kategori yang diperbarui.',
            'is_active' => '1',
        ])->assertRedirect(route('admin.categories.index'));

        $category->refresh();
        $this->assertSame('Pashmina Premium', $category->name);
        $this->assertTrue($category->is_active);
        $this->assertSame($category->id, $product->fresh()->category_id);

        // Tambah kategori baru.
        $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Aksesoris Tambahan',
            'description' => 'Kategori untuk pelengkap hijab.',
            'is_active' => '1',
        ])->assertRedirect(route('admin.categories.index'));

        $newCategory = Category::where('name', 'Aksesoris Tambahan')->firstOrFail();
        $this->assertTrue($newCategory->is_active);

        // Nonaktifkan kategori baru.
        $this->actingAs($admin)->put(route('admin.categories.update', $newCategory), [
            'name' => 'Aksesoris Tambahan',
            'is_active' => '0',
        ])->assertRedirect(route('admin.categories.index'));

        $this->assertFalse($newCategory->fresh()->is_active);

        // Hapus kategori kosong.
        $this->actingAs($admin)->delete(route('admin.categories.destroy', $newCategory))
            ->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseMissing('categories', ['id' => $newCategory->id]);

        // Kategori yang masih memiliki produk tidak boleh dihapus.
        $this->actingAs($admin)->delete(route('admin.categories.destroy', $category))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }
}
