<?php

namespace App\Http\Controllers;

use App\Models\Genero;
use App\Models\Libro;

class CatalogoController extends Controller
{
    public function index()
    {
        $libros = Libro::with('genero')->get();
        $generos = Genero::all();
        return view('usuario.catalogo', compact('libros', 'generos'));
    }

    public function show(Libro $libro)
    {
        $libro->load('genero');
        return view('usuario.detalle', compact('libro'));
    }
}