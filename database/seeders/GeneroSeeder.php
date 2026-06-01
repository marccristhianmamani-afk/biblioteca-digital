<?php

namespace Database\Seeders;

use App\Models\Genero;
use Illuminate\Database\Seeder;

class GeneroSeeder extends Seeder
{
    public function run(): void
    {
        $generos = [
            ['nombre' => 'Ficción', 'descripcion' => 'Historias imaginarias y narrativas creativas'],
            ['nombre' => 'Ciencia', 'descripcion' => 'Conocimiento científico y divulgación'],
            ['nombre' => 'Romance', 'descripcion' => 'Historias de amor y relaciones'],
            ['nombre' => 'Terror', 'descripcion' => 'Narrativas de suspenso y miedo'],
            ['nombre' => 'Fantasía', 'descripcion' => 'Mundos mágicos y criaturas fantásticas'],
        ];

        foreach ($generos as $genero) {
            Genero::create($genero);
        }
    }
}