<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\ReportController;

// ===== AUTH ROUTES =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ===== PROTECTED ROUTES (harus login) =====
Route::middleware('auth')->group(function () {

    // Redirect root ke dashboard
    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Input Orders
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::patch('/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('orders.status');

    // Stock
    Route::get('/stock', [StockController::class, 'index'])->name('stock.index');
    Route::patch('/stock/{id}', [StockController::class, 'update'])->name('stock.update');
    Route::post('/stock/apply-ai', [StockController::class, 'applyAi'])->name('stock.apply-ai');
    Route::post('/stock/apply-custom', [StockController::class, 'applyCustom'])->name('stock.apply-custom');

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});