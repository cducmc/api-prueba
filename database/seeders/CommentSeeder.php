<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Comment;

class CommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear comentarios (los usuarios ya existen)
        Comment::create([
            'text' => 'Excelente producto, llegó en perfectas condiciones y muy rápido',
            'star_value' => 5,
            'user_id' => 5, // Pedro Ramírez
            'publication_id' => 1 // iPhone
        ]);

        Comment::create([
            'text' => 'Buena bicicleta, aunque le falta un poco de ajuste en los frenos',
            'star_value' => 4,
            'user_id' => 6, // Laura Silva
            'publication_id' => 2 // Bicicleta
        ]);

        Comment::create([
            'text' => 'Sofá muy cómodo, excelente calidad por el precio',
            'star_value' => 5,
            'user_id' => 7, // Miguel Torres
            'publication_id' => 3 // Sofá
        ]);
    }
}
