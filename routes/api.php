<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// ==========================================
// GUEST ROUTES (Tidak butuh autentikasi)
// ==========================================
Route::get('/products', [ProductController::class, 'index']);      // List semua produk
Route::get('/products/{id}', [ProductController::class, 'show']);  // Detail produk berdasarkan ID


// ==========================================
// PROTECTED ROUTES (Butuh autentikasi Sanctum)
// ==========================================
Route::middleware('auth:sanctum')->group(function () {
    
    // Cart Routes
    Route::get('/cart', [CartController::class, 'index']);                 // Lihat isi cart & total price
    Route::post('/cart/items', [CartController::class, 'store']);          // Tambah item ke cart
    
    // Update quantity (Mendukung PUT atau PATCH)
    Route::match(['put', 'patch'], '/cart/items/{id}', [CartController::class, 'update']); 
    
    Route::delete('/cart/items/{id}', [CartController::class, 'destroy']); // Hapus 1 item spesifik dari cart
    Route::delete('/cart', [CartController::class, 'clear']);              // Clear seluruh isi cart
    
});