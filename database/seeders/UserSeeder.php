<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nombre' => 'Administrador',
            'email' => 'admin@biblioteca.com',
            'password' => Hash::make('admin12345'),
            'rol' => 'admin'
        ]);

        User::create([
            'nombre' => 'Usuario Demo',
            'email' => 'usuario@biblioteca.com',
            'password' => Hash::make('usuario123'),
            'rol' => 'usuario'
        ]);
    }
}