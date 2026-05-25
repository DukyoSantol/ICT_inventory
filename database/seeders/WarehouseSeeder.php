<?php

namespace Database\Seeders;

use App\Models\Warehouse;
use App\Models\User;
use Illuminate\Database\Seeder;

class WarehouseSeeder extends Seeder
{
    public function run(): void
    {
        $warehouses = [
            [
                'name' => 'Main Warehouse',
                'code' => 'WH-MAIN',
                'address' => '123 Main Street',
                'city' => 'New York',
                'state' => 'NY',
                'country' => 'USA',
                'postal_code' => '10001',
                'phone' => '+1-555-0100',
                'email' => 'warehouse@company.com',
                'is_primary' => true,
                'is_active' => true,
                'capacity' => 10000,
            ],
            [
                'name' => 'West Coast Warehouse',
                'code' => 'WH-WEST',
                'address' => '456 Pacific Ave',
                'city' => 'Los Angeles',
                'state' => 'CA',
                'country' => 'USA',
                'postal_code' => '90001',
                'phone' => '+1-555-0200',
                'email' => 'west@company.com',
                'is_primary' => false,
                'is_active' => true,
                'capacity' => 5000,
            ],
            [
                'name' => 'Texas Distribution Center',
                'code' => 'WH-TEXAS',
                'address' => '789 Lone Star Blvd',
                'city' => 'Houston',
                'state' => 'TX',
                'country' => 'USA',
                'postal_code' => '77001',
                'phone' => '+1-555-0300',
                'email' => 'texas@company.com',
                'is_primary' => false,
                'is_active' => true,
                'capacity' => 7500,
            ],
        ];

        foreach ($warehouses as $warehouseData) {
            Warehouse::create($warehouseData);
        }
    }
}
