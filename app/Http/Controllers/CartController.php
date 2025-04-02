<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use App\Models\Order;
use App\Models\OrderProduct;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // Show cart page
    public function index()
    {
        // Get cart data from session
        $cart = Session::get('cart', []);

        // Calculate total price
        $total = array_reduce($cart, function ($sum, $item) {
            return $sum + ($item['price'] * $item['quantity']);
        }, 0);

        return view('cart', compact('cart', 'total'));
    }

    // Add product to cart
    public function addToCart(Request $request)
    {
        $product = Product::find($request->productId);

        if (!$product) {
            return redirect()->back()->with('error', 'Product not found');
        }

        $cart = Session::get('cart', []);

        // If product already exists in cart, update quantity
        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $request->quantity;
        } else {
            // Add new product to cart
            $cart[$product->id] = [
                'productId' => $product->id,
                'productName' => $product->name,
                'price' => $product->price,
                'quantity' => $request->quantity,
                'image' => $product->img_album
            ];
        }

        Session::put('cart', $cart);

        return redirect()->route('cart')->with('success', 'Product added to cart');
    }

    // Update cart quantity
    public function updateCart(Request $request)
    {
        $cart = Session::get('cart', []);

        foreach ($request->cartIds as $index => $cartId) {
            if (isset($cart[$cartId])) {
                if ($request->quantity[$index] <= 0) {
                    // Remove item from cart if quantity is 0 or less
                    unset($cart[$cartId]);
                } else {
                    // Update quantity
                    $cart[$cartId]['quantity'] = $request->quantity[$index];
                }
            }
        }

        Session::put('cart', $cart);

        return redirect()->route('cart')->with('success', 'Cart updated successfully');
    }

    // Remove item from cart
    public function removeFromCart($id)
    {
        $cart = Session::get('cart', []);
        unset($cart[$id]);
        
        Session::put('cart', $cart);

        return redirect()->route('cart')->with('success', 'Item removed from cart');
    }

    // Place order
    public function order()
    {
        // Get the cart from the session
        $cart = Session::get('cart', []);
            // Loop through each item in the cart and update the product quantity in the database
        foreach ($cart as $item) {
            // Find the product by its ID
            $product = Product::find($item['productId']);

            if ($product) {
                // Subtract the quantity of the product based on the cart quantity
                $product->quantity -= $item['quantity'];

                // Save the updated quantity back to the database
                $product->save();
            }
        }

        // Calculate total price
        $totalPrice = array_sum(array_map(function ($item) {
            return $item['price'] * $item['quantity'];
        }, $cart));

        // Create new order
        $order = Order::create([
            'user_id' => Auth::id(), // Ensure user is logged in
            'total_price' => $totalPrice,
            'paymentStatus' => 'Pending',
            'shipmentStatus' => 'Processing',
        ]);

        // Save order items & deduct stock
        foreach ($cart as $item) {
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

        Session::forget('cart');

        return redirect()->route('payment', ['orderId'=> $order->id])->with('success', 'Order placed successfully');
    }
}

