<?php

use App\Http\Controllers\Account;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TrackOrderController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

/*
| Storefront
*/
Route::get('/', HomeController::class)->name('home');
Route::get('/shop', [CatalogController::class, 'index'])->name('shop.index');
Route::get('/shop/category/{category}', [CatalogController::class, 'category'])->name('shop.category');
Route::get('/products/{product}', [CatalogController::class, 'show'])->name('products.show');
Route::view('/about', 'pages.about')->name('about');

Route::get('/track', [TrackOrderController::class, 'create'])->name('track.create');
Route::post('/track', [TrackOrderController::class, 'store'])->middleware('throttle:10,1')->name('track.store');

Route::prefix('bag')->name('cart.')->controller(CartController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/items/{product}', 'store')->name('store');
    Route::patch('/items/{product}', 'update')->name('update');
    Route::delete('/items/{product}', 'destroy')->name('destroy');
    Route::post('/promo', 'applyPromo')->name('promo.apply');
    Route::delete('/promo', 'removePromo')->name('promo.remove');
});

/*
| Authentication
*/
Route::middleware('guest')->group(function () {
    Route::get('/register', [Auth\RegisterController::class, 'create'])->name('register');
    Route::post('/register', [Auth\RegisterController::class, 'store'])->middleware('throttle:6,1');
    Route::get('/login', [Auth\LoginController::class, 'create'])->name('login');
    Route::post('/login', [Auth\LoginController::class, 'store']);
});
Route::post('/logout', [Auth\LoginController::class, 'destroy'])->middleware('auth')->name('logout');

/*
| Customer account
*/
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');

    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

    Route::prefix('account')->name('account.')->group(function () {
        Route::get('/orders', [Account\OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [Account\OrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{order}/pay', [Account\OrderController::class, 'pay'])->name('orders.pay');
        Route::post('/orders/{order}/cancel', [Account\OrderController::class, 'cancel'])->name('orders.cancel');

        Route::get('/profile', [Account\ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [Account\ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [Account\ProfileController::class, 'updatePassword'])->name('profile.password');
    });
});

/*
| Admin
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');

    Route::resource('products', Admin\ProductController::class)->except('show');
    Route::resource('categories', Admin\CategoryController::class)->except('show');
    Route::resource('promos', Admin\PromoController::class)->except('show');

    Route::get('/inventory', [Admin\InventoryController::class, 'index'])->name('inventory.index');
    Route::get('/inventory/{product}', [Admin\InventoryController::class, 'show'])->name('inventory.show');
    Route::post('/inventory/{product}', [Admin\InventoryController::class, 'store'])->name('inventory.store');

    Route::get('/orders', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [Admin\OrderController::class, 'updateStatus'])->name('orders.status');

    Route::get('/customers', [Admin\CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/{customer}', [Admin\CustomerController::class, 'show'])->name('customers.show');

    Route::get('/reports', [Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [Admin\ReportController::class, 'export'])->name('reports.export');
});
