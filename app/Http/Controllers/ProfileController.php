<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function show()
    {
        // Retrieve the currently authenticated user
        $user = Auth::user();

        // Pass the user to the Blade view
        return view('profile', compact('user'));
    }

    /**
     * Handle the profile update request.
     */
    public function update(Request $request)
    {
        // Retrieve the currently authenticated user
        $user = Auth::user();

        // Validate incoming data
        $validatedData = $request->validate([
            'name'                      => 'required|string|max:191',
            'email'                     => 'required|email|max:191',
            'phone'                     => 'required|numeric|digits_between:10,15|regex:/^(\+?\d{1,3}[- ]?)?\d{10}$/',
            'address'                   => 'required|string|max:191',
            'current_password'          => 'nullable',
            'new_password'              => 'nullable|regex:/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$/',
            'new_password_confirmation' => 'required_with:new_password|same:new_password',
        ]);

        // Prepare data to be updated
        $updateData = [
            'name'    => $validatedData['name'],
            'email'   => $validatedData['email'],
            'phone'   => $validatedData['phone'],
            'address' => $validatedData['address'],
        ];

        // If user typed current_password but left new_password blank
        if (!empty($validatedData['current_password']) && empty($validatedData['new_password'])) {
            return back()->withErrors([
                'new_password' => 'You entered your current password but did not provide a new password. 
                                   Please fill both fields or leave them both blank.'
            ]);
        }

        // Only update password if new_password is provided
        if (!empty($validatedData['new_password'])) {
            // Ensure user has provided their current password
            if (empty($validatedData['current_password'])) {
                return back()->withErrors(['current_password' => 'Current password is required!']);
            }

            // Check if the current password matches the stored password
            if (!Hash::check($validatedData['current_password'], $user->password)) {
                return back()->withErrors(['current_password' => 'The current password is incorrect!']);
            }

            // Everything checks out, so hash and update the new password
            $updateData['password'] = Hash::make($validatedData['new_password']);
        }

        // Update user in the database
        $user->update($updateData);

        // Redirect back with a success message
        return redirect()->route('profile')->with('success', 'Profile updated successfully!');
    }
}