@extends('layouts.admin')

@section('titulo', 'Detalle Género')

@section('contenido-admin')
    <h1 style="color: var(--marron-oscuro); margin-bottom: 2rem; font-size: 2rem;">
        Detalle del Género
    </h1>
    
    <div class="card" style="max-width: 700px;">
        <h2 style="color: var(--rosa-oscuro); font-size: 1.8rem; margin-bottom: 1rem;">
            {{ $genero->nombre }}
        </h2>
        
        <p style="color: var(--texto-secundario); margin-bottom: 1.5rem; line-height: 1.8;">
            {{ $genero->descripcion ?? 'Sin descripción.' }}
        </p>
        
        <div style="background: var(--rosa-muy-suave); padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem;">
            <h4 style="color: var(--marron-oscuro); margin-bottom: 0.5rem;">
                Libros en este género ({{ $genero->libros->count() }})
            </h4>
            @if($genero->libros->count() > 0)
                <ul style="list-style: none; padding: 0;">
                    @foreach($genero->libros as $libro)
                        <li style="padding: 0.5rem 0; border-bottom: 1px solid var(--marron-suave);">
                            <strong>{{ $libro->titulo }}</strong> - {{ $libro->autor }} ({{ $libro->anio }})
                        </li>
                    @endforeach
                </ul>
            @else
                <p style="color: var(--texto-secundario);">No hay libros en este género.</p>
            @endif
        </div>
        
        <div class="flex gap-1">
            <a href="{{ route('admin.generos.index') }}" class="btn btn-secondary">← Volver</a>
            <a href="{{ route('admin.generos.edit', $genero) }}" class="btn btn-primary">Editar</a>
        </div>
    </div>
@endsection