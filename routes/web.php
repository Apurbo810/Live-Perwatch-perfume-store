<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Frontend\ProductController as FrontProductController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Frontend\CartController;
use App\Models\Product;


/* ===========================
|  PUBLIC ROUTES
=========================== */

// Homepage
Route::get('/', function () {
    $products = Product::latest()->take(6)->get();
    return view('home', compact('products'));
});

// All products (frontend shop page)
Route::get('/products', [FrontProductController::class, 'index'])->name('products.index');

// Single product page
Route::get('/product/{slug}', [FrontProductController::class, 'show'])->name('product.show');


/* ===========================
|  USER DASHBOARD
=========================== */

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


/* ===========================
|  ADMIN ROUTES
=========================== */

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

    // Admin Dashboard
    Route::get('/dashboard', function () {
        $products = Product::latest()->get();
        return view('admin.dashboard', compact('products'));
    })->name('admin.dashboard');

    // Product CRUD (Admin Only)
    Route::resource('/products', AdminProductController::class);
});


Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/add/{id}', [CartController::class, 'add']);
Route::get('/cart/remove/{id}', [CartController::class, 'remove']);
Route::patch('/cart/update/{id}', [CartController::class, 'update']);
Route::delete('/cart/remove/{id}', [CartController::class, 'remove']);


// Auth scaffolding
require __DIR__.'/auth.php';
