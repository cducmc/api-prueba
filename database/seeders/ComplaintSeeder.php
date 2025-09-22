<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Complaint;

class ComplaintSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Complaint::create([
            'additional_description' => 'El producto no coincide con la descripción, la pantalla tiene rayones que no se mencionaron',
            'state' => false, // pendiente
            'user_id' => 5, // Pedro
            'publication_id' => 1 // iPhone
        ]);

        Complaint::create([
            'additional_description' => 'La bicicleta llegó con la cadena rota y el vendedor no responde mensajes',
            'state' => false, // en proceso
            'user_id' => 6, // Laura
            'publication_id' => 2 // Bicicleta
        ]);

        Complaint::create([
            'additional_description' => 'El sofá llegó con manchas en la tela que no aparecían en las fotos',
            'state' => true, // resuelto
            'user_id' => 7, // Miguel
            'publication_id' => 3 // Sofá
        ]);
    }
}
