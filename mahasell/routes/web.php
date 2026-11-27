<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Marketplace\HomeController;
use App\Http\Controllers\Seller\StoreController;
use App\Http\Controllers\Seller\ProductController;
use App\Http\Controllers\Buyer\OrderController;
use App\Http\Controllers\Buyer\ChatController;
use App\Http\Controllers\Buyer\ReviewController;
use App\Http\Controllers\Buyer\FavoriteController;
use App\Http\Controllers\Admin\ModerationController;
use App\Http\Controllers\SuperAdmin\AdminManagementController;

// ==========================================
// 1. HALAMAN PUBLIK
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produk/{slug}', [HomeController::class, 'show'])->name('products.show');
Route::get('/toko/{slug}', [HomeController::class, 'storeProfile'])->name('stores.show');

// ==========================================
// 2. HALAMAN USER LOGIN
// ==========================================
Route::middleware(['auth'])->group(function () {
    // Dashboard Utama User (Ringkasan Akun, Pesanan, Toko)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Tandai Semua Notifikasi Dibaca
    Route::post('/notifications/read-all', function () {
        auth()->user()->unreadNotifications->markAsRead();
        return back();
    })->name('notifications.readAll');

    // Profil Lengkap (Detail & Update Nama, Email, No HP, Password)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Favorit Produk
    Route::get('/favorit', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favorit/{product}', [FavoriteController::class, 'toggle'])->name('favorites.toggle');

    // Chat Pra-Order (Langsung dari halaman Detail Produk)
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/chat/mulai/{product}', [ChatController::class, 'startFromProduct'])->name('chat.start');
    Route::get('/chat/{conversation}', [ChatController::class, 'showConversation'])->name('chat.show');
    Route::post('/chat/{conversation}/kirim', [ChatController::class, 'sendMessage'])->name('chat.send');

    // Transaksi COD & Pembayaran Escrow
    Route::get('/pesanan-saya', [OrderController::class, 'buyerOrders'])->name('orders.buyer');
    Route::post('/order/buat/{product}', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/order/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('/order/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    
    // Upload Bukti Transfer Escrow & Verifikasi Pembayaran
    Route::post('/order/{order}/upload-payment', [OrderController::class, 'uploadPaymentProof'])->name('orders.uploadPayment');
    Route::patch('/order/{order}/verify-payment', [OrderController::class, 'verifyPayment'])->name('orders.verifyPayment');

    // Titik Temu COD
    Route::post('/order/{order}/cod', [OrderController::class, 'proposeCod'])->name('orders.proposeCod');
    Route::patch('/cod/{codLocation}/agree', [OrderController::class, 'agreeCod'])->name('cod.agree');

    // Konfirmasi Selesai + Upload Tanda Bukti Serah Terima Barang
    Route::post('/order/{order}/confirm', [OrderController::class, 'confirmComplete'])->name('orders.confirm');

    // Chat Internal Order, Rating & Laporan
    Route::post('/order/{order}/chat', [ChatController::class, 'store'])->name('chat.store');
    Route::post('/order/{order}/review', [ReviewController::class, 'store'])->name('reviews.store');
    Route::post('/order/{order}/report', [OrderController::class, 'reportOrder'])->name('orders.report');

    // Fitur Seller (Toko & Produk)
    Route::prefix('seller')->name('seller.')->group(function () {
        Route::get('/toko', [StoreController::class, 'index'])->name('store.index');
        Route::post('/toko', [StoreController::class, 'store'])->name('store.store');
        Route::put('/toko', [StoreController::class, 'update'])->name('store.update');
        Route::resource('products', ProductController::class)->except(['show']);
        Route::get('/pesanan-masuk', [OrderController::class, 'sellerOrders'])->name('orders');
    });
});

// ==========================================
// 3. HALAMAN ADMIN & SUPER ADMIN
// ==========================================
Route::middleware(['auth', 'role:admin,super_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [ModerationController::class, 'index'])->name('dashboard');
    
    // Moderasi Produk (Detail, Edit, Hapus, Suspend/Pulihkan)
    Route::get('/products/{product}', [ModerationController::class, 'showProduct'])->name('products.show');
    Route::get('/products/{product}/edit', [ModerationController::class, 'editProduct'])->name('products.edit');
    Route::put('/products/{product}', [ModerationController::class, 'updateProduct'])->name('products.update');
    Route::delete('/products/{product}', [ModerationController::class, 'destroyProduct'])->name('products.destroy');
    Route::patch('/products/{product}/toggle', [ModerationController::class, 'toggleProduct'])->name('products.toggle');

    // Manajemen Pengguna (Detail, Edit, Hapus, Suspend)
    Route::get('/users/{user}', [ModerationController::class, 'showUser'])->name('users.show');
    Route::get('/users/{user}/edit', [ModerationController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}', [ModerationController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [ModerationController::class, 'destroyUser'])->name('users.destroy');
    Route::patch('/users/{user}/suspend', [ModerationController::class, 'toggleUserStatus'])->name('users.suspend');

    // Penanganan Laporan Penipuan / Sengketa
    Route::patch('/reports/{report}/resolve', [ModerationController::class, 'resolveReport'])->name('reports.resolve');
});

Route::middleware(['auth', 'role:super_admin'])->prefix('super-admin')->name('superadmin.')->group(function () {
    Route::get('/', [AdminManagementController::class, 'index'])->name('index');
    Route::post('/create-admin', [AdminManagementController::class, 'storeAdmin'])->name('store');
});

require __DIR__.'/auth.php';