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
                'name' => 'Administrador ADSO',
                'email' => 'admin@gestor.test',
                'password' => Hash::make('Admin12345*'),
                'role' => 'admin',
            ],
            [
                'name' => 'Instructor ADSO',
                'email' => 'instructor@gestor.test',
                'password' => Hash::make('Instructor12345*'),
                'role' => 'instructor',
            ],
            [
                'name' => 'Aprendiz ADSO',
                'email' => 'aprendiz@gestor.test',
                'password' => Hash::make('Aprendiz12345*'),
                'role' => 'aprendiz',
            ],
        ];

        foreach ($usuarios as $usuario) {
            User::updateOrCreate(
                ['email' => $usuario['email']],
                $usuario
            );
        }
    }
}