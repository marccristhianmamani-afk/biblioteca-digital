@extends('layouts.admin')

@section('titulo', 'Detalle Libro')

@section('contenido-admin')
    <h1 style="color: var(--marron-oscuro); margin-bottom: 2rem; font-size: 2rem;">
        👁️ Detalle del Libro
    </h1>
    
    <div class="card" style="max-width: 800px;">
        <div style="display: flex; gap: 2rem; flex-wrap: wrap;">
            <!-- Imagen -->
            <div style="flex: 0 0 250px;">
                @if($libro->portada_url)
                    <img src="{{ $libro->portada_url }}" alt="{{ $libro->titulo }}" style="width: 100%; height: 350px; object-fit: cover; border-radius: 16px; box-shadow: 0 8px 25px var(--sombra);">
                @else
                    <div style="width: 100%; height: 350px; background: var(--rosa-claro); display: flex; align-items: center; justify-content: center; border-radius: 16px; box-shadow: 0 8px 25px var(--sombra);">
                        <span style="color: var(--marron-oscuro);">Sin portada</span>
                    </div>
                @endif
            </div>
            
            <!-- Info -->
            <div style="flex: 1; min-width: 300px;">
                <h2 style="color: var(--rosa-oscuro); font-size: 1.8rem; margin-bottom: 0.5rem;">
                    {{ $libro->titulo }}
                </h2>
                
                <p style="font-size: 1.1rem; color: var(--texto-secundario); margin-bottom: 1rem;">
                    ✍️ {{ $libro->autor }}
                </p>
                
                <div style="background: var(--rosa-muy-suave); padding: 1rem; border-radius: 12px; margin-bottom: 1rem;">
                    <p style="margin-bottom: 0.5rem;">
                        <strong>📂 Género:</strong> 
                        <span class="badge badge-user">{{ $libro->genero->nombre }}</span>
                    </p>
                    <p style="margin-bottom: 0.5rem;">
                        <strong>📅 Año:</strong> {{ $libro->anio }}
                    </p>
                    <p style="margin-bottom: 0;">
                        <strong>💰 Precio:</strong> 
                        <span style="font-size: 1.3rem; font-weight: 700; color: var(--rosa-oscuro);">
                            S/ {{ number_format($libro->precio, 2) }}
                        </span>
                    </p>
                </div>
                
                <div class="flex gap-1" style="margin-top: 1.5rem;">
                    <a href="{{ route('admin.libros.index') }}" class="btn btn-secondary">← Volver</a>
                    <a href="{{ route('admin.libros.edit', $libro) }}" class="btn btn-primary">✏️ Editar</a>
                </div>
            </div>
        </div>
    </div>
@endsection