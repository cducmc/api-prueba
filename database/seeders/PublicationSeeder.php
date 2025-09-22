<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Publication;

class PublicationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Publication::create([
            'title' => 'iPhone 15 Pro Max',
            'description' => 'iPhone 15 Pro Max de 256GB en perfecto estado, incluye cargador y caja original',
            'price' => 1200.00,
            'visibility' => true,
            'seller_id' => 1,
            'category_id' => 1 // Tecnología
        ]);

        Publication::create([
            'title' => 'Bicicleta Mountain Bike',
            'description' => 'Bicicleta de montaña profesional, 21 velocidades, frenos de disco',
            'price' => 450.00,
            'visibility' => true,
            'seller_id' => 2,
            'category_id' => 3 // Deportes
        ]);

        Publication::create([
            'title' => 'Sofá 3 Plazas',
            'description' => 'Sofá cómodo de 3 plazas, tapizado en tela gris, perfecto para sala de estar',
            'price' => 650.00,
            'visibility' => true,
            'seller_id' => 3,
            'category_id' => 2 // Hogar
        ]);
    }
}
