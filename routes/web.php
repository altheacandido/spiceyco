<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopOrderController;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Middleware\EnsureValidToken;
use App\Http\Middleware\CheckRole;
use App\Models\Product;
use App\Models\Order;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReviewController;



Route::get('/error-test', function () {
    session()->flash('error', 'This is a demo error message!');
    return view('error');
})->name('error.test');

Route::get('/error-role', function () {
    session()->flash('error', 'This is a demo error message!');
    return view('error-role');
})->name('error.role');


Route::view('/', 'guest.home')->name('home');
Route::get('/shop', [ShopOrderController::class, 'shop'])->name('shop');
Route::view('/about', 'guest.about')->name('about');
Route::view('/contact', 'guest.contact')->name('contact');
Route::view('/shipping-policy', 'guest.shipping')->name('shipping');
Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');



Route::middleware(['auth','check.role:admin','valid.token'])
    ->prefix('admin')->name('admin.')
    ->group(function () {
        Route::view('/dashboard', 'admin.dashboard')->name('dashboard');
        Route::view('/cart', 'admin.cart')->name('cart');

        Route::get('/manageproducts', [ProductController::class, 'index'])->name('manageproducts');

        Route::get('/admin/products', [\App\Http\Controllers\ProductController::class, 'index'])->name('admin.products.index');
        Route::get   ('/products/create',        [ProductController::class, 'create'])->name('products.create');
        Route::post  ('/products',               [ProductController::class, 'store'])->name('products.store');
        Route::get   ('/products/{product}/edit',[ProductController::class, 'edit'])->name('products.edit');
        Route::put   ('/products/{product}',     [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}',     [ProductController::class, 'destroy'])->name('products.destroy');
        Route::post  ('/products/{product}/archive', [ProductController::class, 'archived'])->name('products.archive');
        Route::post  ('/products/{product}/restore', [ProductController::class, 'restore'])->name('products.restore');
        Route::delete('/products/{product}/force',   [ProductController::class, 'forceDelete'])->name('products.forceDelete');

        // Orders
        Route::get   ('/orders',                 [ShopOrderController::class, 'index'])->name('orders.index');
        Route::get   ('/orders/create',          [ShopOrderController::class, 'create'])->name('orders.create');
        Route::post  ('/orders',                 [ShopOrderController::class, 'adminStore'])->name('orders.store');
        Route::get   ('/orders/{order}',         [ShopOrderController::class, 'show'])->name('orders.show');
        Route::get   ('/orders/{order}/edit',    [ShopOrderController::class, 'edit'])->name('orders.edit');
        Route::put   ('/orders/{order}',         [ShopOrderController::class, 'update'])->name('orders.update');

        // Archive / Restore / Delete 
        Route::post  ('/orders/{order}/archive', [ShopOrderController::class, 'archived'])->name('orders.archived');
        Route::get   ('/orders/archived',        [ShopOrderController::class, 'archivedList'])->name('orders.archivedList');
        Route::post  ('/orders/{order}/restore', [ShopOrderController::class, 'restore'])->name('orders.restore');
        Route::delete('/orders/{order}',         [ShopOrderController::class, 'destroy'])->name('orders.destroy');

    });

    Route::middleware('auth')->get('/__who', fn() => [
  'id' => auth()->id(),
  'email' => auth()->user()?->email,
  'role' => auth()->user()?->role,
]);

Route::middleware(['check.role:customer', 'valid.token'])->group(function () {
    Route::get('/customer/home', function () {
        return view('customer.home');
    });
});

Route::post('/shop/order', [ShopOrderController::class, 'store'])->name('shop.order');;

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

    Route::get('/cart', function () {
        return view('admin.cart');
    })->name('cart');
});
