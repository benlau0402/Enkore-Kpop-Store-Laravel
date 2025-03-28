<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\UserController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::get('/', [ProductController::class, 'bestSelling'])->name('homepage');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard'); // Create a 'dashboard.blade.php' view
    })->name('dashboard')->middleware('role:admin'); // Only admins can access

    Route::get('/shipping-management', function () {
        return view('shipping-management'); // Create a 'shipping-management.blade.php' view
    })->name('shipping-management')->middleware('role:admin'); // Only admins can access

    Route::get('/inventory-management', function () {
        return view('inventory-management'); // Create a 'inventory-management.blade.php' view
    })->name('inventory-management')->middleware('role:admin'); // Only admins can access

    // Updated user-management route to use UserController
    Route::get('/user-management', [UserController::class, 'index'])->name('user-management')->middleware('role:admin'); // Only admins can access
});

Route::get('/user-management/search', [UserController::class, 'search'])->name('user.search');
Route::put('/users/update', [UserController::class, 'update'])->name('users.update');
Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

Route::get('/aboutus', function () {
    return view('aboutus');
})->name('aboutus');

// Route::get('/products', function () {
//     return view('products');
// })->name('products');

Route::get('/contactus', function () {
    return view('contactus');
})->name('contactus');

Route::get('/profile', function () {
    return view('profile');
})->name('profile');

Route::get('/purchase', function () {
    return view('purchase');
})->name('purchase');

Route::get('/products', [ProductController::class, 'index'])->name('products');

Route::get('search', [SearchController::class, 'searchProducts'])->name('search');
Route::get('/autocomplete', [SearchController::class, 'searchAutoComplete'])->name('searchprodectajax');


// Cart
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'updateCart'])->name('cart.update');
Route::get('/cart/remove/{id}', [CartController::class, 'removeFromCart'])->name('cart.remove');
Route::post('/cart/order', [CartController::class, 'placeOrder'])->name('cart.order');

Route::get('/product', function () {
    return view('product');
})->name('product');

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth'])->name('dashboard');

Route::get('/payment', function () {
    return view('payment');
})->name('payment');

require __DIR__.'/auth.php';
