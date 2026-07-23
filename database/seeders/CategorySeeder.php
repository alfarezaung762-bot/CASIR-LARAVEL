<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::updateOrCreate(
            ['name' => 'Makanan', 'type' => 'makanan'],
            ['is_default' => true]
        );

        Category::updateOrCreate(
            ['name' => 'Minuman', 'type' => 'minuman'],
            ['is_default' => true]
        );
    }
}
