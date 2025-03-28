<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SearchController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
});

Route::get('/aboutus', function () {
    return view('aboutus');
})->name('aboutus');

// Route::get('/products', function () {
//     return view('products');
// })->name('products');

Route::get('/contactus', function () {
    return view('contactus');
})->name('contactus');

Route::middleware(['auth'])->group(function () {

    // GET: Show the profile form
    Route::get('/profile', function () {
        // Retrieve the currently authenticated user
        $user = Auth::user();
        
        // Pass the user to the Blade view
        return view('profile', compact('user'));
    })->name('profile');

    // POST: Handle the profile update
    Route::post('/profile', function (Request $request) {
        // Retrieve the currently authenticated user
        $user = Auth::user();

        // Validate incoming data
        $validatedData = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'phone'   => 'required|numeric',
            'address' => 'required|string',
        ]);

        // Update user fields
        $user->update($validatedData);

        // Redirect back with a success message
        return redirect()->route('profile')->with('success', 'Profile updated successfully!');
    })->name('profile.update');

});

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
