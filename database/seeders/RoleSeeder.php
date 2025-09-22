<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::create([
            'name' => 'admin',
            'permits' => ['users.create', 'users.read', 'users.update', 'users.delete', 'publications.manage', 'complaints.manage']
        ]);

        Role::create([
            'name' => 'seller',
            'permits' => ['publications.create', 'publications.read', 'publications.update', 'publications.delete']
        ]);

        Role::create([
            'name' => 'customer',
            'permits' => ['publications.read', 'comments.create', 'complaints.create']
        ]);
    }
}
