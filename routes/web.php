<?php

use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StoreController::class, 'home'])->name('home');
Route::get('/shop', [StoreController::class, 'shop'])->name('shop');
Route::get('/search', [StoreController::class, 'search'])->name('search');
Route::get('/product/{slug}', [StoreController::class, 'product'])->name('product');
Route::post('/product/{slug}/cart', [StoreController::class, 'addToCart'])->name('product.cart');

Route::get('/cart', [StoreController::class, 'cart'])->name('cart');
Route::post('/cart/update', [StoreController::class, 'cartUpdate'])->name('cart.update');
Route::post('/cart/remove', [StoreController::class, 'cartRemove'])->name('cart.remove');
Route::post('/cart/wishlist', [StoreController::class, 'cartWishlist'])->name('cart.wishlist');

Route::get('/checkout', [StoreController::class, 'checkout'])->name('checkout');
Route::post('/checkout', [StoreController::class, 'placeOrder'])->name('checkout.place');
Route::get('/order-success', [StoreController::class, 'success'])->name('success');

Route::get('/login', [StoreController::class, 'login'])->name('login');
Route::post('/login', [StoreController::class, 'loginAttempt'])->name('login.attempt');
Route::get('/register', [StoreController::class, 'register'])->name('register');
Route::post('/register', [StoreController::class, 'registerAttempt'])->name('register.attempt');
Route::get('/verify', [StoreController::class, 'otp'])->name('otp');
Route::post('/verify', [StoreController::class, 'verify'])->name('verify');
Route::get('/welcome', [StoreController::class, 'welcomeProfile'])->name('welcome');
Route::post('/welcome', [StoreController::class, 'welcomeSave'])->name('welcome.save');
Route::post('/logout', [StoreController::class, 'logout'])->name('logout');

Route::get('/account', [StoreController::class, 'account'])->name('account');
Route::get('/orders', [StoreController::class, 'orders'])->name('orders');
Route::get('/wishlist', [StoreController::class, 'wishlist'])->name('wishlist');
Route::post('/wishlist/add', [StoreController::class, 'wishlistAdd'])->name('wishlist.add');
Route::post('/wishlist/remove', [StoreController::class, 'wishlistRemove'])->name('wishlist.remove');
Route::post('/wishlist/cart', [StoreController::class, 'wishlistCart'])->name('wishlist.cart');
Route::get('/password', [StoreController::class, 'password'])->name('password');
Route::post('/password', [StoreController::class, 'passwordSend'])->name('password.send');

Route::get('/design/{slug?}', [StoreController::class, 'design'])->name('design');
Route::post('/design', [StoreController::class, 'designCart'])->name('design.cart');

Route::get('/about', [StoreController::class, 'about'])->name('about');
Route::get('/privacy-policy', [StoreController::class, 'privacy'])->name('privacy');
Route::get('/terms', [StoreController::class, 'terms'])->name('terms');
Route::get('/refund-policy', [StoreController::class, 'refund'])->name('refund');
Route::get('/shipping-policy', [StoreController::class, 'shipping'])->name('shipping');
Route::get('/return-policy', [StoreController::class, 'returns'])->name('returns');
Route::get('/faq', [StoreController::class, 'faq'])->name('faq');
Route::get('/contact', [StoreController::class, 'contact'])->name('contact');
Route::post('/contact', [StoreController::class, 'contactSend'])->name('contact.send');
Route::get('/quote', [StoreController::class, 'quote'])->name('quote');
Route::post('/subscribe', [StoreController::class, 'subscribe'])->name('subscribe');
