<?php

namespace App\Http\Controllers;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use App\Models\OrderProduct;
use App\Models\Product;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function updatePaymentStatus(Request $request, $orderId)
    {
        // Retrieve the order
        $order = Order::findOrFail($orderId);

        // Validate that the payment details are provided
        $validated = $request->validate([
            'cardNumber' => 'required|string',
            'cardName' => 'required|string',
            'expirationDate' => 'required|string',
            'cvv' => 'required|string',
        ]);

        $order->paymentStatus = 'Paid';
        // Update the payment status of the order
        $order->save();  // Save the changes

        // Redirect with a success message
        return redirect()->route('purchase')->with('success', 'Payment status updated successfully.');
    }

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
                'paymentStatus' => $order->paymentStatus,
                'shipmentStatus' => $order->shipmentStatus,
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
    
    public function cancelOrder($orderId)
    {
        // Retrieve the order for the authenticated user with status "Pending"
        $order = Order::where('user_id', Auth::id())
                      ->where('id', $orderId)
                      ->where('paymentStatus', 'Pending')
                      ->with('orderProducts')
                      ->first();
    
        if (!$order) {
            return redirect()->back()->with('error', 'Order not found or cannot be cancelled.');
        }
    
        // Update the order status to Cancelled and shipment status to N/A
        $order->update([
            'paymentStatus'  => 'Cancelled',
            'shipmentStatus' => 'N/A'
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
