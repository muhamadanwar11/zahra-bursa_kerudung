# Website E-Commerce Toko Zahra Bursa Kerudung

Aplikasi e-commerce berbasis web untuk **Toko Zahra Bursa Kerudung** (Jalan Pramuka No. 9, Komplek Ruko IBC Blok B.9 dan B.36, Pakuwon, Kabupaten Garut, Jawa Barat 44117) yang dibangun menggunakan **Laravel 12** dan **MySQL** sesuai rancangan pada proposal Capstone Project.

## Fitur Utama

1. **Katalog Produk & Ketersediaan Stok Warna Real-Time**
   - Pencarian produk, filter kategori, filter warna yang tersedia, dan filter stok siap kirim.
   - Setiap produk memiliki varian warna beserta jumlah stok masing-masing warna secara real-time.
2. **Keanggotaan Digital (Diskon 10% Otomatis)**
   - Pelanggan dapat mendaftar/mengaktifkan Kartu Member Digital (`ZBK-YYYY-XXXX`) tanpa kartu fisik.
   - Potongan harga 10% otomatis diterapkan di keranjang belanja dan checkout bagi member aktif.
3. **Keranjang Belanja & Pemesanan Online**
   - Validasi stok otomatis saat menambah/mengubah jumlah barang di keranjang.
   - Pilihan pengiriman via ekspedisi (JNE, J&T, SiCepat, Kurir Lokal Garut) atau **Ambil di Toko** (gratis ongkir).
4. **Integrasi Payment Gateway**
   - Mendukung kanal Virtual Account (BCA, BNI, BRI, Mandiri), QRIS, GoPay, DANA, dan Kartu Kredit/Debit.
   - Dilengkapi endpoint webhook (`POST /payment-gateway/webhook`) serta simulator Sandbox Payment Gateway untuk menguji pembaruan status pembayaran otomatis (`settlement`, `expire`, `cancel`) beserta pengembalian stok otomatis bila transaksi kedaluwarsa/dibatalkan.
5. **Panel Admin (Owner & Karyawan)**
   - Dashboard ringkasan penjualan, pesanan aktif, jumlah member digital, dan peringatan stok menipis.
   - CRUD Kategori & Produk beserta varian warna, manajemen stok & riwayat pergerakan stok (`stock_movements`), pengelolaan pesanan & nomor resi, manajemen keanggotaan digital, serta laporan rekapitulasi penjualan.

## Cara Menjalankan di Laragon (MySQL)

1. Pastikan **Apache/Nginx** dan **MySQL** di Laragon dalam keadaan aktif (`Start All`).
2. Buat database MySQL baru bernama `zahra_bursa_kerudung` (misalnya via HeidiSQL / phpMyAdmin / terminal MySQL):
   ```sql
   CREATE DATABASE IF NOT EXISTS zahra_bursa_kerudung CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
3. Jalankan migrasi dan seeder data awal:
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```
4. Jalankan server lokal Laravel (atau akses melalui virtual host Laragon):
   ```bash
   php artisan serve
   ```
   Lalu buka `http://127.0.0.1:8000` di browser.

## Akun Demo Pengujian

| Peran | Email | Kata Sandi | Keterangan |
| :--- | :--- | :--- | :--- |
| **Owner / Admin** | `admin@zahrabursakerudung.id` | `password` | Akses penuh `/admin` |
| **Karyawan / Staf** | `karyawan@zahrabursakerudung.id` | `password` | Akses panel pengelola `/admin` |
| **Pelanggan Member** | `member@zahrabursakerudung.id` | `password` | Kode `ZBK-2026-0001` (Diskon 10% aktif) |
| **Pelanggan Reguler** | `pelanggan@zahrabursakerudung.id` | `password` | Non-member (bisa uji aktivasi member) |

## Pengujian Fungsional (Black Box Testing)

Skenario pengujian Black Box tersedia di `tests/Feature/ZahraEcommerceBlackBoxTest.php`.
Untuk menjalankan seluruh pengujian:

```bash
php -d extension=pdo_sqlite artisan test
```
