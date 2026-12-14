<?php

use App\Http\Controllers\StoreController;
use App\Http\Controllers\SupportChatController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StoreController::class, 'index'])->name('store.index');
Route::get('/products/{product}', [StoreController::class, 'show'])
    ->whereNumber('product')
    ->name('product.show');
Route::post('/products/{product}/wishlist', [StoreController::class, 'toggleWishlist'])
    ->whereNumber('product')
    ->name('wishlist.toggle');
Route::get('/wishlist', [StoreController::class, 'wishlist'])->name('wishlist.index');
Route::post('/products/{product}/reviews', [StoreController::class, 'submitReview'])
    ->whereNumber('product')
    ->name('product.review');
Route::post('/cart/items/{product}', [StoreController::class, 'addToCart'])
    ->whereNumber('product')
    ->name('cart.add');
Route::get('/cart', [StoreController::class, 'cart'])->name('cart.index');
Route::put('/cart/items/{product}', [StoreController::class, 'updateCart'])
    ->whereNumber('product')
    ->name('cart.update');
Route::delete('/cart/items/{product}', [StoreController::class, 'removeFromCart'])
    ->whereNumber('product')
    ->name('cart.remove');
Route::get('/checkout', [StoreController::class, 'checkout'])->name('checkout.index');
Route::post('/checkout', [StoreController::class, 'placeOrder'])->name('checkout.store');
Route::get('/checkout/success/{order}', [StoreController::class, 'orderConfirmation'])
    ->name('checkout.success');
Route::get('/orders', [StoreController::class, 'orderHistory'])->name('orders.index');
Route::get('/chat', [SupportChatController::class, 'index'])->name('chat.index');
Route::post('/chat/messages', [SupportChatController::class, 'send'])->name('chat.send');
