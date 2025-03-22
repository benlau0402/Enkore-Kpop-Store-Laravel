<?php

use Illuminate\Support\Facades\Route;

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


Route::get('/', function () {
    return view('homepage');
})->name('homepage');

Route::get('/aboutus', function () {
    return view('aboutus');
})->name('aboutus');

Route::get('/products', function () {
    return view('products');
})->name('products');

Route::get('/contactus', function () {
    return view('contactus');
})->name('contactus');

Route::get('/profile', function () {
    return view('profile');
})->name('profile');

Route::get('/purchase', function () {
    return view('purchase');
})->name('purchase');

Route::get('/cart', function () {
    return view('cart');
})->name('cart');

Route::get('/product', function () {
    return view('product');
})->name('product');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::get('/payment', function () {
    return view('payment');
})->name('payment');

require __DIR__.'/auth.php';
