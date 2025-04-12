<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class ShippingManagementController extends Controller
{
    // Display orders that are in "processing" shipment status.
    public function index(Request $request)
    {
        // For example, we assume you want to update orders that are still in processing.
        $orders = Order::where('shipment_status', 'processing')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('shipping-management', compact('orders'));
    }

    // Update an order's shipment status to "completed"
    public function completeShipment($id)
    {
        $order = Order::findOrFail($id);

        // Optionally, you can add validations here if needed (e.g. check payment_status)
        $order->shipment_status = 'Completed';
        $order->save();

        return redirect()->back()->with('success', 'Order shipment marked as completed.');
    }
}
