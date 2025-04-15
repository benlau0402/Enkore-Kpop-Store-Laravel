<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Validator;

class InventoryController extends Controller
{
    /**
     * Display the inventory table as an HTML snippet.
     *
     * This method is designed to be called via AJAX. It paginates products
     * using the rowsPerPage value passed from the request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $rowsPerPage = $request->query('rowsPerPage', 10);
    
        if ($rowsPerPage === 'all') {
            $products = Product::orderBy('id', 'desc')->get();
        } else {
            $products = Product::orderBy('id', 'desc')->paginate($rowsPerPage);
        }
    
        // If the request is AJAX, return only the table partial
        if ($request->ajax()) {
            return view('partials.inventory-table', compact('products'));
        }
    
        // Otherwise, return the full inventory-management view with $products
        return view('inventory-management', compact('products'));
    }
    
    
    
    

    /**
     * Search inventory items based on a keyword and filter.
     *
     * This method is used by the AJAX search functionality and returns a JSON
     * response with a list of matching inventory items.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function search(Request $request)
    {
        $keyword = $request->query('keyword');
        $filter = $request->query('filter');

        $query = Product::query();

        if ($keyword) {
            // When a specific filter is provided, search on that column.
            if ($filter && $filter !== 'unfilter') {
                // Only allow searching on valid columns (you may adjust these as needed)
                if (in_array($filter, ['name', 'category'])) {
                    $query->where($filter, 'like', "%{$keyword}%");
                } else {
                    // If an invalid filter is provided, search on default columns.
                    $query->where(function ($q) use ($keyword) {
                        $q->where('name', 'like', "%{$keyword}%")
                          ->orWhere('category', 'like', "%{$keyword}%");
                    });
                }
            } else {
                // No filter provided: perform a global search on common columns.
                $query->where(function ($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%")
                      ->orWhere('category', 'like', "%{$keyword}%");
                });
            }
        }

        // Retrieve matching items; no pagination for search (adjust as needed)
        $inventories = $query->get();

        return response()->json([
            'inventories' => $inventories
        ]);
    }

    /**
     * Update an existing inventory item.
     *
     * Expects the following fields: id, name, quantity, price, and category.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        // Validate incoming request data
        $validator = Validator::make($request->all(), [
            'id'       => 'required|exists:products,id',
            'name'     => 'required|string|max:255',
            'quantity' => 'required|integer',
            'price'    => 'required|numeric',
            'category' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                             ->withErrors($validator)
                             ->withInput();
        }

        // Update the product record
        $product = Product::find($request->id);
        $product->name     = $request->name;
        $product->quantity = $request->quantity;
        $product->price    = $request->price;
        $product->category = $request->category;
        $product->save();

        return redirect()->back()->with('success', 'Inventory updated successfully.');
    }

    /**
     * Delete an inventory item by its ID.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        $product = Product::find($id);

        if ($product) {
            $product->delete();
            return redirect()->back()->with('success', 'Inventory item deleted successfully.');
        }

        return redirect()->back()->with('error', 'Inventory item not found.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'category'  => 'nullable|string|max:255',
            'quantity'  => 'required|integer',
            'price'     => 'required|numeric',
            'img_album' => 'nullable|string|max:255',
            'img_desc'  => 'nullable|string|max:255',
            'img_group' => 'nullable|string|max:255',
        ]);

        Product::create($request->only('name','category','quantity','price','img_album','img_desc','img_group'));

        return redirect()->back()->with('success', 'Product added successfully.');
    }

}
