<?php

use App\Http\Controllers\AnalyticsReportController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerBookingController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerPurchaseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FinanceReportController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\RepairController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StockAdjustmentController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    // Profil Pengguna
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ==========================================
    // FASE 2: MASTER DATA
    // ==========================================

    // 1. Kategori Alat (Khusus Admin)
    Route::middleware('role:admin')->group(function () {
        Route::resource('categories', CategoryController::class)
            ->except(['create', 'show']);
    });

    // 2. Inventaris Alat Pendakian
    // Modifikasi Master Alat & Penyesuaian Stok: Khusus Admin
    Route::middleware('role:admin')->group(function () {
        Route::get('/items/create', [ItemController::class, 'create'])->name('items.create');
        Route::post('/items', [ItemController::class, 'store'])->name('items.store');
        Route::get('/items/{item}/edit', [ItemController::class, 'edit'])->name('items.edit');
        Route::put('/items/{item}', [ItemController::class, 'update'])->name('items.update');
        Route::delete('/items/{item}', [ItemController::class, 'destroy'])->name('items.destroy');

        // Penyesuaian Stok + Riwayat
        Route::get('/items/{item}/stock', [StockAdjustmentController::class, 'index'])->name('items.stock.index');
        Route::post('/items/{item}/stock', [StockAdjustmentController::class, 'store'])->name('items.stock.store');
    });

    // Melihat daftar & detail alat: Admin dan Staf
    Route::middleware('role:admin,staff')->group(function () {
        Route::get('/items', [ItemController::class, 'index'])->name('items.index');
        Route::get('/items/{item}', [ItemController::class, 'show'])->name('items.show');
    });

    // 3. Manajemen Pelanggan (Admin dan Staf)
    Route::middleware('role:admin,staff')->group(function () {
        Route::resource('customers', CustomerController::class)
            ->except(['destroy']);
        Route::post('/customers/{customer}/claim-bonus', [CustomerController::class, 'claimBonus'])->name('customers.claim-bonus');
    });

    // Hapus Pelanggan: Khusus Admin
    Route::middleware('role:admin')->group(function () {
        Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');
    });

    // ==========================================
    // FASE 3: TRANSAKSI INTI (ADMIN & STAF)
    // ==========================================
    Route::middleware('role:admin,staff')->group(function () {
        // 1. Pemesanan / Booking (Rute statis sebelum wildcard)
        Route::get('/rentals/create', [RentalController::class, 'create'])->name('rentals.create');
        Route::post('/rentals', [RentalController::class, 'store'])->name('rentals.store');
        Route::post('/rentals/check-availability', [RentalController::class, 'checkAvailability'])->name('rentals.check-availability');

        Route::get('/rentals', [RentalController::class, 'index'])->name('rentals.index');
        Route::get('/rentals/{rental}', [RentalController::class, 'show'])->name('rentals.show');

        // 2. Alur Status: Konfirmasi, Pengambilan, Pengembalian, Pembatalan
        Route::post('/rentals/{rental}/confirm', [RentalController::class, 'confirm'])->name('rentals.confirm');
        Route::get('/rentals/{rental}/pickup', [RentalController::class, 'pickupForm'])->name('rentals.pickup');
        Route::post('/rentals/{rental}/pickup', [RentalController::class, 'pickup'])->name('rentals.pickup.process');
        Route::get('/rentals/{rental}/return', [RentalController::class, 'returnForm'])->name('rentals.return');
        Route::post('/rentals/{rental}/return', [RentalController::class, 'processReturn'])->name('rentals.return.process');
        Route::post('/rentals/{rental}/cancel', [RentalController::class, 'cancel'])->name('rentals.cancel');

        // 3. Pembayaran & Nota Cetak PDF
        Route::post('/rentals/{rental}/payment', [RentalController::class, 'addPayment'])->name('rentals.payment');
        Route::get('/rentals/{rental}/invoice', [RentalController::class, 'invoice'])->name('rentals.invoice');

        // 4. Modul Perbaikan Alat
        Route::get('/repairs', [RepairController::class, 'index'])->name('repairs.index');
        Route::post('/repairs/{item}/complete', [RepairController::class, 'complete'])->name('repairs.complete');
        Route::post('/repairs/{item}/afkir', [RepairController::class, 'afkir'])->name('repairs.afkir');

        // 5. Penjualan Barang (Beli Putus)
        Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');
        Route::get('/sales/create', [SaleController::class, 'create'])->name('sales.create');
        Route::post('/sales', [SaleController::class, 'store'])->name('sales.store');
        Route::get('/sales/{sale}', [SaleController::class, 'show'])->name('sales.show');
        Route::post('/sales/{sale}/confirm', [SaleController::class, 'confirm'])->name('sales.confirm');
        Route::post('/sales/{sale}/cancel', [SaleController::class, 'cancel'])->name('sales.cancel');
    });

    // ==========================================
    // FASE 4: LAPORAN, ANALISIS, USER & PENGATURAN (KHUSUS ADMIN)
    // ==========================================
    Route::middleware('role:admin')->group(function () {
        // 1. Laporan Keuangan & Export Excel/PDF
        Route::get('/reports/finance', [FinanceReportController::class, 'index'])->name('reports.finance');
        Route::get('/reports/finance/export-excel', [FinanceReportController::class, 'exportExcel'])->name('reports.finance.export-excel');
        Route::get('/reports/finance/export-pdf', [FinanceReportController::class, 'exportPdf'])->name('reports.finance.export-pdf');

        // 2. Analisis Data & Visualisasi Deskriptif
        Route::get('/reports/analytics', [AnalyticsReportController::class, 'index'])->name('reports.analytics');

        // 3. Manajemen Pengguna Sistem (CRUD Users)
        Route::resource('users', UserController::class);

        // 4. Pengaturan Usaha & Formula Denda
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    });

    // ==========================================
    // FASE 5: PORTAL PELANGGAN (BOOKING MANDIRI & RIWAYAT)
    // ==========================================
    Route::get('/my/bookings', [CustomerBookingController::class, 'index'])->name('my.bookings.index');
    Route::get('/my/bookings/create', [CustomerBookingController::class, 'create'])->name('my.bookings.create');
    Route::post('/my/bookings', [CustomerBookingController::class, 'store'])->name('my.bookings.store');
    Route::get('/my/bookings/{rental}', [CustomerBookingController::class, 'show'])->name('my.bookings.show');
    Route::get('/my/bookings/{rental}/receipt', [CustomerBookingController::class, 'receipt'])->name('my.bookings.receipt');
    Route::post('/my/bookings/{rental}/cancel', [CustomerBookingController::class, 'cancel'])->name('my.bookings.cancel');

    // Portal Pembelian Barang Pelanggan (Beli Putus)
    Route::get('/my/purchases', [CustomerPurchaseController::class, 'index'])->name('my.purchases.index');
    Route::get('/my/purchases/create', [CustomerPurchaseController::class, 'create'])->name('my.purchases.create');
    Route::post('/my/purchases', [CustomerPurchaseController::class, 'store'])->name('my.purchases.store');
    Route::get('/my/purchases/{sale}', [CustomerPurchaseController::class, 'show'])->name('my.purchases.show');
    Route::post('/my/purchases/{sale}/cancel', [CustomerPurchaseController::class, 'cancel'])->name('my.purchases.cancel');

    // Checkout Keranjang Gabungan
    Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
    Route::get('/cart/success', [CartController::class, 'success'])->name('cart.success');
});

// ==========================================
// FASE 5: KATALOG PUBLIK, KERANJANG & CEK KETERSEDIAAN ALAT
// ==========================================
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/shop', [CatalogController::class, 'shop'])->name('shop.index');
Route::get('/catalog/availability', [CatalogController::class, 'availability'])->name('catalog.availability');

// Keranjang Belanja & Sewa Publik
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

require __DIR__.'/auth.php';
