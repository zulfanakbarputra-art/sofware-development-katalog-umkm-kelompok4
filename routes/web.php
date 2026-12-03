<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/pesan', OrderController::class)->middleware('throttle:20,1')->name('order');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
    });

    Route::middleware('auth')->group(function () {
        Route::redirect('/', '/admin/produk');
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('produk', [ProductController::class, 'index'])->name('products.index');
        Route::get('produk/tambah', [ProductController::class, 'create'])->name('products.create');
        Route::post('produk', [ProductController::class, 'store'])->name('products.store');
        Route::get('produk/{product}/ubah', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('produk/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('produk/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
        Route::get('info-usaha', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('info-usaha', [SettingController::class, 'update'])->name('settings.update');
    });
});
