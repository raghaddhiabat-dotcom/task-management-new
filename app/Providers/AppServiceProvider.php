<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::before(function (User $user, string $ability) {
            // Inactive users must not receive permissions.
            if (! $user->is_active) {
                return false;
            }

            // Admin has all permissions.
            if ($user->isAdmin()) {
                return true;
            }

            // Other roles are checked by their policies.
            return null;
        });
    }
}
