<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->mapApiRoutes();
    }

    /**
     * Define the "api" routes for the application with versioning.
     */
    protected function mapApiRoutes(): void
    {
        \Illuminate\Support\Facades\Route::prefix('v1')
            ->middleware('api')
            ->group(base_path('routes/api.php'));
    }
}
