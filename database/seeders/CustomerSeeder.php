<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\CustomerGroup;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $groups = CustomerGroup::all();

        $customers = [
            ['name' => 'ABC Corporation', 'email' => 'contact@abc.com', 'group' => 'Corporate', 'company' => 'ABC Corp'],
            ['name' => 'John Doe', 'email' => 'john@example.com', 'group' => 'Retail'],
            ['name' => 'Jane Smith', 'email' => 'jane@example.com', 'group' => 'VIP'],
            ['name' => 'XYZ Wholesale', 'email' => 'orders@xyz.com', 'group' => 'Wholesale', 'company' => 'XYZ Wholesale Inc.'],
            ['name' => 'Michael Johnson', 'email' => 'michael@example.com', 'group' => 'Retail'],
            ['name' => 'Sarah Williams', 'email' => 'sarah@example.com', 'group' => 'VIP'],
            ['name' => 'Best Buy Co.', 'email' => 'purchasing@bestbuy.com', 'group' => 'Corporate', 'company' => 'Best Buy Co.'],
            ['name' => 'Robert Brown', 'email' => 'robert@example.com', 'group' => 'Retail'],
            ['name' => 'Emily Davis', 'email' => 'emily@example.com', 'group' => 'VIP'],
            ['name' => 'Discount Mart', 'email' => 'orders@discountmart.com', 'group' => 'Wholesale', 'company' => 'Discount Mart LLC'],
        ];

        foreach ($customers as $customerData) {
            $group = $groups->where('name', $customerData['group'])->first();

            Customer::create([
                'name' => $customerData['name'],
                'email' => $customerData['email'],
                'phone' => '+1-555-' . rand(1000, 9999),
                'company_name' => $customerData['company'] ?? null,
                'address' => '123 Customer Street',
                'city' => 'Sample City',
                'state' => 'CA',
                'postal_code' => '12345',
                'is_active' => true,
                'customer_since' => now()->subDays(rand(30, 365)),
                'customer_group_id' => $group?->id,
            ]);
        }
    }
}
