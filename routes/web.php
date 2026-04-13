<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

// ── Public routes ──────────────────────────────────────────────────────────────
Route::get('/', function () {
    return view('welcome');
});

// ── Authenticated routes ────────────────────────────────────────────────────────
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Products (full resource: index, create, store, show, edit, update, destroy)
    Route::resource('products', ProductController::class);

    // Stocks  (no create/edit pages — handled inline on the Stock view)
    Route::resource('stocks', StockController::class)->except(['create', 'edit', 'show']);

    // Suppliers (no create/edit pages — handled inline on the Supplier view)
    Route::resource('suppliers', SupplierController::class)->except(['create', 'edit', 'show']);
});

// Breeze auth routes (login, register, password reset, etc.)
require __DIR__.'/auth.php';