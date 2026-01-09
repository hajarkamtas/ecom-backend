<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;

Route::get('/prods', [ProductController::class, 'index'])->name('products.index');

Route::get('/prods/{id}/show', [ProductController::class, 'show'])->name('product.show');

Route::get('/prods/form', [ProductController::class, 'form'])->name('products.form');

Route::post('/prods/store', [ProductController::class, 'store'])->name('products.store');

Route::get('/prods', [ProductController::class, 'index'])->name('products.index');

Route::get('/prods/{id}/del',[ProductController::class,'del'])->name('product.del');

Route::get('/prods/{id}/edit',[ProductController::class,'edit'])->name('product.edit');

Route::post('/prods/{id}/update',[ProductController::class,'update'])->name('product.update');

Route::post('/prods//search',[ProductController::class,'search'])->name('products.search');


Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'loginForm'])->name('auth.login');
Route::post('/login/check', [AuthController::class, 'check'])->name('auth.check');
Route::get('/logout', [AuthController::class, 'logout'])->name('auth.logout');
Route::post('/prods/{id}/add2cart', [ProductController::class, 'add2cart'])->name('products.add2cart');
Route::get('/cart', [ProductController::class, 'cart'])->name('product.cart');
Route::get('/cart/remove/{id}', [ProductController::class, 'removeFromCart'])->name('cart.remove');
Route::get('/cart/clear', [ProductController::class, 'clearCart'])->name('cart.clear');
Route::get('/order', [ProductController::class, 'orderForm'])->name('order.form');
Route::post('/order/validate', [ProductController::class, 'validateOrder'])->name('order.validate');
Route::post('/order/confirm', [ProductController::class, 'confirmOrder'])->name('order.confirm');
Route::get('/product/{id}/pdf', [ProductController::class, 'productPdf'])->name('product.pdf');





