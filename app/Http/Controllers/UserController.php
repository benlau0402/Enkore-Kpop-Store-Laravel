<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    /**
     * Display the user management page with paginated user data.
     *
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // Get rowsPerPage values for each tab
        $customerRowsPerPage = $request->input('customerRowsPerPage', 10); // Default to 10
        $adminRowsPerPage = $request->input('adminRowsPerPage', 10); // Default to 10

        // Fetch all customers if rowsPerPage is 'all', otherwise paginate
        $customers = $customerRowsPerPage === 'all'
            ? User::where('role', 'customer')->get()
            : User::where('role', 'customer')->paginate($customerRowsPerPage, ['*'], 'customerPage');

        // Fetch all admins if rowsPerPage is 'all', otherwise paginate
        $admins = $adminRowsPerPage === 'all'
            ? User::where('role', 'admin')->get()
            : User::where('role', 'admin')->paginate($adminRowsPerPage, ['*'], 'adminPage');

        // Pass the data to the view
        return view('user-management', compact('customers', 'admins'));
    }

    public function loadCustomers(Request $request)
    {
        $rowsPerPage = $request->input('rowsPerPage', 10);

        // Fetch all customers if rowsPerPage is 'all', otherwise paginate
        $customers = $rowsPerPage === 'all'
            ? User::where('role', 'customer')->get()
            : User::where('role', 'customer')->paginate($rowsPerPage);

        if ($request->ajax()) {
            return view('partials.customer-table', compact('customers'))->render();
        }

        return redirect()->route('user-management');
    }

        public function loadStaffs(Request $request)
    {
        $rowsPerPage = $request->input('rowsPerPage', 10);
    
        // Fetch all staff if rowsPerPage is 'all', otherwise paginate
        $staffs = $rowsPerPage === 'all'
            ? User::where('role', 'staff')->get()
            : User::where('role', 'staff')->paginate($rowsPerPage);
    
        if ($request->ajax()) {
            return view('partials.staff-table', compact('staffs'))->render();
        }
    
        return redirect()->route('user-management');
    }

    public function loadAdmins(Request $request)
    {
        $rowsPerPage = $request->input('rowsPerPage', 10);

        // Fetch all admins if rowsPerPage is 'all', otherwise paginate
        $admins = $rowsPerPage === 'all'
            ? User::where('role', 'admin')->get()
            : User::where('role', 'admin')->paginate($rowsPerPage);

        if ($request->ajax()) {
            return view('partials.admin-table', compact('admins'))->render();
        }

        return redirect()->route('user-management');
    }


    public function edit($id)
    {
        $user = User::findOrFail($id); // Fetch the user by ID
        return view('user-edit', compact('user')); // Return the edit view with the user data
    }

    public function search(Request $request)
    {
        $query = User::query()->where('name', '!=', 'SuperAdmin');

        if (!$request->ajax()) {
            return redirect()->route('user-management')->with('error', 'Invalid access.');
        }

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
        $validatedData = $request->validate([
            'id' => 'required|exists:users,id',
            'name' => 'required|string|max:191',
            'email' => 'required|email|max:191',
            'phone' => 'required|string|max:11',
            'address' => 'nullable|string|max:191', // Make address optional
            'role' => 'nullable|in:customer,admin,staff', // Validate role if provided
        ]);
    
        $user = User::findOrFail($validatedData['id']);
        $user->name = $validatedData['name'];
        $user->email = $validatedData['email'];
        $user->phone = $validatedData['phone'];
    
        // Update role only if it's provided
        if (isset($validatedData['role'])) {
            $user->role = $validatedData['role'];
        }
    
        $user->save();
    
        return redirect()->back()->with('success', 'User updated successfully.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Perform the deletion
        $user->delete();

        // Redirect back with a success message
        return redirect()->back()->with('success', 'User deleted successfully.');
    }
}
