<?php

use Illuminate\Support\Facades\Route;

// Public Controllers
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CartController;

// Auth & Profile
use App\Http\Controllers\ProfileController;

// Admin Controllers
use App\Http\Controllers\Admin\ProductController as AdminProductController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// HOME
Route::get('/', [HomeController::class, 'index'])->name('home');

// MENU
Route::get('/menu', [MenuController::class, 'index'])->name('menu');

// ORDER
Route::get('/order', [OrderController::class, 'index'])->name('order');
Route::post('/order/submit', [OrderController::class, 'submit'])->name('order.submit');

// CART
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{key}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{key}', [CartController::class, 'remove'])->name('cart.remove');

// CHECKOUT (khusus user login)
Route::post('/checkout', [CartController::class, 'checkout'])
        ->name('checkout')
        ->middleware('auth');

Route::get('/order/success/{id}', [CartController::class, 'success'])
        ->name('order.success')
        ->middleware('auth');


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->middleware(['auth']) // bisa ditambah role:admin jika ada
    ->group(function () {
        Route::resource('products', AdminProductController::class, [
            'as' => 'admin'  // menghasilkan nama route admin.products.index, admin.products.create, dst.
        ]);
    });


/*
|--------------------------------------------------------------------------
| Dashboard & Auth Routes
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile Settings
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
