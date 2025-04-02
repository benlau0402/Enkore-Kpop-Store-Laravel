<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category');
        $products = $category 
            ? Product::where('category', $category)->get()
            : Product::all();

        return view('products', compact('products'));
    }

    public function bestSelling()
    {
        $products = Product::inRandomOrder()->take(8)->get();
        return view('homepage', compact('products'));
    }

    public function show($id)
    {
        // Retrieve product by ID (throws 404 if not found)
        $product = Product::findOrFail($id);

        // Return a 'product' view, passing the product data
        return view('product', compact('product'));
    }
}
