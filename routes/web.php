<?php
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('products.index'))->name('home');

// Public product listing
Route::get('/products',           [ProductController::class,'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class,'show'])->name('products.show');

// Guest only
Route::middleware('guest')->group(function() {
    Route::get('/login',    [AuthController::class,'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class,'login']);
    Route::get('/register', [AuthController::class,'showRegister'])->name('register');
    Route::post('/register',[AuthController::class,'register']);
});

// Authenticated users
Route::middleware('auth')->group(function() {
    Route::post('/logout', [AuthController::class,'logout'])->name('logout');

    Route::get('/profile',         [ProfileController::class,'show'])->name('profile.show');
    Route::put('/profile',         [ProfileController::class,'update'])->name('profile.update');
    Route::put('/profile/password',[ProfileController::class,'changePassword'])->name('profile.password');

    Route::get('/cart',                [CartController::class,'index'])->name('cart.index');
    Route::post('/cart/{product}',     [CartController::class,'add'])->name('cart.add');
    Route::delete('/cart/{productId}', [CartController::class,'remove'])->name('cart.remove');
    Route::post('/cart/checkout',      [CartController::class,'checkout'])->name('cart.checkout');

    Route::get('/orders',       [OrderController::class,'index'])->name('orders.index');
    Route::get('/orders/{id}',  [OrderController::class,'show'])->name('orders.show');
});

// Admin only
Route::middleware(['auth','admin'])->prefix('admin')->name('admin.')->group(function() {
    Route::get('/',                          [AdminController::class,'dashboard'])->name('dashboard');
    Route::get('/audit-logs',                [AdminController::class,'auditLogs'])->name('audit-logs');
    Route::get('/users',                     [AdminController::class,'users'])->name('users');
    Route::post('/users/{user}/toggle',      [AdminController::class,'toggleUser'])->name('users.toggle');
    Route::get('/orders',                    [AdminController::class,'orders'])->name('orders');
    Route::put('/orders/{order}/status',     [AdminController::class,'updateOrderStatus'])->name('orders.status');

    Route::get('/products',                  [ProductController::class,'adminIndex'])->name('products.index');
    Route::get('/products/create',           [ProductController::class,'create'])->name('products.create');
    Route::post('/products',                 [ProductController::class,'store'])->name('products.store');
    Route::get('/products/{product}/edit',   [ProductController::class,'edit'])->name('products.edit');
    Route::put('/products/{product}',        [ProductController::class,'update'])->name('products.update');
    Route::delete('/products/{product}',     [ProductController::class,'destroy'])->name('products.destroy');
});
