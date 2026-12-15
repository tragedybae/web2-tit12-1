<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// เเสดงหน้าเเรก
Route::get('/', [ProductController::class, 'index'])->name('products.index');

// เเสดงหน้าฟอร์มเพิ่มสินค้า
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');

// สั่งให้สร้างข้อมูลสินค้าใหม่ในฐานข้อมูล
Route::post('/products', [ProductController::class, 'store'])
    ->name('products.store');
