<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Database\Eloquent\Relations\Relation;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::defaultView('vendor.pagination.bootstrap-5');
        Paginator::defaultSimpleView('vendor.pagination.bootstrap-5');

        Relation::morphMap([
            'ict_equipment' => \App\Models\IctEquipment::class,
            'office_supply' => \App\Models\OfficeSupply::class,
        ]);

        try {
            // Add any application boot logic here
        } catch (\Exception $e) {
            \Log::error('App service provider boot error: ' . $e->getMessage());
        }
    }
}
