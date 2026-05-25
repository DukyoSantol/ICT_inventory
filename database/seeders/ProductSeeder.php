<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\Supplier;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $warehouses = Warehouse::all();
        $suppliers = Supplier::all();

        $products = [
            // Electronics
            ['name' => 'Laptop Computer', 'category' => 'Computers', 'price' => 999.99, 'cost' => 750.00, 'brand' => 'TechBrand'],
            ['name' => 'Desktop PC', 'category' => 'Computers', 'price' => 899.99, 'cost' => 650.00, 'brand' => 'TechBrand'],
            ['name' => 'Wireless Mouse', 'category' => 'Accessories', 'price' => 29.99, 'cost' => 12.00, 'brand' => 'TechBrand'],
            ['name' => 'Keyboard', 'category' => 'Accessories', 'price' => 59.99, 'cost' => 25.00, 'brand' => 'TechBrand'],
            ['name' => 'Monitor 27"', 'category' => 'Accessories', 'price' => 299.99, 'cost' => 180.00, 'brand' => 'ViewMax'],
            ['name' => 'USB Cable', 'category' => 'Accessories', 'price' => 9.99, 'cost' => 2.00, 'brand' => 'TechBrand'],
            ['name' => 'Webcam HD', 'category' => 'Accessories', 'price' => 79.99, 'cost' => 40.00, 'brand' => 'ViewMax'],
            ['name' => 'Smartphone', 'category' => 'Mobile Devices', 'price' => 699.99, 'cost' => 450.00, 'brand' => 'PhoneCo'],
            ['name' => 'Tablet', 'category' => 'Mobile Devices', 'price' => 449.99, 'cost' => 280.00, 'brand' => 'PhoneCo'],
            ['name' => 'Phone Case', 'category' => 'Mobile Devices', 'price' => 19.99, 'cost' => 5.00, 'brand' => 'PhoneCo'],

            // Clothing
            ['name' => 'T-Shirt', 'category' => 'Men', 'price' => 24.99, 'cost' => 8.00, 'brand' => 'FashionCo'],
            ['name' => 'Jeans', 'category' => 'Men', 'price' => 59.99, 'cost' => 20.00, 'brand' => 'DenimWorks'],
            ['name' => 'Dress Shirt', 'category' => 'Men', 'price' => 44.99, 'cost' => 15.00, 'brand' => 'FashionCo'],
            ['name' => 'Women\'s Blouse', 'category' => 'Women', 'price' => 39.99, 'cost' => 12.00, 'brand' => 'FashionCo'],
            ['name' => 'Women\'s Jeans', 'category' => 'Women', 'price' => 69.99, 'cost' => 22.00, 'brand' => 'DenimWorks'],
            ['name' => 'Kids T-Shirt', 'category' => 'Kids', 'price' => 14.99, 'cost' => 4.00, 'brand' => 'KidsWear'],
            ['name' => 'Kids Jeans', 'category' => 'Kids', 'price' => 34.99, 'cost' => 10.00, 'brand' => 'KidsWear'],

            // Home & Garden
            ['name' => 'Sofa', 'category' => 'Furniture', 'price' => 899.99, 'cost' => 400.00, 'brand' => 'ComfortLiving'],
            ['name' => 'Dining Table', 'category' => 'Furniture', 'price' => 599.99, 'cost' => 250.00, 'brand' => 'ComfortLiving'],
            ['name' => 'Floor Lamp', 'category' => 'Decor', 'price' => 89.99, 'cost' => 35.00, 'brand' => 'LightStyle'],
            ['name' => 'Wall Art', 'category' => 'Decor', 'price' => 49.99, 'cost' => 15.00, 'brand' => 'ArtHouse'],
            ['name' => 'Flower Pot', 'category' => 'Garden', 'price' => 19.99, 'cost' => 5.00, 'brand' => 'GardenPro'],
            ['name' => 'Garden Tools Set', 'category' => 'Garden', 'price' => 39.99, 'cost' => 12.00, 'brand' => 'GardenPro'],

            // Sports
            ['name' => 'Yoga Mat', 'category' => 'Fitness', 'price' => 29.99, 'cost' => 10.00, 'brand' => 'FitLife'],
            ['name' => 'Dumbbells Set', 'category' => 'Fitness', 'price' => 79.99, 'cost' => 30.00, 'brand' => 'FitLife'],
            ['name' => 'Tent', 'category' => 'Outdoor', 'price' => 149.99, 'cost' => 60.00, 'brand' => 'OutDoor'],
            ['name' => 'Sleeping Bag', 'category' => 'Outdoor', 'price' => 59.99, 'cost' => 22.00, 'brand' => 'OutDoor'],

            // Books
            ['name' => 'Programming Book', 'category' => 'Books', 'price' => 49.99, 'cost' => 20.00, 'brand' => 'TechBooks'],
            ['name' => 'Business Guide', 'category' => 'Books', 'price' => 29.99, 'cost' => 12.00, 'brand' => 'BizBooks'],
            ['name' => 'Cookbook', 'category' => 'Books', 'price' => 34.99, 'cost' => 14.00, 'brand' => 'CookBooks'],

            // Food
            ['name' => 'Coffee Beans', 'category' => 'Food & Beverages', 'price' => 14.99, 'cost' => 6.00, 'brand' => 'CoffeeCo'],
            ['name' => 'Tea Selection', 'category' => 'Food & Beverages', 'price' => 12.99, 'cost' => 5.00, 'brand' => 'TeaCo'],
            ['name' => 'Organic Honey', 'category' => 'Food & Beverages', 'price' => 9.99, 'cost' => 3.50, 'brand' => 'NatureBee'],
        ];

        foreach ($products as $index => $productData) {
            $category = Category::where('name', $productData['category'])->first();

            if (!$category) {
                continue;
            }

            $sku = strtoupper(substr($productData['category'], 0, 3)) . '-' . str_pad($index + 1, 4, '0', STR_PAD_LEFT);

            $product = Product::create([
                'sku' => $sku,
                'name' => $productData['name'],
                'description' => 'High quality ' . strtolower($productData['name']) . ' from ' . $productData['brand'],
                'category_id' => $category->id,
                'brand' => $productData['brand'],
                'cost_price' => $productData['cost'],
                'selling_price' => $productData['price'],
                'slug' => Str::slug($productData['name']),
                'is_active' => true,
                'is_trackable' => true,
            ]);

            // Attach random suppliers
            $product->suppliers()->attach(
                $suppliers->random(rand(1, min(2, $suppliers->count())))->pluck('id'),
                ['cost_price' => $productData['cost'] * 0.9, 'is_preferred' => true]
            );

            // Create inventory for each warehouse
            foreach ($warehouses as $warehouse) {
                $quantity = rand(10, 200);
                Inventory::create([
                    'product_id' => $product->id,
                    'warehouse_id' => $warehouse->id,
                    'quantity' => $quantity,
                    'quantity_reserved' => rand(0, $quantity / 5),
                    'location_code' => 'LOC-' . $warehouse->code . '-' . rand(100, 999),
                ]);
            }
        }
    }
}
