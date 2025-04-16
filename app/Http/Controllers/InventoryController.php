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
        // Validate the form inputs
        $validator = Validator::make($request->all(), [
            'id'        => 'required|exists:products,id',
            'name'      => 'required|string|max:191',
            'category'  => 'required|in:1,2,3',
            'quantity'  => 'required|integer',
            'price'     => 'required|numeric',
            'img_album' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'img_desc'  => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);
    
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('modal', 'editInventoryModal'); // Keep the modal open
        }
    
        $product = Product::find($request->id);
    
        // Check if the name already exists in the same group (category)
        $existingProduct = Product::where('name', $request->name)
            ->where('category', $request->category)
            ->where('id', '!=', $request->id)
            ->first();
    
        if ($existingProduct) {
            return redirect()->back()
                ->withErrors(['name' => 'A product with this name already exists in the selected group.'])
                ->withInput()
                ->with('modal', 'editInventoryModal'); // Keep the modal open
        }
    
        // Update only the fields that were modified
        $product->name = $request->name;
        $product->category = $request->category;
        $product->quantity = $request->quantity;
        $product->price = $request->price;
    
        // Determine the group based on the category
        switch ($request->category) {
            case '1':
                $group = 'ikon';
                break;
            case '2':
                $group = 'lesserafim';
                break;
            case '3':
                $group = 'newjeans';
                break;
            default:
                $group = null; // Handle unexpected categories if needed
        }
    
        $productName = str_replace(' ', '-', strtolower($request->name));
        $subfolderPath = public_path("picture/{$group}/{$productName}");
    
        // Handle Image Album upload
        if ($request->hasFile('img_album')) {
            $albumPath = "{$subfolderPath}/album.jpg";
            $request->file('img_album')->move($subfolderPath, 'album.jpg');
            $product->img_album = "picture/{$group}/{$productName}/album.jpg";
        }
    
        // Handle Image Description upload
        if ($request->hasFile('img_desc')) {
            $descPath = "{$subfolderPath}/product-desc.jpg";
            $request->file('img_desc')->move($subfolderPath, 'product-desc.jpg');
            $product->img_desc = "picture/{$group}/{$productName}/product-desc.jpg";
        }
    
        $product->save();
    
        return redirect()->back()->with('success', 'Product updated successfully.');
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
            // Determine the group based on the category
            switch ($product->category) {
                case '1':
                    $group = 'ikon';
                    break;
                case '2':
                    $group = 'lesserafim';
                    break;
                case '3':
                    $group = 'newjeans';
                    break;
                default:
                    $group = null; // Handle unexpected categories if needed
            }
    
            // Generate the subfolder path
            $productName = str_replace(' ', '-', strtolower($product->name));
            $subfolderPath = public_path("picture/{$group}/{$productName}");
    
            // Delete the subfolder and its contents
            if (file_exists($subfolderPath)) {
                $this->deleteFolder($subfolderPath);
            }
    
            // Delete the product from the database
            $product->delete();
    
            return redirect()->back()->with('success', 'Inventory item deleted successfully.');
        }
    
        return redirect()->back()->with('error', 'Inventory item not found.');
    }
    
    // Helper function to delete a folder and its contents
    private function deleteFolder($folderPath)
    {
        foreach (scandir($folderPath) as $file) {
            if ($file === '.' || $file === '..') {
                continue;
            }
    
            $filePath = $folderPath . DIRECTORY_SEPARATOR . $file;
            if (is_dir($filePath)) {
                $this->deleteFolder($filePath);
            } else {
                unlink($filePath);
            }
        }
    
        rmdir($folderPath);
    }

    public function store(Request $request)
    {
        // Validate the form inputs
        $validator = Validator::make($request->all(), [
            'name'      => 'required|string|max:191',
            'category'  => 'required|in:1,2,3',
            'quantity'  => 'required|integer',
            'price'     => 'required|numeric',
            'img_album' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'img_desc'  => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('modal', 'addInventoryModal'); // Keep the modal open
        }

        switch ($request->category) {
            case '1':
                $group = 'ikon';
                break;
            case '2':
                $group = 'lesserafim';
                break;
            case '3':
                $group = 'newjeans';
                break;
            default:
                $group = null; // Handle unexpected categories if needed
        }

        $productName = str_replace(' ', '-', strtolower($request->name));
        $subfolderPath = public_path("picture/{$group}/{$productName}");

        // Check if the subfolder already exists
        if (file_exists($subfolderPath)) {
            return redirect()->back()
                ->withErrors(['name' => 'A product with this name already exists in the selected group.'])
                ->withInput()
                ->with('modal', 'addInventoryModal'); // Keep the modal open
        }

        // Create the subfolder
        mkdir($subfolderPath, 0755, true);

        // Save the uploaded images
        $albumPath = "{$subfolderPath}/album.jpg";
        $descPath = "{$subfolderPath}/product-desc.jpg";
        $request->file('img_album')->move($subfolderPath, 'album.jpg');
        $request->file('img_desc')->move($subfolderPath, 'product-desc.jpg');

        // Save the product in the database
        Product::create([
            'name'      => $request->name,
            'category'  => $request->category,
            'quantity'  => $request->quantity,
            'price'     => $request->price,
            'img_album' => "picture/{$group}/{$productName}/album.jpg",
            'img_desc'  => "picture/{$group}/{$productName}/product-desc.jpg",
            'img_group' => "picture/{$group}/group-photo.jpg", // Group photo path
        ]);

        return redirect()->back()->with('success', 'Product added successfully.');
    }
}
