<?php

namespace Database\Seeders;

use App\Models\CustomerGroup;
use Illuminate\Database\Seeder;

class CustomerGroupSeeder extends Seeder
{
    public function run(): void
    {
        $groups = [
            [
                'name' => 'Retail',
                'description' => 'Regular retail customers',
                'discount_percentage' => 0,
                'minimum_order_amount' => 0,
            ],
            [
                'name' => 'Wholesale',
                'description' => 'Wholesale buyers with bulk discounts',
                'discount_percentage' => 15,
                'minimum_order_amount' => 500,
            ],
            [
                'name' => 'VIP',
                'description' => 'VIP customers with special privileges',
                'discount_percentage' => 20,
                'minimum_order_amount' => 1000,
            ],
            [
                'name' => 'Corporate',
                'description' => 'Corporate accounts',
                'discount_percentage' => 10,
                'minimum_order_amount' => 200,
            ],
        ];

        foreach ($groups as $group) {
            CustomerGroup::create($group);
        }
    }
}
