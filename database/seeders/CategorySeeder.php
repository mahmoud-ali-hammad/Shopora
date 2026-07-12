<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Electronics',
                'description' => 'Phones, headphones, gadgets, and everyday tech.',
                'imgpath' => 'assets/img/categories/electronics.jpg',
            ],
            [
                'name' => 'Home Appliances',
                'description' => 'Kitchen and household electric devices.',
                'imgpath' => 'assets/img/categories/appliances.jpg',
            ],
            [
                'name' => "Men's Clothing",
                'description' => 'Casual and formal wear for men.',
                'imgpath' => 'assets/img/categories/mens-clothing.jpg',
            ],
            [
                'name' => "Women's Clothing",
                'description' => 'Everyday and seasonal styles for women.',
                'imgpath' => 'assets/img/categories/womens-clothing.jpg',
            ],
            [
                'name' => 'Fresh Foods',
                'description' => 'Produce, dairy, and other fresh groceries.',
                'imgpath' => 'assets/img/categories/fresh-foods.jpg',
            ],
            [
                'name' => 'Packaged Foods',
                'description' => 'Snacks, pantry items, and packaged goods.',
                'imgpath' => 'assets/img/categories/packaged-foods.jpg',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
