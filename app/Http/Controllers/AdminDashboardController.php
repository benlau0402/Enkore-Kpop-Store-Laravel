<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        // Get the visitor count from the cache (default to 0 if not set)
        $visitors = Cache::get('visitors_count', 0);

        // Get counts for other models
        $products = Product::count();
        $orders = Order::count();
        $users = User::count();

        // Pass these variables to the view (assuming your view is named 'dashboard')
        return view('dashboard', compact('visitors', 'products', 'orders', 'users'));
    }
}
