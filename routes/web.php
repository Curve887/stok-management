<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\GeneratedReportController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockAdjustmentController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('items', ItemController::class)->except(['show']);
    Route::resource('suppliers', SupplierController::class)->except(['show']);

    Route::resource('stock-ins', StockInController::class)->only(['index', 'create', 'store']);
    Route::resource('stock-outs', StockOutController::class)->only(['index', 'create', 'store']);
    Route::resource('stock-adjustments', StockAdjustmentController::class)->only(['index', 'create', 'store']);

    Route::prefix('inventory')->name('inventory.')->group(function () {
        Route::get('/current-stock', [InventoryController::class, 'currentStock'])->name('current-stock');
        Route::get('/low-stock', [InventoryController::class, 'lowStock'])->name('low-stock');
        Route::get('/stock-card/{item}', [InventoryController::class, 'stockCard'])->name('stock-card');
    });

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('/reports/export', [ReportController::class, 'export'])->name('reports.export');
    Route::get('/reports/history', [GeneratedReportController::class, 'index'])->name('reports.history');
    Route::get('/reports/{report}/download', [GeneratedReportController::class, 'download'])->name('reports.download');
});
