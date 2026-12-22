<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AdminCurationController;
use App\Http\Controllers\AuctionController;
use App\Http\Controllers\AuctionBrowseController;
use App\Http\Controllers\BidController;
use App\Http\Controllers\BuyerOrderController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SellerOrderController;
use App\Http\Controllers\SettingsController;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Registrasi dan Login
Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Dashboard Admin dan Kurasi Produk
Route::middleware(['auth', 'role:admin'])->group(function () {

    // Dashboard Admin
    Route::get('/admin/dashboard', function () {
        return 'Dashboard Admin ThriftLoop';
    })->name('dashboard.admin');

    // Menampilkan daftar produk yang menunggu kurasi
    Route::get('/admin/curation', [AdminCurationController::class, 'index'])
        ->name('admin.curation.index');

    // Menampilkan detail produk
    Route::get('/admin/curation/{product}', [AdminCurationController::class, 'show'])
        ->name('admin.curation.show');

    // Memproses hasil verifikasi produk
    Route::post('/admin/curation/{product}/verify', [AdminCurationController::class, 'verify'])
        ->name('admin.curation.verify');
});

// Dashboard Seller dan Produk
Route::middleware(['auth', 'role:seller'])->group(function () {

    // Dashboard Seller
    Route::get('/seller/dashboard', function () {
        return 'Dashboard Seller ThriftLoop';
    })->name('dashboard.seller');

    // Menampilkan daftar produk milik Seller
    Route::get('/seller/products', [ProductController::class, 'index'])
        ->name('seller.products.index');

    // Menampilkan formulir tambah produk
    Route::get('/seller/products/create', [ProductController::class, 'create'])
        ->name('seller.products.create');

    // Menyimpan produk baru
    Route::post('/seller/products', [ProductController::class, 'store'])
        ->name('seller.products.store');

    // Lelang Saya: daftar lelang milik Seller
    Route::get('/seller/auctions', [AuctionController::class, 'index'])
        ->name('seller.auctions.index');

    // Form buka lelang untuk produk yang sudah lolos kurasi
    Route::get('/seller/products/{product}/auction/create', [AuctionController::class, 'create'])
        ->name('seller.auctions.create');

    // Menyimpan lelang baru
    Route::post('/seller/products/{product}/auction', [AuctionController::class, 'store'])
        ->name('seller.auctions.store');

    // Membatalkan lelang (hanya jika belum ada bid)
    Route::post('/seller/auctions/{auction}/cancel', [AuctionController::class, 'cancel'])
        ->name('seller.auctions.cancel');

    // Terima Bid Sekarang (menutup lelang lebih awal)
    Route::post('/seller/auctions/{auction}/accept', [AuctionController::class, 'accept'])
        ->name('seller.auctions.accept');

    // Penjualan: pesanan hasil lelang dan konfirmasi bukti transfer
    Route::get('/seller/orders', [SellerOrderController::class, 'index'])
        ->name('seller.orders.index');

    Route::post('/seller/orders/{order}/confirm', [SellerOrderController::class, 'confirm'])
        ->name('seller.orders.confirm');

    Route::post('/seller/orders/{order}/reject', [SellerOrderController::class, 'reject'])
        ->name('seller.orders.reject');
});

// Halaman lelang (bisa dilihat semua pengguna yang login)
Route::middleware('auth')->group(function () {

    // Daftar lelang yang sedang berjalan
    Route::get('/auctions', [AuctionBrowseController::class, 'index'])
        ->name('auctions.index');

    // Detail lelang
    Route::get('/auctions/{auction}', [AuctionBrowseController::class, 'show'])
        ->name('auctions.show');

    // Data lelang terbaru (JSON) untuk update otomatis di halaman detail
    Route::get('/auctions/{auction}/status', [AuctionBrowseController::class, 'status'])
        ->name('auctions.status');
});

// Fitur Buyer: pasang bid dan pesanan
Route::middleware(['auth', 'role:buyer'])->group(function () {

    // Pasang bid
    Route::post('/auctions/{auction}/bids', [BidController::class, 'store'])
        ->name('bids.store');

    // Pesanan Saya (termasuk hasil menang lelang)
    Route::get('/buyer/orders', [BuyerOrderController::class, 'index'])
        ->name('buyer.orders.index');

    // Tombol Bayar di daftar pesanan, diarahkan ke halaman pembayaran
    Route::post('/buyer/orders/{order}/pay', [BuyerOrderController::class, 'pay'])
        ->name('buyer.orders.pay');

    // Halaman pembayaran: rekening seller dan unggah bukti transfer
    Route::get('/buyer/orders/{order}/bayar', [BuyerOrderController::class, 'checkout'])
        ->name('buyer.orders.checkout');

    Route::post('/buyer/orders/{order}/bukti', [BuyerOrderController::class, 'uploadProof'])
        ->name('buyer.orders.proof');
});

// Notifikasi lelang (semua pengguna yang login)
Route::middleware('auth')->group(function () {
    Route::get('/notifikasi', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::post('/notifikasi/baca', [NotificationController::class, 'markAllRead'])
        ->name('notifications.read');
});

// Pengaturan akun (semua pengguna yang login)
Route::middleware('auth')->group(function () {
    Route::get('/pengaturan', [SettingsController::class, 'index'])
        ->name('settings.index');

    Route::put('/pengaturan/profil', [SettingsController::class, 'updateProfile'])
        ->name('settings.profile');

    Route::put('/pengaturan/password', [SettingsController::class, 'updatePassword'])
        ->name('settings.password');

    Route::put('/pengaturan/rekening', [SettingsController::class, 'updateBank'])
        ->name('settings.bank');

    Route::post('/pengaturan/pindah-akun', [SettingsController::class, 'switchAccount'])
        ->name('settings.switch');
});
