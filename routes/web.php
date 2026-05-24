<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MarketplaceController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Public & Guest Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [MarketplaceController::class, 'index'])->name('home');
Route::get('/product/{slug}', [MarketplaceController::class, 'showProduct'])->name('product.detail');

// Session-based Shopping Cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'handleLogin'])->name('login.handle');
    
    // Split registrations
    Route::get('/register/customer', [AuthController::class, 'registerCustomer'])->name('register.customer');
    Route::post('/register/customer', [AuthController::class, 'handleRegisterCustomer'])->name('register.customer.handle');
    
    Route::get('/register/seller', [AuthController::class, 'registerSeller'])->name('register.seller');
    Route::post('/register/seller', [AuthController::class, 'handleRegisterSeller'])->name('register.seller.handle');
});

Route::any('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Customer Protected Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [OrderController::class, 'storeOrder'])->name('checkout.store');
    
    Route::get('/customer/dashboard', [OrderController::class, 'dashboard'])->name('customer.dashboard');
    Route::get('/customer/orders/{id}', [OrderController::class, 'orderDetails'])->name('customer.order.detail');
    Route::post('/customer/product/{id}/review', [OrderController::class, 'storeReview'])->name('customer.review.store');
});

/*
|--------------------------------------------------------------------------
| Seller Protected Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:seller'])->group(function () {
    // Landing page for unapproved sellers (Not protected by approved.seller middleware!)
    Route::get('/seller/pending', [SellerController::class, 'pendingLanding'])->name('seller.pending');

    // Dashboard & Product CRUD (Fully protected by approved.seller middleware!)
    Route::middleware('approved.seller')->prefix('seller')->name('seller.')->group(function () {
        Route::get('/dashboard', [SellerController::class, 'dashboard'])->name('dashboard');
        
        // Products CRUD
        Route::get('/products', [SellerController::class, 'productsIndex'])->name('products.index');
        Route::get('/products/create', [SellerController::class, 'productsCreate'])->name('products.create');
        Route::post('/products', [SellerController::class, 'productsStore'])->name('products.store');
        Route::get('/products/edit/{id}', [SellerController::class, 'productsEdit'])->name('products.edit');
        Route::post('/products/update/{id}', [SellerController::class, 'productsUpdate'])->name('products.update');
        Route::post('/products/delete/{id}', [SellerController::class, 'productsDelete'])->name('products.delete');
        
        // Fulfill individual items
        Route::post('/order-items/{id}/status', [SellerController::class, 'updateOrderItemStatus'])->name('order-items.status');
    });
});

/*
|--------------------------------------------------------------------------
| Admin Protected Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Seller Approval Management
    Route::post('/sellers/{id}/approve', [AdminController::class, 'approveSeller'])->name('sellers.approve');
    Route::post('/sellers/{id}/reject', [AdminController::class, 'rejectSeller'])->name('sellers.reject');
    
    // Categories Management CRUD
    Route::get('/categories', [AdminController::class, 'categoriesIndex'])->name('categories.index');
    Route::post('/categories', [AdminController::class, 'categoriesStore'])->name('categories.store');
    Route::post('/categories/update/{id}', [AdminController::class, 'categoriesUpdate'])->name('categories.update');
    Route::post('/categories/delete/{id}', [AdminController::class, 'categoriesDelete'])->name('categories.delete');
});
