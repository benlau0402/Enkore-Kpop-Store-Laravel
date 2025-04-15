<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\OrderController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
    Route::middleware('role:superadmin,admin,staff')->group(function () {
        Route::get('/dashboard', function () {
            return view('dashboard');
        })->name('dashboard');
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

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
    Route::middleware('role:superadmin,admin')->group(function () {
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
            'email'   => 'required|email|max:255',
            'phone'   => 'required|numeric|digits_between:10,15|regex:/^(\+?\d{1,3}[- ]?)?\d{10}$/',
            'address' => 'required|string|max:255',
            'current_password'      => 'nullable', 
            'new_password'          => 'nullable|regex:/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$/',
            'new_password_confirmation' => 'nullable|same:new_password',
        ]);

        // Update user fields
        $updateData = [
            'name'    => $validatedData['name'],
            'email'   => $validatedData['email'],
            'phone'   => $validatedData['phone'],
            'address' => $validatedData['address'],
        ];

        // Check if user typed current_password but left new_password blank
        if (!empty($request->current_password) && empty($request->new_password)) {
            return back()->withErrors([
                'new_password' => 'You entered your current password but did not provide a new password. 
                                   Please fill both or leave them blank.'
            ]);
        }

        // Only update password if new_password is provided
        if (!empty($validatedData['new_password'])) {
            // Ensure the user has provided their current password
            if (empty($validatedData['current_password'])) {
                return back()->withErrors(['current_password' => 'Current password is required!']);
            }

            // Check if the current password matches the stored password
            if (!Hash::check($validatedData['current_password'], $user->password)) {
                return back()->withErrors(['current_password' => 'The current password is incorrect!']);
            }

            // Hash and update the new password
            $updateData['password'] = Hash::make($validatedData['new_password']);
        }

        $user->update($updateData);

        // Redirect back with a success message
        return redirect()->route('profile')->with('success', 'Profile updated successfully!');
    })->name('profile.update');

});

Route::get('/purchase', [OrderController::class, 'purchaseHistory'])->name('purchase');

Route::get('/products', [ProductController::class, 'index'])->name('products');

Route::get('search', [SearchController::class, 'searchProducts'])->name('search');
Route::get('/autocomplete', [SearchController::class, 'searchAutoComplete'])->name('searchprodectajax');

// Cart
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'updateCart'])->name('cart.update');
Route::post('/cart/order', [CartController::class, 'order'])->name('cart.order');

Route::get('/product', function () {
    return view('product');
})->name('product');

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth'])->name('dashboard');

Route::get('/payment/{orderId}', function ($orderId) {
    $order = Order::find($orderId);

    // Check if order exists and belongs to the logged-in user
    if (!$order || $order->user_id !== Auth::id()) {
        return redirect()->route('cart')->with('error', 'Order not found or unauthorized.');
    }
    return view('payment', compact('order'));
})->name('payment');

Route::post('/payment/{orderId}', [OrderController::class, 'updatePaymentStatus'])->name('payment.update');

Route::post('/cancelOrder/{orderId}', [OrderController::class, 'cancelOrder'])->name('order.cancel');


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
