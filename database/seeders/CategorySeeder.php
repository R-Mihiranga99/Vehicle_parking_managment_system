<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Motorcycle', 'hourly_rate' => 2.00],
            ['name' => 'Car', 'hourly_rate' => 5.00],
            ['name' => 'SUV/Van', 'hourly_rate' => 7.00],
            ['name' => 'Truck', 'hourly_rate' => 10.00],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
