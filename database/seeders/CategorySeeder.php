<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::create(['name' => 'Tecnología']);
        Category::create(['name' => 'Hogar']);
        Category::create(['name' => 'Deportes']);
        Category::create(['name' => 'Ropa']);
        Category::create(['name' => 'Servicios']);
    }
}
