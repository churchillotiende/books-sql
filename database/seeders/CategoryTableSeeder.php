<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategoryTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::create([
            'name' => 'Marketing',
        ]);

        Category::create([
            'name' => 'Business',
        ]);

        Category::create([
            'name' => 'Finance',
        ]);

        Category::create([
            'name' => 'Entrepreneurship',
        ]);

        Category::create([
            'name' => 'Science',
        ]);

        Category::create([
            'name' => 'Biography',
        ]);
    }
}
