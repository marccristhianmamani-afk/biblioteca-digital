<?php

namespace App\Http\Controllers;

use App\Http\Requests\GeneroRequest;
use App\Models\Genero;
use Illuminate\Http\Request;

class GeneroController extends Controller
{
    public function index()
    {
        $generos = Genero::withCount('libros')->get();
        return view('admin.generos.index', compact('generos'));
    }

    public function create()
    {
        return view('admin.generos.create');
    }

    public function store(GeneroRequest $request)
    {
        Genero::create($request->validated());
        return redirect()->route('admin.generos.index')->with('success', 'Género creado correctamente.');
    }

    public function show(Genero $genero)
    {
        $genero->load('libros');
        return view('admin.generos.show', compact('genero'));
    }

    public function edit(Genero $genero)
    {
        return view('admin.generos.edit', compact('genero'));
    }

    public function update(GeneroRequest $request, Genero $genero)
    {
        $genero->update($request->validated());
        return redirect()->route('admin.generos.index')->with('success', 'Género actualizado correctamente.');
    }

    public function destroy(Genero $genero)
    {
        $genero->delete();
        return redirect()->route('admin.generos.index')->with('success', 'Género eliminado correctamente.');
    }
}