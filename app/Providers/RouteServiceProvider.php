<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    public const HOME = '/dashboard';

    public function boot(): void
    {
        try {
            $this->routes(function () {
                if (file_exists(base_path('routes/web.php'))) {
                    Route::middleware('web')
                        ->group(base_path('routes/web.php'));
                }

                // API routes disabled - uncomment when api.php exists
                // if (file_exists(base_path('routes/api.php'))) {
                //     Route::middleware('api')
                //         ->prefix('api')
                //         ->group(base_path('routes/api.php'));
                // }
            });
        } catch (\Exception $e) {
            Log::error('Route loading error: ' . $e->getMessage());
        }
    }
}
