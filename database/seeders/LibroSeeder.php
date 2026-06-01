<?php

namespace Database\Seeders;

use App\Models\Libro;
use Illuminate\Database\Seeder;

class LibroSeeder extends Seeder
{
    public function run(): void
    {
        $libros = [
            [
                'titulo' => 'Cien Años de Soledad',
                'autor' => 'Gabriel García Márquez',
                'anio' => 1967,
                'precio' => 45.00,
                'stock' => 15,
                'portada' => 'cienañodesoledad.jpg',
                'genero_id' => 1
            ],
            [
                'titulo' => 'El Principito',
                'autor' => 'Antoine de Saint-Exupéry',
                'anio' => 1943,
                'precio' => 25.00,
                'stock' => 20,
                'portada' => 'elprincipito.jpg',
                'genero_id' => 1
            ],
            [
                'titulo' => 'Breve Historia del Tiempo',
                'autor' => 'Stephen Hawking',
                'anio' => 1988,
                'precio' => 55.00,
                'stock' => 10,
                'portada' => 'brevehistoria.jpg',
                'genero_id' => 2
            ],
            [
                'titulo' => 'Orgullo y Prejuicio',
                'autor' => 'Jane Austen',
                'anio' => 1813,
                'precio' => 35.00,
                'stock' => 12,
                'portada' => 'orgullyoprejuicio.jpg',
                'genero_id' => 3
            ],
            [
                'titulo' => 'Drácula',
                'autor' => 'Bram Stoker',
                'anio' => 1897,
                'precio' => 40.00,
                'stock' => 8,
                'portada' => 'dracula.jpg',
                'genero_id' => 4
            ],
            [
                'titulo' => 'El Hobbit',
                'autor' => 'J.R.R. Tolkien',
                'anio' => 1937,
                'precio' => 50.00,
                'stock' => 18,
                'portada' => 'elhobbit.jpg',
                'genero_id' => 5
            ],
            [
                'titulo' => 'Harry Potter y la Piedra Filosofal',
                'autor' => 'J.K. Rowling',
                'anio' => 1997,
                'precio' => 48.00,
                'stock' => 25,
                'portada' => 'harrypotter.jpg',
                'genero_id' => 5
            ],
            [
                'titulo' => 'La Sombra del Viento',
                'autor' => 'Carlos Ruiz Zafón',
                'anio' => 2001,
                'precio' => 42.00,
                'stock' => 14,
                'portada' => 'lasombradelviento.jpg',
                'genero_id' => 1
            ],
        ];

        foreach ($libros as $libro) {
            Libro::create($libro);
        }
    }
}