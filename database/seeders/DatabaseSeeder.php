<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $usuarios = [
            [
                'name' => 'Admin FinanFlow',
                'email' => 'admin@finanflow.com',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Carlos Mendoza',
                'email' => 'carlos@finanflow.com',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Ana García',
                'email' => 'ana@finanflow.com',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Usuario Prueba',
                'email' => 'prueba@finanflow.com',
                'password' => Hash::make('password123'),
            ],
        ];

        foreach ($usuarios as $usuario) {
            User::create($usuario);
        }
    }
}
