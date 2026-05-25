<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [];

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        try {
            $this->registerPolicies();
        } catch (\Exception $e) {
            \Log::error('Auth policy registration error: ' . $e->getMessage());
        }
    }
}
