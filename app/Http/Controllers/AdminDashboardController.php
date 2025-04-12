<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use App\Models\OrderProduct;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        // Retrieve visitor count (if using the visitor counter)
        $visitors = Cache::get('visitors_count', 0);

        // Count total products (rename variable to productsCount)
        $productsCount = Product::count();

        // Count orders with payment_status 'Paid' and shipment_status 'Processing'
        $orders = Order::where('payment_status', 'Paid')
                       ->where('shipment_status', 'Processing')
                       ->count();

        // Count total users
        $users = User::count();

        // Get all order products that belong to orders with a payment_status of "Paid"
        // using Eloquent relationships
        $paidOrderProducts = OrderProduct::with('product')
        ->whereHas('order', function ($q) {
            $q->where('payment_status', 'Paid')
              ->where('shipment_status', 'Completed');
        })->get();
    

        return view('dashboard', compact('visitors', 'productsCount', 'orders', 'users', 'paidOrderProducts'));

    }
}
