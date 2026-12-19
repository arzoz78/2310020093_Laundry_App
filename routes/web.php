<?php

use App\Http\Controllers\BranchController;
use App\Http\Controllers\BranchServicePriceController;
use App\Http\Controllers\CashSessionController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware(['auth', 'branch.active'])->group(function () {
    Route::get('/dashboard', [ReportController::class, 'dashboard'])->name('dashboard');
    Route::post('/branch/switch', [BranchController::class, 'switch'])->name('branch.switch');

    // Master data
    Route::resource('customers', CustomerController::class);
    Route::resource('services', ServiceController::class)->except(['show']);
    Route::resource('branch-prices', BranchServicePriceController::class)->except(['show']);
    Route::resource('payment-methods', PaymentMethodController::class)->except(['show']);

    // Order / POS
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/print', [OrderController::class, 'print'])->name('orders.print');

    // Produksi / QC
    Route::get('/production', [ProductionController::class, 'index'])->name('production.index');
    Route::post('/production/{item}/status', [ProductionController::class, 'updateStatus'])->name('production.update-status');
    Route::get('/production/qc', [ProductionController::class, 'qc'])->name('production.qc');
    Route::post('/production/{order}/complete', [ProductionController::class, 'complete'])->name('production.complete');

    // Pembayaran
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/{order}', [PaymentController::class, 'create'])->name('payments.create');
    Route::post('/payments/{order}', [PaymentController::class, 'store'])->name('payments.store');

    // Sesi Kas
    Route::get('/cash-sessions', [CashSessionController::class, 'index'])->name('cash-sessions.index');
    Route::post('/cash-sessions/open', [CashSessionController::class, 'open'])->name('cash-sessions.open');
    Route::post('/cash-sessions/{session}/close', [CashSessionController::class, 'close'])->name('cash-sessions.close');

    // Laporan
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');

    // Komplain
    Route::get('/complaints', [ComplaintController::class, 'index'])->name('complaints.index');
    Route::get('/complaints/{order}', [ComplaintController::class, 'create'])->name('complaints.create');
    Route::post('/complaints/{order}', [ComplaintController::class, 'store'])->name('complaints.store');
});

require __DIR__.'/auth.php';
