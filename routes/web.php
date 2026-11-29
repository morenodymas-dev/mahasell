<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Marketplace\HomeController;
use App\Http\Controllers\Seller\StoreController;
use App\Http\Controllers\Seller\ProductController;
use App\Http\Controllers\Buyer\OrderController;
use App\Http\Controllers\Buyer\ChatController;
use App\Http\Controllers\Buyer\ReviewController;
use App\Http\Controllers\Buyer\FavoriteController;
use App\Http\Controllers\Admin\ModerationController;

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
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('/notifications/read-all', function () {
        auth()->user()->unreadNotifications->markAsRead();
        return back();
    })->name('notifications.readAll');

    // Profil Lengkap
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/security', [ProfileController::class, 'security'])->name('profile.security');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Favorit Produk
    Route::get('/favorit', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favorit/{product}', [FavoriteController::class, 'toggle'])->name('favorites.toggle');

    // Chat Pra-Order
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/chat/mulai/{product}', [ChatController::class, 'startFromProduct'])->name('chat.start');
    Route::get('/chat/{conversation}', [ChatController::class, 'showConversation'])->name('chat.show');
    Route::post('/chat/{conversation}/kirim', [ChatController::class, 'sendMessage'])->name('chat.send');

    // Transaksi COD Murni
    Route::get('/pesanan-saya', [OrderController::class, 'buyerOrders'])->name('orders.buyer');
    Route::post('/order/buat/{product}', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/order/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('/order/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');

    // Titik Temu COD
    Route::post('/order/{order}/cod', [OrderController::class, 'proposeCod'])->name('orders.proposeCod');
    Route::patch('/cod/{codLocation}/agree', [OrderController::class, 'agreeCod'])->name('cod.agree');

    // Konfirmasi Selesai COD
    Route::post('/order/{order}/confirm', [OrderController::class, 'confirmComplete'])->name('orders.confirm');

    // Chat Order, Rating & Laporan
    Route::post('/order/{order}/chat', [ChatController::class, 'store'])->name('chat.store');
    Route::post('/order/{order}/review', [ReviewController::class, 'store'])->name('reviews.store');
    Route::post('/order/{order}/report', [OrderController::class, 'reportOrder'])->name('orders.report');

    // Export PDF & Excel Pengguna
    Route::get('/export/order/{order}/pdf', [ExportController::class, 'orderPdf'])->name('export.order.pdf');
    Route::get('/export/orders/excel', [ExportController::class, 'ordersExcel'])->name('export.orders.excel');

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
// 3. HALAMAN SUPER ADMIN TUNGGAL
// ==========================================
Route::middleware(['auth', 'role:super_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [ModerationController::class, 'index'])->name('dashboard');
    
    // Export Laporan Global & Bulk Action Terpilih
    Route::get('/export/pdf', [ExportController::class, 'adminReportPdf'])->name('export.pdf');
    Route::get('/export/excel', [ExportController::class, 'adminDataExcel'])->name('export.excel');
    Route::post('/users/bulk', [ModerationController::class, 'bulkUsers'])->name('users.bulk');
    Route::post('/stores/bulk', [ModerationController::class, 'bulkStores'])->name('stores.bulk');
    Route::post('/products/bulk', [ModerationController::class, 'bulkProducts'])->name('products.bulk');

    // Manajemen Akun (Admin & Mahasiswa)
    Route::get('/users/create', [ModerationController::class, 'createUser'])->name('users.create');
    Route::post('/users', [ModerationController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{user}', [ModerationController::class, 'showUser'])->name('users.show');
    Route::get('/users/{user}/edit', [ModerationController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}', [ModerationController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [ModerationController::class, 'destroyUser'])->name('users.destroy');

    // Manajemen Lapak / Toko
    Route::get('/stores/{store}/edit', [ModerationController::class, 'editStore'])->name('stores.edit');
    Route::put('/stores/{store}', [ModerationController::class, 'updateStore'])->name('stores.update');
    Route::delete('/stores/{store}', [ModerationController::class, 'destroyStore'])->name('stores.destroy');

    // Moderasi Produk
    Route::get('/products/{product}', [ModerationController::class, 'showProduct'])->name('products.show');
    Route::get('/products/{product}/edit', [ModerationController::class, 'editProduct'])->name('products.edit');
    Route::put('/products/{product}', [ModerationController::class, 'updateProduct'])->name('products.update');
    Route::delete('/products/{product}', [ModerationController::class, 'destroyProduct'])->name('products.destroy');

    // Laporan Sengketa
    Route::patch('/reports/{report}/resolve', [ModerationController::class, 'resolveReport'])->name('reports.resolve');

    Route::put('/reports/{id}/edit', function (Request $request, $id) {$data = [
            'status' => $request->input('status', 'resolved'),
            'updated_at' => now(),
        ];
        if (Schema::hasColumn('reports', 'admin_note')) {
            $data['admin_note'] =$request->input('admin_note');
        } elseif (Schema::hasColumn('reports', 'notes')) {
            $data['notes'] =$request->input('admin_note');
        }
        DB::table('reports')->where('id', $id)->update($data);
        return back()->with('success', 'Laporan masalah berhasil diperbarui.');
    })->name('reports.update');

    Route::delete('/reports/{id}', function ($id) {
        DB::table('reports')->where('id', $id)->delete();
        return back()->with('success', 'Laporan masalah berhasil dihapus.');
    })->name('reports.destroy');
});

require __DIR__.'/auth.php';

use Illuminate\Support\Facades\Response;

Route::get('/storage/{path}', function ($path) {
    $filePath = storage_path('app/public/' . $path);
    if (!file_exists($filePath)) {
        abort(404);
    }
    return Response::file($filePath);
})->where('path', '.*');