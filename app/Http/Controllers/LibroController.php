<?php

namespace App\Http\Controllers;

use App\Http\Requests\LibroRequest;
use App\Models\Genero;
use App\Models\Libro;
use Illuminate\Support\Facades\File;

class LibroController extends Controller
{
    public function index()
    {
        $libros = Libro::with('genero')->get();
        return view('admin.libros.index', compact('libros'));
    }

    public function create()
    {
        $generos = Genero::all();
        return view('admin.libros.create', compact('generos'));
    }

    public function store(LibroRequest $request)
    {
        $data = $request->validated();
        
        // Guardar imagen en public/imagenes/
        if ($request->hasFile('portada')) {
            $portada = $request->file('portada');
            $nombrePortada = time() . '_' . $portada->getClientOriginalName();
            $portada->move(public_path('imagenes'), $nombrePortada);
            $data['portada'] = $nombrePortada;
        } else {
            $data['portada'] = null;
        }

        Libro::create($data);
        return redirect()->route('admin.libros.index')->with('success', 'Libro creado correctamente.');
    }

    public function show(Libro $libro)
    {
        $libro->load('genero');
        return view('admin.libros.show', compact('libro'));
    }

    public function edit(Libro $libro)
    {
        $generos = Genero::all();
        return view('admin.libros.edit', compact('libro', 'generos'));
    }

    public function update(LibroRequest $request, Libro $libro)
    {
        $data = $request->validated();
        
        // Guardar imagen en public/imagenes/
        if ($request->hasFile('portada')) {
            // Eliminar imagen anterior
            if ($libro->portada && File::exists(public_path('imagenes/' . $libro->portada))) {
                File::delete(public_path('imagenes/' . $libro->portada));
            }
            
            $portada = $request->file('portada');
            $nombrePortada = time() . '_' . $portada->getClientOriginalName();
            $portada->move(public_path('imagenes'), $nombrePortada);
            $data['portada'] = $nombrePortada;
        }

        if (!isset($data['portada'])) {
            unset($data['portada']);
        }

        $libro->update($data);
        return redirect()->route('admin.libros.index')->with('success', 'Libro actualizado correctamente.');
    }

    public function destroy(Libro $libro)
    {
        // Eliminar imagen
        if ($libro->portada && File::exists(public_path('imagenes/' . $libro->portada))) {
            File::delete(public_path('imagenes/' . $libro->portada));
        }
        
        $libro->delete();
        return redirect()->route('admin.libros.index')->with('success', 'Libro eliminado correctamente.');
    }
}