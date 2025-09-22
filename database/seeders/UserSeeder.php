<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Usuario Administrador
        User::create([
            'first_name' => 'Juan',
            'second_name' => 'Carlos',
            'first_lastname' => 'Pérez',
            'second_lastname' => 'jimenez',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role_id' => 1 // admin
        ]);

        // Usuarios Vendedores
        User::create([
            'first_name' => 'María',
            'second_name' => 'Elena',
            'first_lastname' => 'García',
            'second_lastname' => 'López',
            'email' => 'maria@example.com',
            'password' => bcrypt('password'),
            'role_id' => 2 // seller
        ]);

        User::create([
            'first_name' => 'Carlos',
            'second_name' => 'Alberto',
            'first_lastname' => 'López',
            'second_lastname' => 'Martínez',
            'email' => 'carlos@example.com',
            'password' => bcrypt('password'),
            'role_id' => 2 // seller
        ]);

        User::create([
            'first_name' => 'Ana',
            'second_name' => 'Sofía',
            'first_lastname' => 'Martínez',
            'second_lastname' => 'Rodríguez',
            'email' => 'ana@example.com',
            'password' => bcrypt('password'),
            'role_id' => 2 // seller
        ]);

        // Usuarios Clientes
        User::create([
            'first_name' => 'Pedro',
            'second_name' => 'José',
            'first_lastname' => 'Ramírez',
            'second_lastname' => 'González',
            'email' => 'pedro@example.com',
            'password' => bcrypt('password'),
            'role_id' => 3 // customer
        ]);

        User::create([
            'first_name' => 'Laura',
            'second_name' => 'Patricia',
            'first_lastname' => 'Silva',
            'second_lastname' => 'Hernández',
            'email' => 'laura@example.com',
            'password' => bcrypt('password'),
            'role_id' => 3 // customer
        ]);

        User::create([
            'first_name' => 'Miguel',
            'second_name' => 'Ángel',
            'first_lastname' => 'Torres',
            'second_lastname' => 'Vásquez',
            'email' => 'miguel@example.com',
            'password' => bcrypt('password'),
            'role_id' => 3 // customer
        ]);
    }
}
