<?php

namespace App\Http\Controllers;
use App\Models\Order;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function showPayment($orderId){
        $order = Order::find($orderId);
    
        return view('payment', compact('order'));
    }
    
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

        $order->payment_status = 'Paid';
        // Update the payment status of the order
        $order->save();  // Save the changes

        // Redirect with a success message
        return redirect()->route('purchase')->with('success', 'Payment status updated successfully.');
    }
}
