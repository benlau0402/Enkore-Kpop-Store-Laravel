<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Session;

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
        $product = Product::find($request->product_id);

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
                'product_id' => $product->id,
                'product_name' => $product->name,
                'price' => $product->price,
                'quantity' => $request->quantity,
                'image' => $product->image
            ];
        }

        Session::put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Product added to cart');
    }

    // Update cart quantity
    public function updateCart(Request $request)
    {
        $cart = Session::get('cart', []);

        foreach ($request->cartIds as $index => $cartId) {
            if (isset($cart[$cartId])) {
                $cart[$cartId]['quantity'] = $request->quantity[$index];
            }
        }

        Session::put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Cart updated successfully');
    }

    // Remove item from cart
    public function removeFromCart($id)
    {
        $cart = Session::get('cart', []);
        unset($cart[$id]);
        Session::put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Item removed from cart');
    }

    // Place order (example, for now just clearing the cart)
    public function placeOrder()
    {
        Session::forget('cart');

        return redirect()->route('cart.index')->with('success', 'Order placed successfully');
    }
}

