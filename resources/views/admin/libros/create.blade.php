@extends('layouts.admin')

@section('titulo', 'Nuevo Libro')

@section('contenido-admin')
    <h1 style="color: var(--marron-oscuro); margin-bottom: 2rem; font-size: 2rem;">
        ➕ Crear Nuevo Libro
    </h1>
    
    <div class="card" style="max-width: 700px;">
        <form action="{{ route('admin.libros.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="form-group">
                <label class="form-label">Título *</label>
                <input type="text" name="titulo" class="form-control" 
                       value="{{ old('titulo') }}" placeholder="Ej: El Principito" required>
                @error('titulo')
                    <span style="color: var(--rosa-oscuro); font-size: 0.9rem;">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label class="form-label">Autor *</label>
                <input type="text" name="autor" class="form-control" 
                       value="{{ old('autor') }}" placeholder="Ej: Antoine de Saint-Exupéry" required>
                @error('autor')
                    <span style="color: var(--rosa-oscuro); font-size: 0.9rem;">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label class="form-label">Año de Publicación *</label>
                <input type="number" name="anio" class="form-control" 
                       value="{{ old('anio') }}" placeholder="Ej: 1943" min="1000" max="{{ date('Y') }}" required>
                @error('anio')
                    <span style="color: var(--rosa-oscuro); font-size: 0.9rem;">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label class="form-label">Precio (S/) *</label>
                <input type="number" name="precio" class="form-control" step="0.01" 
                       value="{{ old('precio') }}" placeholder="Ej: 25.00" required>
                @error('precio')
                    <span style="color: var(--rosa-oscuro); font-size: 0.9rem;">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label class="form-label">Stock (unidades) *</label>
                <input type="number" name="stock" class="form-control" 
                       value="{{ old('stock', 0) }}" min="0" placeholder="Ej: 10" required>
                @error('stock')
                    <span style="color: var(--rosa-oscuro); font-size: 0.9rem;">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label class="form-label">Género *</label>
                <select name="genero_id" class="form-control" required>
                    <option value="">Selecciona un género</option>
                    @foreach($generos as $genero)
                        <option value="{{ $genero->id }}" {{ old('genero_id') == $genero->id ? 'selected' : '' }}>
                            {{ $genero->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('genero_id')
                    <span style="color: var(--rosa-oscuro); font-size: 0.9rem;">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label class="form-label">Portada (opcional)</label>
                <input type="file" name="portada" class="form-control" accept="image/*">
                <small style="color: var(--texto-secundario);">Formatos: jpg, jpeg, png, gif. Máx: 2MB</small>
                @error('portada')
                    <span style="color: var(--rosa-oscuro); font-size: 0.9rem; display: block;">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="flex gap-1">
                <a href="{{ route('admin.libros.index') }}" class="btn btn-secondary">← Cancelar</a>
                <button type="submit" class="btn btn-primary">💾 Guardar Libro</button>
            </div>
        </form>
    </div>
@endsection