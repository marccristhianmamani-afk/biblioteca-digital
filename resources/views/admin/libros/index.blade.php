@extends('layouts.admin')

@section('titulo', 'Libros - Administrador')

@section('contenido-admin')
    <div class="flex justify-between items-center mb-2">
        <h1 style="color: var(--marron-oscuro); font-size: 2rem;">📖 Catálogo de Libros</h1>
        <a href="{{ route('admin.libros.create') }}" class="btn btn-primary">
            ➕ Nuevo Libro
        </a>
    </div>
    
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Portada</th>
                    <th>Título</th>
                    <th>Autor</th>
                    <th>Género</th>
                    <th>Año</th>
                    <th>Precio</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($libros as $libro)
                    <tr>
                        <td>
                            @if($libro->portada_url)
                                <img src="{{ $libro->portada_url }}" alt="{{ $libro->titulo }}" class="img-thumbnail" style="width: 80px; height: 100px; object-fit: cover;">
                            @else
                                <div style="width: 80px; height: 100px; background: var(--rosa-claro); display: flex; align-items: center; justify-content: center; border-radius: 8px; border: 2px solid var(--marron-suave);">
                                    <span style="font-size: 0.7rem; color: var(--marron-oscuro);">Sin imagen</span>
                                </div>
                            @endif
                        </td>
                        <td><strong>{{ $libro->titulo }}</strong></td>
                        <td>{{ $libro->autor }}</td>
                        <td>
                            <span class="badge badge-user">{{ $libro->genero->nombre }}</span>
                        </td>
                        <td>{{ $libro->anio }}</td>
                        <td style="font-weight: 700; color: var(--rosa-oscuro);">
                            S/ {{ number_format($libro->precio, 2) }}
                        </td>
                        <td>
                            <div class="flex gap-1">
                                <a href="{{ route('admin.libros.show', $libro) }}" class="btn btn-secondary btn-sm">
                                    👁️
                                </a>
                                <a href="{{ route('admin.libros.edit', $libro) }}" class="btn btn-primary btn-sm">
                                    ✏️
                                </a>
                                <form action="{{ route('admin.libros.destroy', $libro) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" 
                                            onclick="return confirmarEliminar('¿Eliminar {{ $libro->titulo }}?')">
                                        🗑️
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center" style="padding: 2rem; color: var(--texto-secundario);">
                            No hay libros registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection