<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    /**
     * Display the user management page with paginated user data.
     *
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $rowsPerPage = $request->input('rowsPerPage', 10); // Default to 10 rows per page
        $users = User::paginate($rowsPerPage);
        return view('user-management', compact('users'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id); // Fetch the user by ID
        return view('user-edit', compact('user')); // Return the edit view with the user data
    }

    public function search(Request $request)
    {
        $query = User::query();
    
        if ($request->filter && $request->filter !== 'unfilter') {
            $query->where($request->filter, 'LIKE', '%' . $request->keyword . '%');
        } else {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'LIKE', '%' . $request->keyword . '%')
                  ->orWhere('email', 'LIKE', '%' . $request->keyword . '%')
                  ->orWhere('phone', 'LIKE', '%' . $request->keyword . '%')
                  ->orWhere('address', 'LIKE', '%' . $request->keyword . '%')
                  ->orWhere('role', 'LIKE', '%' . $request->keyword . '%');
            });
        }
    
        $users = $query->get();
    
        // Return JSON response for AJAX
        return response()->json(['users' => $users]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:15',
            'address' => 'required|string|max:255',
        ]);
    
        $user = User::findOrFail($request->id);
        $user->update($request->only('name', 'email', 'phone', 'address'));
    
        return redirect()->back()->with('success', 'User updated successfully.');
    }
    
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
    
        return redirect()->back()->with('success', 'User deleted successfully.');
    }
}