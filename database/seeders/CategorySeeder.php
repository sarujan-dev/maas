<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Fish',       'slug' => 'fish',       'emoji' => '🐟', 'color' => '#3B82F6'],
            ['name' => 'Vegetables', 'slug' => 'vegetables', 'emoji' => '🥦', 'color' => '#22C55E'],
            ['name' => 'Bakery',     'slug' => 'bakery',     'emoji' => '🥖', 'color' => '#F97316'],
            ['name' => 'Ice Cream',  'slug' => 'ice-cream',  'emoji' => '🍦', 'color' => '#EC4899'],
            ['name' => 'Garbage',    'slug' => 'garbage',    'emoji' => '♻️', 'color' => '#8B5CF6'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
