<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        foreach (['create-product', 'edit-product', 'delete-product'] as $ability) {
            Gate::define($ability, fn (User $user): bool => $user->is_admin && $user->hasVerifiedEmail());
        }

        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
