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
    
}

