@extends('layouts.admin')

@section('titulo', 'Géneros - Administrador')

@section('contenido-admin')
    <div class="flex justify-between items-center mb-2">
        <h1 style="color: var(--marron-oscuro); font-size: 2rem;">Géneros Literarios</h1>
        <a href="{{ route('admin.generos.create') }}" class="btn btn-primary">
            Nuevo Género
        </a>
    </div>
    
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Libros</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($generos as $genero)
                    <tr>
                        <td>{{ $genero->id }}</td>
                        <td><strong>{{ $genero->nombre }}</strong></td>
                        <td>{{ Str::limit($genero->descripcion, 60) }}</td>
                        <td>
                            <span class="badge badge-user">{{ $genero->libros_count }} libros</span>
                        </td>
                        <td>
                            <div class="flex gap-1">
                                <a href="{{ route('admin.generos.show', $genero) }}" class="btn btn-secondary btn-sm">
                                    Ver
                                </a>
                                <a href="{{ route('admin.generos.edit', $genero) }}" class="btn btn-primary btn-sm">
                                    Editar
                                </a>
                                <form action="{{ route('admin.generos.destroy', $genero) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" 
                                            onclick="return confirmarEliminar('¿Eliminar el género {{ $genero->nombre }}?')">
                                        Eliminar
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center" style="padding: 2rem; color: var(--texto-secundario);">
                            No hay géneros registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection