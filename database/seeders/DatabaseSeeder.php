<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // Original seeders (commented out for clean ICT system)
            // DepartmentSeeder::class,
            // UserSeeder::class,
            // CategorySeeder::class,
            // WarehouseSeeder::class,
            // SupplierSeeder::class,
            // ProductSeeder::class,
            // CustomerGroupSeeder::class,
            // CustomerSeeder::class,
            
            // ICT Inventory System Seeder
            IctSystemSeeder::class,
        ]);
    }
}
