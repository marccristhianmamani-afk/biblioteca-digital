@extends('layouts.usuario')

@section('titulo', 'Catálogo de Libros')

@section('contenido-usuario')
    <h1 style="color: var(--marron-oscuro); margin-bottom: 2rem; font-size: 2rem; text-align: center;">
        📚 Nuestro Catálogo
    </h1>
    
    <div class="grid-libros">
        @forelse($libros as $libro)
            <div class="libro-card">
                @if($libro->portada_url)
                    <img src="{{ $libro->portada_url }}" alt="{{ $libro->titulo }}" class="img-catalogo">
                @else
                    <div style="width: 100%; height: 250px; background: var(--rosa-claro); display: flex; align-items: center; justify-content: center; border-radius: 12px 12px 0 0;">
                        <span style="color: var(--marron-oscuro);">Sin portada</span>
                    </div>
                @endif
                
                <div class="libro-card-body">
                    <h3 class="libro-titulo">{{ $libro->titulo }}</h3>
                    <p class="libro-autor">✍️ {{ $libro->autor }}</p>
                    <span class="badge badge-user" style="margin-bottom: 0.5rem; display: inline-block;">
                        {{ $libro->genero->nombre }}
                    </span>
                    <p class="libro-precio">S/ {{ number_format($libro->precio, 2) }}</p>
                    
                    <div style="display: flex; gap: 0.5rem;">
                        <a href="{{ route('catalogo.show', $libro) }}" class="btn btn-secondary btn-sm" style="flex: 1; text-align: center;">
                            👁️ Ver
                        </a>
                        <form action="{{ route('carrito.agregar', $libro) }}" method="POST" style="flex: 1;">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm" style="width: 100%;">
                                🛒 Agregar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 3rem;">
                <p style="font-size: 1.5rem; color: var(--texto-secundario);">
                    📭 No hay libros disponibles en este momento.
                </p>
            </div>
        @endforelse
    </div>
@endsection