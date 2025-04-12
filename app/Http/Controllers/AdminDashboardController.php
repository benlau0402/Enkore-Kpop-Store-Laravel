<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        // For visitors, products, and users, you might have other queries...
        $visitors = Cache::get('visitors_count', 0);
        $products = \App\Models\Product::count();
        $orders = Order::where('payment_status', 'Paid')
                       ->where('shipment_status', 'Processing')
                       ->count();
        $users = \App\Models\User::count();

        return view('dashboard', compact('visitors', 'products', 'orders', 'users'));
    }
}
