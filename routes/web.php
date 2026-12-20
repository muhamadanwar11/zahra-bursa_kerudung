<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MemberController as AdminMemberController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\StockController as AdminStockController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\UserAddressController;
use Illuminate\Support\Facades\Route;

// Storefront & Katalog Publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [HomeController::class, 'catalog'])->name('catalog.index');
Route::get('/produk/{slug}', [HomeController::class, 'show'])->name('catalog.show');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->name('login.post');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.post');
});
Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Keranjang Belanja
Route::prefix('keranjang')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/tambah', [CartController::class, 'add'])->name('add');
    Route::post('/beli-sekarang', [CartController::class, 'buyNow'])->name('buy-now');
    Route::patch('/item/{cartItem}', [CartController::class, 'update'])->name('update');
    Route::delete('/item/{cartItem}', [CartController::class, 'remove'])->name('remove');
});

// Payment Gateway Webhook (tanpa CSRF untuk notifikasi server-to-server)
Route::post('/payment-gateway/webhook', [PaymentController::class, 'webhook'])->name('payment.webhook');

// Halaman Pelanggan Terautentikasi
Route::middleware('auth')->group(function () {
    // Checkout & Payment Gateway
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/pembayaran/{order}', [PaymentController::class, 'show'])->name('payment.show');
    Route::post('/pembayaran/{order}/simulasi', [PaymentController::class, 'simulate'])->name('payment.simulate');

    // Riwayat Pesanan & Invoice
    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/pesanan/{order}/invoice', [OrderController::class, 'invoice'])->name('orders.invoice');

    // Keanggotaan Digital (Diskon 10%) & Profil
    Route::get('/member-digital', [MemberController::class, 'index'])->name('member.index');
    Route::get('/member-digital/daftar', [MemberController::class, 'showRegister'])->name('member.register.show');
    Route::post('/member-digital/daftar', [MemberController::class, 'register'])->name('member.register');
    Route::get('/member-digital/pembayaran', [MemberController::class, 'showPayment'])->name('member.payment.show');
    Route::post('/member-digital/pembayaran/simulasi', [MemberController::class, 'simulatePayment'])->name('member.payment.simulate');
    Route::get('/member-digital/aktivasi', [MemberController::class, 'showActivate'])->name('member.activate.show');
    Route::post('/member-digital/verifikasi', [MemberController::class, 'verify'])->name('member.verify');
    Route::post('/member-digital/aktivasi', [MemberController::class, 'activate'])->name('member.activate');
    Route::get('/profil-saya', [MemberController::class, 'profile'])->name('member.profile');
    Route::put('/profil', [MemberController::class, 'updateProfile'])->name('member.profile.update');

    // Buku Alamat Pelanggan
    Route::get('/alamat', [UserAddressController::class, 'index'])->name('addresses.index');
    Route::get('/alamat/tambah', [UserAddressController::class, 'create'])->name('addresses.create');
    Route::post('/alamat', [UserAddressController::class, 'store'])->name('addresses.store');
    Route::get('/alamat/{address}/ubah', [UserAddressController::class, 'edit'])->name('addresses.edit');
    Route::put('/alamat/{address}', [UserAddressController::class, 'update'])->name('addresses.update');
    Route::delete('/alamat/{address}', [UserAddressController::class, 'destroy'])->name('addresses.destroy');
    Route::post('/alamat/{address}/utama', [UserAddressController::class, 'makeDefault'])->name('addresses.make-default');
});

// Verifikasi kartu member (QR) - publik, read-only
Route::get('/member-digital/kartu/{code}', [MemberController::class, 'verifyCard'])->name('member.card.verify');

// Panel Admin (Owner & Karyawan Zahra Bursa Kerudung)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/kategori', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::post('/kategori', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::put('/kategori/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/kategori/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

    Route::resource('/produk', AdminProductController::class)
        ->parameters(['produk' => 'product'])
        ->names('products')
        ->except(['show']);

    Route::get('/stok', [AdminStockController::class, 'index'])->name('stock.index');
    Route::post('/stok/{variant}/sesuaikan', [AdminStockController::class, 'adjust'])->name('stock.adjust');

    Route::get('/pesanan', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/pesanan/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');

    Route::get('/member', [AdminMemberController::class, 'index'])->name('members.index');
    Route::get('/member/tambah', [AdminMemberController::class, 'create'])->name('members.create');
    Route::post('/member', [AdminMemberController::class, 'store'])->name('members.store');
    Route::get('/member/{membership}', [AdminMemberController::class, 'show'])->name('members.show');
    Route::put('/member/{membership}', [AdminMemberController::class, 'update'])->name('members.update');
    Route::post('/member/{membership}/toggle', [AdminMemberController::class, 'toggle'])->name('members.toggle');
    Route::post('/member/{membership}/hubungkan-akun', [AdminMemberController::class, 'linkUser'])->name('members.link-user');
    Route::post('/member/{membership}/lepas-akun', [AdminMemberController::class, 'unlinkUser'])->name('members.unlink-user');

    Route::get('/laporan', [AdminReportController::class, 'index'])->name('reports.index');
});


