<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopOrderController;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Middleware\EnsureValidToken;
use App\Http\Middleware\CheckRole;


Route::get('/error-test', function () {
    session()->flash('error', 'This is a demo error message!');
    return view('error');
})->name('error.test');

Route::get('/error-role', function () {
    session()->flash('error', 'This is a demo error message!');
    return view('error-role');
})->name('error.role');


Route::view('/', 'guest.home')->name('home');
Route::view('/shop', 'guest.shop')->name('shop');
Route::view('/about', 'guest.about')->name('about');
Route::view('/contact', 'guest.contact')->name('contact');
Route::view('/shipping-policy', 'guest.shipping')->name('shipping');

Route::middleware(['check.role:admin', 'valid.token'])
     ->prefix('admin')->name('admin.')->group(function () {

    Route::view('/dashboard', 'admin.dashboard')->name('dashboard');
    Route::view('/manageproducts', 'admin.manageproducts')->name('manageproducts');
    Route::view('/cart', 'admin.cart')->name('cart');

    // Orders
    Route::get   ('/orders',              [ShopOrderController::class, 'index'])->name('orders.index');
    Route::get   ('/orders/create',       [ShopOrderController::class, 'create'])->name('orders.create');
    Route::post  ('/orders',              [ShopOrderController::class, 'adminStore'])->name('orders.store'); 
    Route::get   ('/orders/{order}',      [ShopOrderController::class, 'show'])->name('orders.show');
    Route::get   ('/orders/{order}/edit', [ShopOrderController::class, 'edit'])->name('orders.edit');
    Route::put   ('/orders/{order}',      [ShopOrderController::class, 'update'])->name('orders.update');

    //archive/restore
    Route::post  ('/orders/{order}/archive', [ShopOrderController::class, 'archived'])->name('orders.archived');
    Route::get   ('/orders/archived',        [ShopOrderController::class, 'archivedList'])->name('orders.archivedList');
    Route::post  ('/orders/{id}/restore',    [ShopOrderController::class, 'restore'])->name('orders.restore');
    Route::delete('/orders/{id}',         [ShopOrderController::class, 'destroy'])->name('orders.destroy');
});


Route::middleware(['check.role:customer', 'valid.token'])->group(function () {
    Route::get('/customer/home', function () {
        return view('customer.home');
    });
});

Route::post('/shop/order', [ShopOrderController::class, 'store'])->name('shop.order');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    Route::get('/dashboard', function () {
        return view('admin.dashboard');   
    })->name('dashboard');

    Route::get('/manageproducts', function () {
        return view('admin.manageproducts');
    })->name('manageproducts');

    Route::get('/orders', [ShopOrderController::class, 'index'])->name('orders');
    Route::get('/orders', [ShopOrderController::class, 'index'])->name('orders');


    Route::get('/cart', function () {
        return view('admin.cart');
    })->name('cart');
});
