<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Log;

class SearchController extends Controller
{
    // Search page results
    public function searchProducts(Request $request)
    {
        if ($request->has('search_product') && $request->search_product != '') {
            $searchProducts = Product::where('name', 'like', "%{$request->search_product}%")->get();
            return view('search', compact('searchProducts'));
        } else {
            return redirect()->back()->with('error', 'No products found');
        }
    }

    // Autocomplete AJAX endpoint
    public function searchAutoComplete(Request $request)
    {
        try {
            $query = $request->get('term', '');
    
            $searchProducts = Product::where('name', 'LIKE', '%' . $query . '%')->get();

    
            $data = [];
            foreach ($searchProducts as $item) {
                $data[] = [
                    'value' => $item->name,
                    'id'    => $item->id,
                ];
            }
    
            if(count($data) > 0) {
                return response()->json($data);
            } else {
                return response()->json([['value' => 'No Result Found', 'id' => '']]);
            }
        } catch (\Exception $e) {
            Log::error('SearchAutoComplete error: ' . $e->getMessage());
            // Returning error message for debugging (remove error details in production)
            return response()->json(['error' => 'Server error: ' . $e->getMessage()], 500);
        }
    }
    
}
