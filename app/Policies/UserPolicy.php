<?php
namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Determine if the user can view the user management page.
     */
    public function viewAny(User $authUser)
    {
        return $authUser->role === 'admin'; // Only admins can access
    }

    /**
     * Determine if the user can search users.
     */
    public function search(User $authUser)
    {
        return $authUser->role === 'admin'; // Only admins can search
    }
}