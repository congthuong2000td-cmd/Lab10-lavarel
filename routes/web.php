<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryProductController;
use App\Http\Controllers\BrandProductController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/danh-muc-san-pham/{slug}', [HomeController::class, 'category'])->name('category.show');
Route::get('/thuong-hieu-san-pham/{slug}', [HomeController::class, 'brand'])->name('brand.show');

Route::prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.login');
    Route::post('/login', [AdminController::class, 'login'])->name('admin.login.submit');
    Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');
});

Route::middleware('admin.auth')->prefix('')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    Route::prefix('category-product')->group(function () {
        Route::get('/add', [CategoryProductController::class, 'create'])->name('category.create');
        Route::post('/', [CategoryProductController::class, 'store'])->name('category.store');
        Route::get('/', [CategoryProductController::class, 'index'])->name('category.index');
        Route::get('/{id}/edit', [CategoryProductController::class, 'edit'])->name('category.edit');
        Route::put('/{id}', [CategoryProductController::class, 'update'])->name('category.update');
        Route::delete('/{id}', [CategoryProductController::class, 'destroy'])->name('category.destroy');
        Route::patch('/{id}/status', [CategoryProductController::class, 'toggle'])->name('category.toggle');
    });

    Route::prefix('brand-product')->group(function () {
        Route::get('/add', [BrandProductController::class, 'create'])->name('brand.create');
        Route::post('/', [BrandProductController::class, 'store'])->name('brand.store');
        Route::get('/', [BrandProductController::class, 'index'])->name('brand.index');
        Route::get('/{id}/edit', [BrandProductController::class, 'edit'])->name('brand.edit');
        Route::put('/{id}', [BrandProductController::class, 'update'])->name('brand.update');
        Route::delete('/{id}', [BrandProductController::class, 'destroy'])->name('brand.destroy');
        Route::patch('/{id}/status', [BrandProductController::class, 'toggle'])->name('brand.toggle');
    });
});
