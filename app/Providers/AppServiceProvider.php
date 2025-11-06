<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate; // <-- PASTIKAN INI ADA
use Illuminate\Support\ServiceProvider;
use App\Models\User; // <-- TAMBAHKAN INI
use App\Policies\UserPolicy; // <-- TAMBAHKAN INI
use App\Models\Asset; // <-- TAMBAHKAN
use App\Policies\AssetPolicy; // <-- TAMBAHKAN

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
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Asset::class, AssetPolicy::class);
    }
}
