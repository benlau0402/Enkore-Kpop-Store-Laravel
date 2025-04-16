<?php

namespace App\Http\Controllers;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    public function purchaseHistory()
    {
        // Get only paid orders of the authenticated user
        $orders = Order::where('user_id', Auth::id())
            ->with('orderProducts.product')
            ->get();

        // Convert orders into the required format
        $history = $orders->map(function ($order) {
            return [
                'id' => $order->id,
                'total' => $order->total_price,
                'payment_status' => $order->payment_status,
                'shipment_status' => $order->shipment_status,
                'items' => $order->orderProducts->map(function ($orderProduct) {
                    return [
                        'productId' => $orderProduct->product->id ?? null,
                        'productName' => $orderProduct->product->name ?? 'Unknown Product',
                        'quantity' => $orderProduct->quantity,
                        'price' => $orderProduct->price,
                        'image' => $orderProduct->product->img_album ?? 'default.jpg',
                    ];
                }),
            ];
        });

        return view('purchase', compact('history'));
    }
}
