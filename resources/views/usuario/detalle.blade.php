@extends('layouts.usuario')

@section('titulo', $libro->titulo . ' - Biblioteca Digital')

@section('contenido-usuario')
    <div style="max-width: 900px; margin: 0 auto;">
        <div class="card">
            <div style="display: flex; gap: 2rem; flex-wrap: wrap; align-items: flex-start;">
                <!-- Imagen -->
                <div style="flex: 0 0 300px;">
                    <div style="flex: 0 0 300px;">
                        @if($libro->portada_url)
                            <img src="{{ $libro->portada_url }}" alt="{{ $libro->titulo }}" style="width: 100%; height: 420px; object-fit: cover; border-radius: 16px; box-shadow: 0 8px 25px var(--sombra);">
                        @else
                            <div style="width: 100%; height: 420px; background: var(--rosa-claro); display: flex; align-items: center; justify-content: center; border-radius: 16px; box-shadow: 0 8px 25px var(--sombra);">
                                <span style="color: var(--marron-oscuro); font-size: 1.2rem;">Sin portada</span>
                            </div>
                        @endif
                    </div>
                </div>
                
                <!-- Info -->
                <div style="flex: 1; min-width: 300px;">
                    <span class="badge badge-user" style="margin-bottom: 1rem;">
                        {{ $libro->genero->nombre }}
                    </span>
                    
                    <h1 style="color: var(--rosa-oscuro); font-size: 2rem; margin-bottom: 0.5rem;">
                        {{ $libro->titulo }}
                    </h1>
                    
                    <p style="font-size: 1.2rem; color: var(--texto-secundario); margin-bottom: 1.5rem;">
                        ✍️ {{ $libro->autor }}
                    </p>
                    
                    <div style="background: var(--rosa-muy-suave); padding: 1.5rem; border-radius: 12px; margin-bottom: 1.5rem;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.8rem;">
                            <span style="color: var(--texto-secundario);">📅 Año de publicación:</span>
                            <strong>{{ $libro->anio }}</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="color: var(--texto-secundario);">💰 Precio:</span>
                            <span style="font-size: 1.8rem; font-weight: 700; color: var(--rosa-oscuro);">
                                S/ {{ number_format($libro->precio, 2) }}
                            </span>
                        </div>
                    </div>
                    
                    <div style="display: flex; gap: 1rem;">
                        <a href="{{ route('catalogo') }}" class="btn btn-secondary">
                            ← Volver al Catálogo
                        </a>
                        <form action="{{ route('carrito.agregar', $libro) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary" style="padding: 0.7rem 2rem;">
                                🛒 Agregar al Carrito
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection