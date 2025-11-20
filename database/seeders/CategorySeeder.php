<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            [
                'name' => 'Лазерные принтеры',
                'slug' => 'laser-printers',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Струйные принтеры',
                'slug' => 'inkjet-printers',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Термопринтеры',
                'slug' => 'thermal-printers',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Многофункциональные устройства',
                'slug' => 'mfu',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Копировальные аппараты',
                'slug' => 'copiers',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
