<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ChatsSupport;

class ChatsSupportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ChatsSupport::create([
            'user_id' => 5, // Pedro
            'message' => '¿Cómo puedo cancelar una compra que ya realicé?',
            'date_message' => now()->subDays(2),
            'attended' => true
        ]);

        ChatsSupport::create([
            'user_id' => 6, // Laura
            'message' => 'Tengo problemas para subir fotos a mi publicación',
            'date_message' => now()->subDay(),
            'attended' => false
        ]);

        ChatsSupport::create([
            'user_id' => 7, // Miguel
            'message' => '¿Cuál es el proceso para reportar un vendedor?',
            'date_message' => now(),
            'attended' => false
        ]);
    }
}
