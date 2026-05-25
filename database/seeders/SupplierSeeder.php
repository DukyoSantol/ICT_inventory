<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            [
                'name' => 'Tech Supplies Inc.',
                'code' => 'SUP-TECH',
                'contact_person' => 'John Smith',
                'email' => 'john@techsupplies.com',
                'phone' => '+1-555-1000',
                'mobile' => '+1-555-1001',
                'address' => '100 Tech Street',
                'city' => 'San Francisco',
                'state' => 'CA',
                'postal_code' => '94102',
                'payment_terms' => 'Net 30',
                'credit_limit' => 50000,
                'is_active' => true,
                'rating' => 5,
            ],
            [
                'name' => 'Global Apparel Co.',
                'code' => 'SUP-APPAREL',
                'contact_person' => 'Sarah Johnson',
                'email' => 'sarah@apparelco.com',
                'phone' => '+1-555-2000',
                'address' => '200 Fashion Ave',
                'city' => 'New York',
                'state' => 'NY',
                'postal_code' => '10018',
                'payment_terms' => 'Net 45',
                'credit_limit' => 75000,
                'is_active' => true,
                'rating' => 4,
            ],
            [
                'name' => 'Home Essentials Ltd.',
                'code' => 'SUP-HOME',
                'contact_person' => 'Mike Davis',
                'email' => 'mike@homeessentials.com',
                'phone' => '+1-555-3000',
                'address' => '300 Home Street',
                'city' => 'Chicago',
                'state' => 'IL',
                'postal_code' => '60601',
                'payment_terms' => 'Net 30',
                'credit_limit' => 30000,
                'is_active' => true,
                'rating' => 4,
            ],
            [
                'name' => 'Sports Gear Pro',
                'code' => 'SUP-SPORTS',
                'contact_person' => 'Emma Wilson',
                'email' => 'emma@sportsgearpro.com',
                'phone' => '+1-555-4000',
                'address' => '400 Athletic Way',
                'city' => 'Denver',
                'state' => 'CO',
                'postal_code' => '80202',
                'payment_terms' => 'Net 15',
                'credit_limit' => 25000,
                'is_active' => true,
                'rating' => 5,
            ],
            [
                'name' => 'Book Distributors LLC',
                'code' => 'SUP-BOOKS',
                'contact_person' => 'David Brown',
                'email' => 'david@bookdist.com',
                'phone' => '+1-555-5000',
                'address' => '500 Library Lane',
                'city' => 'Boston',
                'state' => 'MA',
                'postal_code' => '02101',
                'payment_terms' => 'Net 60',
                'credit_limit' => 40000,
                'is_active' => true,
                'rating' => 3,
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }
    }
}
