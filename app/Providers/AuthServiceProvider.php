<?php

namespace App\Providers;
use App\Models\Review;
use App\Policies\ReviewPolicy;use App\Models\User;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Review::class => ReviewPolicy::class,
        User::class => UserPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();
        
        Gate::define('isCustomer', function ($user) {
            return $user->role === 'customer';
        });
    
        Gate::define('isAdmin', function ($user) {
            return $user->role === 'admin';
        });
    
        Gate::define('isSuperAdmin', function ($user) {
            return $user->role === 'superadmin';
        });
    
        Gate::define('isStaff', function ($user) {
            return $user->role === 'staff';
        });
    
        Gate::define('isAdminOrStaff', function ($user) {
            return in_array($user->role, ['superadmin', 'admin', 'staff']);
        });
    
        Gate::define('isSuperAdminOrAdmin', function ($user) {
            return in_array($user->role, ['superadmin', 'admin']);
        });
    }
}
