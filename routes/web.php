<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\BlackboxController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\RestockLogController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;
use App\Http\Controllers\Kasir\DashboardController as KasirDashboard;
use App\Http\Controllers\Kasir\TransactionController;
use App\Models\Product;

Route::get('/', fn() => redirect()->route('login'));

// Auth
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware('guest');
Route::post('/logout',[AuthController::class, 'logout'])->name('logout');

// API notifikasi stok (polling)
Route::get('/api/low-stock', function () {
    $count = Product::where('stock', '<=', \Illuminate\Support\Facades\DB::raw('min_stock'))->count();
    $items = Product::where('stock', '<=', \Illuminate\Support\Facades\DB::raw('min_stock'))
        ->orderBy('stock')->limit(8)->get(['id','name','stock','min_stock','unit']);
    return response()->json(compact('count', 'items'));
})->middleware('auth')->name('api.low-stock');

// Admin routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    // Produk
    Route::resource('products', ProductController::class);
    Route::post('products/{product}/restock', [ProductController::class, 'restock'])->name('products.restock');

    // Kasir
    Route::resource('users', UserController::class)->except(['show']);

    // Laporan
    Route::get('/reports',         [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/daily',   [ReportController::class, 'daily'])->name('reports.daily');
    Route::get('/reports/export',  [ReportController::class, 'export'])->name('reports.export');

    // Riwayat Restok
    Route::get('/restock-logs', [RestockLogController::class, 'index'])->name('restock-logs.index');

    // Transaksi (admin: detail + batalkan)
    Route::get('/transactions/{transaction}',        [AdminTransactionController::class, 'show'])->name('transactions.show');
    Route::post('/transactions/{transaction}/cancel',[AdminTransactionController::class, 'cancel'])->name('transactions.cancel');

    // Profil Toko
    Route::get('/settings',  [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');

    // Blackbox Testing
    Route::get('/blackbox', [BlackboxController::class, 'index'])->name('blackbox.index');
});

// Kasir routes
Route::prefix('kasir')->name('kasir.')->middleware(['auth', 'role:kasir'])->group(function () {
    Route::get('/dashboard', [KasirDashboard::class, 'index'])->name('dashboard');

    Route::get('/transactions',           [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/create',    [TransactionController::class, 'create'])->name('transactions.create');
    Route::post('/transactions',          [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
});
