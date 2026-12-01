<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Membership;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Pengelola (Owner & Karyawan) dan Pelanggan
        $admin = User::updateOrCreate(
            ['email' => 'admin@zahrabursakerudung.id'],
            [
                'name' => 'Hj. Zahra (Owner)',
                'phone' => '081223456789',
                'address' => 'Jalan Pramuka No. 9, Komplek Ruko IBC Blok B.9, Pakuwon, Garut',
                'city' => 'Kabupaten Garut',
                'postal_code' => '44117',
                'role' => 'admin',
                'password' => Hash::make('password'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'karyawan@zahrabursakerudung.id'],
            [
                'name' => 'Rina (Staf Toko)',
                'phone' => '081398765432',
                'address' => 'Pakuwon, Garut Kota',
                'city' => 'Kabupaten Garut',
                'postal_code' => '44117',
                'role' => 'staff',
                'password' => Hash::make('password'),
            ]
        );

        $memberUser = User::updateOrCreate(
            ['email' => 'member@zahrabursakerudung.id'],
            [
                'name' => 'Siti Aisyah',
                'phone' => '085211223344',
                'address' => 'Jl. Cimanuk No. 45, Tarogong Kidul',
                'city' => 'Kabupaten Garut',
                'postal_code' => '44151',
                'role' => 'customer',
                'password' => Hash::make('password'),
            ]
        );

        Membership::updateOrCreate(
            ['user_id' => $memberUser->id],
            [
                'member_code' => 'ZBK-2026-0001',
                'status' => 'active',
                'discount_rate' => 10.00,
                'joined_at' => now()->subDays(30),
                'notes' => 'Member Digital Aktif Zahra Bursa Kerudung',
            ]
        );

        $regularCustomer = User::updateOrCreate(
            ['email' => 'pelanggan@zahrabursakerudung.id'],
            [
                'name' => 'Nadia Putri',
                'phone' => '087855667788',
                'address' => 'Jl. Ahmad Yani No. 12, Garut Kota',
                'city' => 'Kabupaten Garut',
                'postal_code' => '44112',
                'role' => 'customer',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Kategori Produk Fashion Muslimah
        $categoriesData = [
            [
                'name' => 'Pashmina',
                'slug' => 'pashmina',
                'description' => 'Koleksi pashmina ceruty babydoll, silk premium, dan kaos rayon yang adem serta mudah dibentuk.',
            ],
            [
                'name' => 'Segi Empat',
                'slug' => 'segi-empat',
                'description' => 'Hijab segi empat voal ultrafine, paris premium, dan motif eksklusif tegak di dahi.',
            ],
            [
                'name' => 'Bergo & Khimar Syar\'i',
                'slug' => 'bergo-khimar-syari',
                'description' => 'Khimar syar\'i dan bergo instan harian menutup dada dengan bahan jatuh dan tidak menerawang.',
            ],
            [
                'name' => 'Gamis & Busana Muslimah',
                'slug' => 'gamis-busana-muslimah',
                'description' => 'Gamis syar\'i, abaya, dan dress muslimah elegan untuk aktivitas harian maupun acara resmi.',
            ],
            [
                'name' => 'Mukena & Ibadah',
                'slug' => 'mukena-ibadah',
                'description' => 'Mukena silk premium, katun rayon adem, dan perlengkapan ibadah praktis untuk travel.',
            ],
            [
                'name' => 'Inner & Aksesoris',
                'slug' => 'inner-aksesoris',
                'description' => 'Ciput ninja, inner rajut anti pusing, jarum pentul, dan bros hijab.',
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                [
                    'name' => $cat['name'],
                    'description' => $cat['description'],
                    'is_active' => true,
                ]
            );
        }

        // 3. Katalog Produk + Varian Warna & Stok Real-Time
        $productsData = [
            [
                'category' => 'pashmina',
                'name' => 'Pashmina Ceruty Babydoll Zahra Signature',
                'slug' => 'pashmina-ceruty-babydoll-zahra-signature',
                'sku' => 'ZBK-PSH-001',
                'material' => 'Ceruty Babydoll Import',
                'size' => '180 x 75 cm',
                'price' => 45000,
                'image_path' => 'images/products/pashmina-ceruty.svg',
                'is_featured' => true,
                'description' => 'Pashmina berbahan Ceruty Babydoll kualitas butik dengan jahit tepi rapi. Tekstur pasir halus, jatuh sempurna, ringan dipakai seharian di iklim tropis Garut maupun aktivitas formal.',
                'variants' => [
                    ['color_name' => 'Dusty Pink', 'color_hex' => '#D8A7B1', 'stock' => 24],
                    ['color_name' => 'Mocca', 'color_hex' => '#A47E65', 'stock' => 18],
                    ['color_name' => 'Hitam', 'color_hex' => '#1F2421', 'stock' => 30],
                    ['color_name' => 'Sage Green', 'color_hex' => '#84A98C', 'stock' => 3],
                    ['color_name' => 'Ivory', 'color_hex' => '#F4EFE6', 'stock' => 0],
                ],
            ],
            [
                'category' => 'pashmina',
                'name' => 'Pashmina Silk Armani Glossy',
                'slug' => 'pashmina-silk-armani-glossy',
                'sku' => 'ZBK-PSH-002',
                'material' => 'Armani Silk Satin',
                'size' => '180 x 75 cm',
                'price' => 65000,
                'image_path' => 'images/products/pashmina-ceruty.svg',
                'is_featured' => true,
                'description' => 'Pashmina mewah dengan kilau satin lembut yang tidak licin di bagian dalam. Cocok untuk kondangan, wisuda, dan momen spesial.',
                'variants' => [
                    ['color_name' => 'Champagne', 'color_hex' => '#E5D3B3', 'stock' => 14],
                    ['color_name' => 'Burgundy', 'color_hex' => '#722F37', 'stock' => 10],
                    ['color_name' => 'Emerald', 'color_hex' => '#1B4332', 'stock' => 12],
                    ['color_name' => 'Rose Gold', 'color_hex' => '#C0846C', 'stock' => 4],
                ],
            ],
            [
                'category' => 'segi-empat',
                'name' => 'Segi Empat Voal Ultrafine Laser Cut',
                'slug' => 'segi-empat-voal-ultrafine-laser-cut',
                'sku' => 'ZBK-SGE-001',
                'material' => 'Voal Ultrafine',
                'size' => '115 x 115 cm',
                'price' => 55000,
                'image_path' => 'images/products/segi-empat-voal.svg',
                'is_featured' => true,
                'description' => 'Hijab segi empat dengan tepi laser cut presisi, serat katun voal ultrafine yang langsung tegak di dahi tanpa perlu disetrika berulang.',
                'variants' => [
                    ['color_name' => 'Sage Green', 'color_hex' => '#84A98C', 'stock' => 25],
                    ['color_name' => 'Navy', 'color_hex' => '#1D3557', 'stock' => 20],
                    ['color_name' => 'Milo', 'color_hex' => '#B08968', 'stock' => 16],
                    ['color_name' => 'Abu Muda', 'color_hex' => '#B8BEC2', 'stock' => 15],
                ],
            ],
            [
                'category' => 'segi-empat',
                'name' => 'Segi Empat Paris Jadul Premium',
                'slug' => 'segi-empat-paris-jadul-premium',
                'sku' => 'ZBK-SGE-002',
                'material' => 'Katun Paris Premium',
                'size' => '110 x 110 cm',
                'price' => 35000,
                'image_path' => 'images/products/segi-empat-voal.svg',
                'is_featured' => false,
                'description' => 'Segi empat Paris premium favorit harian yang adem, ringan, tidak budeg di telinga, dan mudah dibentuk.',
                'variants' => [
                    ['color_name' => 'Hitam', 'color_hex' => '#1F2421', 'stock' => 40],
                    ['color_name' => 'Putih Tulang', 'color_hex' => '#F8F5EE', 'stock' => 22],
                    ['color_name' => 'Cokelat Pramuka', 'color_hex' => '#5C4033', 'stock' => 19],
                    ['color_name' => 'Terracotta', 'color_hex' => '#C06C50', 'stock' => 8],
                ],
            ],
            [
                'category' => 'bergo-khimar-syari',
                'name' => 'Khimar Syar\'i Madina Pet Antem',
                'slug' => 'khimar-syari-madina-pet-antem',
                'sku' => 'ZBK-KHM-001',
                'material' => 'Ceruty 2 Layer Premium',
                'size' => 'PD 90 cm / PB 115 cm',
                'price' => 95000,
                'image_path' => 'images/products/khimar-syari.svg',
                'is_featured' => true,
                'description' => 'Khimar syar\'i 2 lapis tidak menerawang dengan busa pet antem (anti tembem) yang nyaman menempel di wajah.',
                'variants' => [
                    ['color_name' => 'Emerald', 'color_hex' => '#1B4332', 'stock' => 15],
                    ['color_name' => 'Hitam', 'color_hex' => '#1F2421', 'stock' => 20],
                    ['color_name' => 'Dusty Mauve', 'color_hex' => '#A67C89', 'stock' => 11],
                    ['color_name' => 'Cream', 'color_hex' => '#EAE0D5', 'stock' => 2],
                ],
            ],
            [
                'category' => 'bergo-khimar-syari',
                'name' => 'Bergo Maryam Jersey Super Harian',
                'slug' => 'bergo-maryam-jersey-super-harian',
                'sku' => 'ZBK-BRG-002',
                'material' => 'Jersey Korea Premium',
                'size' => 'PD 75 cm / PB 90 cm',
                'price' => 42000,
                'image_path' => 'images/products/khimar-syari.svg',
                'is_featured' => false,
                'description' => 'Bergo instan harian berbahan jersey Korea dingin dan elastis, praktis langsung pakai untuk di rumah maupun keluar rumah.',
                'variants' => [
                    ['color_name' => 'Mocca', 'color_hex' => '#A47E65', 'stock' => 28],
                    ['color_name' => 'Navy', 'color_hex' => '#1D3557', 'stock' => 24],
                    ['color_name' => 'Maroon', 'color_hex' => '#6A1B29', 'stock' => 16],
                ],
            ],
            [
                'category' => 'gamis-busana-muslimah',
                'name' => 'Gamis Syar\'i Medina Crinkle Airflow',
                'slug' => 'gamis-syari-medina-crinkle-airflow',
                'sku' => 'ZBK-GMS-001',
                'material' => 'Crinkle Airflow Premium',
                'size' => 'All Size (LD 110 / PB 138 cm)',
                'price' => 185000,
                'image_path' => 'images/products/gamis-syari.svg',
                'is_featured' => true,
                'description' => 'Gamis syar\'i busui friendly (resleting depan), wudhu friendly (manset karet lembut), dan dilengkapi saku kanan-kiri.',
                'variants' => [
                    ['color_name' => 'Espresso', 'color_hex' => '#4A3728', 'stock' => 12],
                    ['color_name' => 'Sage Olive', 'color_hex' => '#6B7D65', 'stock' => 10],
                    ['color_name' => 'Hitam', 'color_hex' => '#1F2421', 'stock' => 14],
                    ['color_name' => 'Dusty Rose', 'color_hex' => '#C98A93', 'stock' => 0],
                ],
            ],
            [
                'category' => 'gamis-busana-muslimah',
                'name' => 'Abaya Zahra Madinah Silk Embroidery',
                'slug' => 'abaya-zahra-madinah-silk-embroidery',
                'sku' => 'ZBK-GMS-002',
                'material' => 'Madinah Silk + Bordir Halus',
                'size' => 'M / L / XL (PB 140 cm)',
                'price' => 245000,
                'image_path' => 'images/products/gamis-syari.svg',
                'is_featured' => true,
                'description' => 'Abaya elegan dengan detail bordir minimalis di bagian lengan, potongan longgar syar\'i yang anggun dan nyaman.',
                'variants' => [
                    ['color_name' => 'Jet Black', 'color_hex' => '#141715', 'stock' => 9],
                    ['color_name' => 'Sand Beige', 'color_hex' => '#D6C5B3', 'stock' => 7],
                    ['color_name' => 'Forest Emerald', 'color_hex' => '#1B4332', 'stock' => 5],
                ],
            ],
            [
                'category' => 'mukena-ibadah',
                'name' => 'Mukena Silk Jacquard Zahra Travel Pouch',
                'slug' => 'mukena-silk-jacquard-zahra-travel-pouch',
                'sku' => 'ZBK-MKN-001',
                'material' => 'Silk Jacquard Adem',
                'size' => 'Dewasa Jumbo + Pouch',
                'price' => 210000,
                'image_path' => 'images/products/mukena-silk.svg',
                'is_featured' => true,
                'description' => 'Mukena eksklusif bahan silk jacquard ringan dan sejuk, dilengkapi tas pouch cantik dan sajadah muka.',
                'variants' => [
                    ['color_name' => 'Lilac Mist', 'color_hex' => '#B8A9C9', 'stock' => 11],
                    ['color_name' => 'Broken White', 'color_hex' => '#F7F5F0', 'stock' => 14],
                    ['color_name' => 'Sage', 'color_hex' => '#8CA693', 'stock' => 8],
                ],
            ],
            [
                'category' => 'inner-aksesoris',
                'name' => 'Ciput Rajut Inner Premium Anti Pusing',
                'slug' => 'ciput-rajut-inner-premium-anti-pusing',
                'sku' => 'ZBK-INR-001',
                'material' => 'Rajut Anysa Breathable',
                'size' => 'All Size Elastis',
                'price' => 20000,
                'image_path' => 'images/products/inner-hijab.svg',
                'is_featured' => false,
                'description' => 'Inner hijab rajut lembut yang tidak menekan telinga, menyerap keringat, dan menjaga hijab tetap rapi.',
                'variants' => [
                    ['color_name' => 'Hitam', 'color_hex' => '#1F2421', 'stock' => 50],
                    ['color_name' => 'Nude', 'color_hex' => '#D8BFAA', 'stock' => 40],
                    ['color_name' => 'Navy', 'color_hex' => '#1D3557', 'stock' => 30],
                ],
            ],
        ];

        $sampleVariant = null;
        foreach ($productsData as $pData) {
            $category = $categories[$pData['category']];
            $product = Product::updateOrCreate(
                ['sku' => $pData['sku']],
                [
                    'category_id' => $category->id,
                    'name' => $pData['name'],
                    'slug' => $pData['slug'],
                    'material' => $pData['material'],
                    'size' => $pData['size'],
                    'price' => $pData['price'],
                    'description' => $pData['description'],
                    'image_path' => $pData['image_path'],
                    'is_featured' => $pData['is_featured'],
                    'is_active' => true,
                ]
            );

            foreach ($pData['variants'] as $idx => $vData) {
                $skuVar = $pData['sku'] . '-V' . ($idx + 1);
                $variant = ProductVariant::updateOrCreate(
                    ['sku_variant' => $skuVar],
                    [
                        'product_id' => $product->id,
                        'color_name' => $vData['color_name'],
                        'color_hex' => $vData['color_hex'],
                        'stock' => $vData['stock'],
                        'is_active' => true,
                    ]
                );

                if ($sampleVariant === null) {
                    $sampleVariant = $variant;
                }
            }
        }

        // 4. Contoh Transaksi Awal agar Dashboard & Riwayat langsung informatif
        if (Order::count() === 0 && $sampleVariant) {
            $subtotal = $sampleVariant->product->price * 2;
            $discount = (int) round($subtotal * 0.10);
            $shipping = 15000;
            $total = $subtotal - $discount + $shipping;

            $order = Order::create([
                'order_number' => 'INV-ZBK-' . now()->format('Ymd') . '-0001',
                'user_id' => $memberUser->id,
                'customer_name' => $memberUser->name,
                'customer_phone' => $memberUser->phone,
                'customer_email' => $memberUser->email,
                'delivery_method' => 'shipping',
                'shipping_address' => $memberUser->address,
                'shipping_city' => $memberUser->city,
                'shipping_postal_code' => $memberUser->postal_code,
                'courier' => 'JNE Reguler',
                'tracking_number' => 'JNEGRT00928172',
                'subtotal' => $subtotal,
                'member_discount_rate' => 10.00,
                'discount_amount' => $discount,
                'shipping_cost' => $shipping,
                'total_amount' => $total,
                'member_code_used' => 'ZBK-2026-0001',
                'status' => 'completed',
                'payment_status' => 'paid',
                'paid_at' => now()->subDays(2),
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $sampleVariant->product_id,
                'product_variant_id' => $sampleVariant->id,
                'product_name' => $sampleVariant->product->name,
                'color_name' => $sampleVariant->color_name,
                'unit_price' => $sampleVariant->product->price,
                'quantity' => 2,
                'line_total' => $subtotal,
            ]);

            Payment::create([
                'order_id' => $order->id,
                'gateway_provider' => 'simpay_sandbox',
                'payment_reference' => 'PAY-ZBK-SAMPLE-0001',
                'payment_channel' => 'va_bca',
                'va_or_payment_code' => '3901081200000112',
                'amount' => $total,
                'transaction_status' => 'settlement',
                'settled_at' => now()->subDays(2),
                'payload_callback' => [
                    'transaction_status' => 'settlement',
                    'gross_amount' => $total,
                    'channel' => 'va_bca',
                ],
            ]);

            StockMovement::create([
                'product_variant_id' => $sampleVariant->id,
                'user_id' => $admin->id,
                'type' => 'order',
                'quantity' => -2,
                'stock_before' => $sampleVariant->stock + 2,
                'stock_after' => $sampleVariant->stock,
                'reference' => $order->order_number,
                'notes' => 'Contoh transaksi pesanan member selesai',
            ]);
        }
    }
}
