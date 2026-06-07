<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Fantasy', 'Horror', 'Mystery', 'Science Fiction', 'Adventure'] as $name) {
            Category::create(['name' => $name]);
        }
    }
}
