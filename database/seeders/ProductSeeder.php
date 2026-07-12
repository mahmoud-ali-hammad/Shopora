<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::pluck('id', 'name');

        $products = [
            [
                'name' => 'Wireless Headphones',
                'description' => 'Comfortable over-ear headphones with clear sound.',
                'price' => 79.99,
                'category_id' => $categories['Electronics'] ?? 1,
                'quantity' => 40,
                'imgpath' => 'assets/img/products/headphones.jpg',
            ],
            [
                'name' => 'Smartphone',
                'description' => 'Modern smartphone for work and entertainment.',
                'price' => 499.00,
                'category_id' => $categories['Electronics'] ?? 1,
                'quantity' => 25,
                'imgpath' => 'assets/img/products/smartphone.jpg',
            ],
            [
                'name' => 'Kitchen Blender',
                'description' => 'Electric blender for smoothies and everyday cooking.',
                'price' => 59.50,
                'category_id' => $categories['Home Appliances'] ?? 2,
                'quantity' => 30,
                'imgpath' => 'assets/img/products/blender.jpg',
            ],
            [
                'name' => "Men's Jacket",
                'description' => 'Stylish jacket for cool weather.',
                'price' => 89.00,
                'category_id' => $categories["Men's Clothing"] ?? 3,
                'quantity' => 35,
                'imgpath' => 'assets/img/products/mens-jacket.jpg',
            ],
            [
                'name' => "Women's Dress",
                'description' => 'Light dress suitable for casual and formal wear.',
                'price' => 64.99,
                'category_id' => $categories["Women's Clothing"] ?? 4,
                'quantity' => 28,
                'imgpath' => 'assets/img/products/womens-dress.jpg',
            ],
            [
                'name' => 'Fresh Produce Box',
                'description' => 'Assorted fresh fruits and vegetables.',
                'price' => 18.50,
                'category_id' => $categories['Fresh Foods'] ?? 5,
                'quantity' => 45,
                'imgpath' => 'assets/img/categories/fresh-foods.jpg',
            ],
            [
                'name' => 'Grocery Pack',
                'description' => 'Assorted packaged food essentials for home.',
                'price' => 24.99,
                'category_id' => $categories['Packaged Foods'] ?? 6,
                'quantity' => 50,
                'imgpath' => 'assets/img/products/groceries.jpg',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
