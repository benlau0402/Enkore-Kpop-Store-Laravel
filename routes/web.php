<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ReviewController;
use App\Models\Order;
use App\Http\Controllers\UserController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\ShippingManagementController;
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
Route::get('/user-management/customer', [UserController::class, 'loadCustomers']);
Route::get('/user-management/admin', [UserController::class, 'loadAdmins']);
Route::get('/user-management/staff', [UserController::class, 'loadStaffs']);


Route::get('/', [ProductController::class, 'bestSelling'])->name('homepage');

Route::middleware(['auth'])->group(function () {
    Route::middleware('can:isAdminOrStaff')->group(function () {
        Route::get('/shipping-management', function () {
            return view('shipping-management');
        })->name('shipping-management');
        Route::get('/shipping-management', [ShippingManagementController::class, 'index'])->name('shipping-management');
        Route::post('/shipping-management/{id}/complete', [ShippingManagementController::class, 'completeShipment'])->name('shipping.complete');

        Route::get('/inventory-management', function () {
            return view('inventory-management');
        })->name('inventory-management');
        Route::get('/inventory-management', [InventoryController::class, 'index'])->name('inventory-management');
        Route::get('/inventory/search', [InventoryController::class, 'search'])->name('inventory.search');
        Route::post('/inventory/update', [InventoryController::class, 'update'])->name('inventory.update');
        Route::delete('/inventory/{id}', [InventoryController::class, 'destroy'])->name('inventory.destroy');
        Route::post('/inventory/store', [InventoryController::class, 'store'])->name('inventory.store');
    });

    // Routes for superadmin and admin roles
    Route::middleware('can:isSuperAdminOrAdmin')->group(function () {
        Route::get('/dashboard', function () {
            return view('dashboard');
        })->name('dashboard');
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/user-management', [UserController::class, 'index'])->name('user-management');
        Route::get('/user-management/search', [UserController::class, 'search'])->name('user.search');
        Route::put('/users/update', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
    });
});

// Route::middleware(['auth', 'role:superadmin,admin,staff'])->group(function () {
//     Route::get('/dashboard', function () {
//         return view('dashboard');
//     })->name('dashboard');

//     Route::get('/shipping-management', function () {
//         return view('shipping-management');
//     })->name('shipping-management');

//     Route::get('/inventory-management', function () {
//         return view('inventory-management');
//     })->name('inventory-management');
// });

// Route::middleware(['auth', 'role:superadmin,admin'])->group(function () {
//     Route::get('/user-management', [UserController::class, 'index'])->name('user-management');
//     Route::get('/user-management/search', [UserController::class, 'search'])->name('user.search');
// });


// Route::put('/users/update', [UserController::class, 'update'])->name('users.update');
// Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

Route::get('/aboutus', function () {
    return view('aboutus');
})->name('aboutus');

// Route for product details
Route::get('/products/{id}', [ProductController::class, 'show'])->name('product.show');

Route::get('/contactus', function () {
    return view('contactus');
})->name('contactus');

Route::get('/products', [ProductController::class, 'index'])->name('products');

Route::get('search', [SearchController::class, 'searchProducts'])->name('search');
Route::get('/autocomplete', [SearchController::class, 'searchAutoComplete'])->name('searchprodectajax');

Route::middleware(['auth', 'role:customer'])->group(function () {
    // Show the profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');

    // Handle the profile update
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');
    Route::post('/cart/update', [CartController::class, 'updateCart'])->name('cart.update');

    // Order
    Route::post('/cart/order', [OrderController::class, 'order'])->name('order');
    Route::post('/cancelOrder/{orderId}', [OrderController::class, 'cancelOrder'])->name('order.cancel');

    // Payment
    Route::get('/payment/{orderId}', [PaymentController::class, 'showPayment'])->name('payment');
    Route::post('/payment/{orderId}', [PaymentController::class, 'updatePaymentStatus'])->name('payment.update');

    // Purchase
    Route::get('/purchase', [PurchaseController::class, 'purchaseHistory'])->name('purchase');
});


Route::get('/product', function () {
    return view('product');
})->name('product');

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth'])->name('dashboard');

// Review
Route::post('/products/{product}/review', [ReviewController::class, 'store'])-> middleware('auth') -> name('review.store');
Route::put('/review/{id}', [ReviewController::class, 'update'])->name('review.update')->middleware('auth');


// Route::middleware(['auth'])->group(function () {
//     Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
//     Route::get('/inventory/search', [InventoryController::class, 'search'])->name('inventory.search');
//     Route::post('/inventory/update', [InventoryController::class, 'update'])->name('inventory.update');
//     Route::delete('/inventory/{id}', [InventoryController::class, 'destroy'])->name('inventory.destroy');
//     Route::post('/inventory/store', [InventoryController::class, 'store'])->name('inventory.store');
// });


// Route::middleware(['auth'])->group(function () {
//     Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
// });

// Route::middleware(['auth', 'role:admin'])->group(function () {
//     // Display the shipping management page:
//     Route::get('/shipping-management', [ShippingManagementController::class, 'index'])->name('shipping-management');

//     // Handle the action of marking an order as completed:
//     Route::post('/shipping-management/{id}/complete', [ShippingManagementController::class, 'completeShipment'])->name('shipping.complete');
// });

require __DIR__.'/auth.php';
