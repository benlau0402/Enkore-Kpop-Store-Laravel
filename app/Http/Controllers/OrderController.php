<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use App\Models\OrderProduct;
use App\Models\Product;
use Illuminate\Support\Facades\Session;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Place order
    public function order()
    {
        // Get the cart from the session
        $cart = Session::get('cart', []);

        // Calculate total price
        $totalPrice = array_sum(array_map(function ($item) {
            return $item['price'] * $item['quantity'];
        }, $cart));

        // Create new order
        $order = Order::create([
            'user_id' => Auth::id(), // Ensure user is logged in
            'total_price' => $totalPrice,
            'payment_status' => 'Pending',
            'shipment_status' => 'Processing',
        ]);

        // Save order items & deduct stock
        foreach ($cart as $item) {
            // Save order product entry
            OrderProduct::create([
                'order_id' => $order->id,
                'product_id' => $item['productId'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);

            // Deduct stock from product
            $product = Product::find($item['productId']);
            if ($product) {
                $product->quantity -= $item['quantity'];
                $product->save();
            }
        }

        // Clear the cart session
        Session::forget('cart');

        return redirect()->route('payment', ['orderId' => $order->id])->with('success', 'Order placed successfully');
    }

    public function cancelOrder($orderId)
    {
        // Retrieve the order for the authenticated user with status "Pending"
        $order = Order::where('user_id', Auth::id())
            ->where('id', $orderId)
            ->where('payment_status', 'Pending')
            ->with('orderProducts')
            ->first();

        if (!$order) {
            return redirect()->back()->with('error', 'Order not found or cannot be cancelled.');
        }

        // Update the order status to Cancelled and shipment status to N/A
        $order->update([
            'payment_status'  => 'Cancelled',
            'shipment_status' => 'N/A'
        ]);

        // Loop through each orderProduct associated with the order and restock the products
        foreach ($order->orderProducts as $orderProduct) {
            $product = Product::find($orderProduct->product_id);
            if ($product) {
                $product->quantity += $orderProduct->quantity;
                $product->save();
            }
        }

        return redirect()->back()->with('success', 'Order cancelled and stock updated successfully.');
    }
}
