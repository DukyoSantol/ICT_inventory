<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Electronics',
                'description' => 'Electronic devices and components',
                'children' => [
                    ['name' => 'Computers', 'description' => 'Laptops, desktops, and accessories'],
                    ['name' => 'Mobile Devices', 'description' => 'Smartphones and tablets'],
                    ['name' => 'Accessories', 'description' => 'Cables, chargers, and cases'],
                ]
            ],
            [
                'name' => 'Clothing',
                'description' => 'Apparel and fashion items',
                'children' => [
                    ['name' => 'Men', 'description' => 'Men\'s clothing'],
                    ['name' => 'Women', 'description' => 'Women\'s clothing'],
                    ['name' => 'Kids', 'description' => 'Children\'s clothing'],
                ]
            ],
            [
                'name' => 'Home & Garden',
                'description' => 'Home improvement and gardening',
                'children' => [
                    ['name' => 'Furniture', 'description' => 'Indoor and outdoor furniture'],
                    ['name' => 'Decor', 'description' => 'Home decorations'],
                    ['name' => 'Garden', 'description' => 'Gardening supplies'],
                ]
            ],
            [
                'name' => 'Sports',
                'description' => 'Sports equipment and accessories',
                'children' => [
                    ['name' => 'Fitness', 'description' => 'Fitness equipment'],
                    ['name' => 'Outdoor', 'description' => 'Outdoor sports gear'],
                ]
            ],
            [
                'name' => 'Books',
                'description' => 'Physical and digital books',
            ],
            [
                'name' => 'Food & Beverages',
                'description' => 'Consumable products',
            ],
        ];

        foreach ($categories as $categoryData) {
            $children = $categoryData['children'] ?? [];
            unset($categoryData['children']);

            $category = Category::create($categoryData);

            foreach ($children as $childData) {
                $childData['parent_id'] = $category->id;
                Category::create($childData);
            }
        }
    }
}
