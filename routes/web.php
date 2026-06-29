<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;   // ← ganti CustomerController
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Auth\LoginController;

// ── AUTH ──────────────────────────────────────────────
Route::get('/',      fn() => redirect()->route('login'));
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ── PROTECTED ─────────────────────────────────────────
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('categories', CategoryController::class);
    Route::resource('products',   ProductController::class);
    Route::resource('suppliers',  SupplierController::class);  // ← ganti customers → suppliers
    Route::resource('sales',      SaleController::class);

    // Laporan CRUD
    Route::resource('reports', ReportController::class);
    Route::get('reports/{report}/print', [ReportController::class, 'print'])->name('reports.print');
    Route::get('reports-live/print',     [ReportController::class, 'printLive'])->name('reports.print_live');
});
