<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Auth\Access\Response;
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
        // defining a gate in app service provider bootstrapper
        Gate::define('view-admin', function (User $user) { // by default laravel apply authorization rules for authenticated users, so guests are excluded by default if you didn't add a null check
            // return true; // all users are allowed to view, if you are not using null check ? then only signed can view
            return $user->id == 1;

            // return Response::allow();
            // return Response::deny();
            // return Response::denyAsNotFound();
        });
    }
}
