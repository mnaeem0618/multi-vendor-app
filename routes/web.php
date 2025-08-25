<?php

use App\Http\Controllers\admin\AdminProductController;
use App\Http\Controllers\admin\Dashboard;
use App\Http\Controllers\Home;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\vendor\Dashboard as VendorDashboard;
use App\Http\Controllers\vendor\ProductController as VendorProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [Home::class, 'index']);

// Route::get('/', fn() => to_route('login'));

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [Dashboard::class, 'index'])->name('admin.dashboard');
    Route::get('/products', [AdminProductController::class, 'index'])->name('admin.products.index');
    Route::put('/products/{product}/approve', [AdminProductController::class, 'approve'])->name('admin.products.approve');
    Route::put('/products/{product}/reject', [AdminProductController::class, 'reject'])->name('admin.products.reject');
    Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])->name('admin.products.destroy');
});

Route::middleware(['auth', 'role:vendor'])->prefix('vendor')->group(function () {
    Route::get('/dashboard', [VendorDashboard::class, 'index'])->name('vendor.dashboard');
    Route::get('products', [VendorProductController::class, 'index'])->name('vendor.products.index');
    Route::post('products', [VendorProductController::class, 'store'])->name('vendor.products.store');
    Route::get('products/{product}/edit', [VendorProductController::class, 'edit'])->name('vendor.products.edit');
    Route::put('products/{product}', [VendorProductController::class, 'update'])->name('vendor.products.update');
    Route::delete('products/{product}', [VendorProductController::class, 'destroy'])->name('vendor.products.destroy');
});

require __DIR__ . '/auth.php';
