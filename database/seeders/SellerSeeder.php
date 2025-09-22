<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Seller;

class SellerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear perfiles de vendedores (los usuarios ya existen)
        Seller::create([
            'user_id' => 2, // María García
            'name' => 'TechStore María',
            'description' => 'Especialistas en productos tecnológicos y electrónicos de última generación'
        ]);

        Seller::create([
            'user_id' => 3, // Carlos López
            'name' => 'Deportes Carlos',
            'description' => 'Todo para deportes y actividades al aire libre'
        ]);

        Seller::create([
            'user_id' => 4, // Ana Martínez
            'name' => 'Hogar y Estilo Ana',
            'description' => 'Productos para el hogar, decoración y estilo de vida'
        ]);
    }
}
