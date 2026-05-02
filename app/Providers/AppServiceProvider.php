<?php

namespace App\Providers;

use App\Models\User;
use Laravel\Pennant\Feature;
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
        \App\Models\Subscription::observe(\App\Observers\SubscriptionObserver::class);

        // Define features
        Feature::define('is-staff', function (User $user) {
            if (method_exists($user, 'isAdmin')) {
                return $user->isAdmin();
            }
            return $user->id === 1;
        });

        Feature::define('is-subscriber', function (User $user) {
            // Staff members are treated as subscribers (no ads, premium access)
            if (Feature::active('is-staff')) {
                return true;
            }

            return $user->isSubscribed();
        });
    }
}
