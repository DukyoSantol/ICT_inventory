<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            ['name' => 'Sales', 'code' => 'SALES', 'description' => 'Sales and customer relations'],
            ['name' => 'Inventory', 'code' => 'INV', 'description' => 'Inventory management and warehousing'],
            ['name' => 'Purchasing', 'code' => 'PUR', 'description' => 'Procurement and purchasing'],
            ['name' => 'IT', 'code' => 'IT', 'description' => 'Information Technology'],
            ['name' => 'Finance', 'code' => 'FIN', 'description' => 'Finance and accounting'],
            ['name' => 'HR', 'code' => 'HR', 'description' => 'Human Resources'],
        ];

        foreach ($departments as $department) {
            Department::create($department);
        }
    }
}
