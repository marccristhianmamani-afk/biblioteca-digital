@extends('layouts.admin')

@section('titulo', 'Editar Libro')

@section('contenido-admin')
    <h1 style="color: var(--marron-oscuro); margin-bottom: 2rem; font-size: 2rem;">
        ✏️ Editar: {{ $libro->titulo }}
    </h1>
    
    <div class="card" style="max-width: 700px;">
        <form action="{{ route('admin.libros.update', $libro) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <!-- Portada actual -->
            <div class="form-group" style="text-align: center;">
                <label class="form-label">Portada Actual</label>
                <div>
                    @if($libro->portada_url)
                        <img src="{{ $libro->portada_url }}" alt="{{ $libro->titulo }}" 
                             style="width: 150px; height: 200px; object-fit: cover; border-radius: 12px; border: 3px solid var(--marron-suave);">
                    @else
                        <div style="width: 150px; height: 200px; background: var(--rosa-claro); display: flex; align-items: center; justify-content: center; border-radius: 12px; border: 3px solid var(--marron-suave); margin: 0 auto;">
                            <span style="color: var(--marron-oscuro); font-size: 0.8rem;">Sin portada</span>
                        </div>
                    @endif
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label">Título *</label>
                <input type="text" name="titulo" class="form-control" 
                       value="{{ old('titulo', $libro->titulo) }}" required>
                @error('titulo')
                    <span style="color: var(--rosa-oscuro); font-size: 0.9rem;">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label class="form-label">Autor *</label>
                <input type="text" name="autor" class="form-control" 
                       value="{{ old('autor', $libro->autor) }}" required>
                @error('autor')
                    <span style="color: var(--rosa-oscuro); font-size: 0.9rem;">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label class="form-label">Año *</label>
                <input type="number" name="anio" class="form-control" 
                       value="{{ old('anio', $libro->anio) }}" min="1000" max="{{ date('Y') }}" required>
                @error('anio')
                    <span style="color: var(--rosa-oscuro); font-size: 0.9rem;">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label class="form-label">Precio (S/) *</label>
                <input type="number" name="precio" class="form-control" step="0.01" 
                       value="{{ old('precio', $libro->precio) }}" required>
                @error('precio')
                    <span style="color: var(--rosa-oscuro); font-size: 0.9rem;">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label class="form-label">Stock (unidades) *</label>
                <input type="number" name="stock" class="form-control" 
                       value="{{ old('stock', $libro->stock) }}" min="0" required>
                @error('stock')
                    <span style="color: var(--rosa-oscuro); font-size: 0.9rem;">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label class="form-label">Género *</label>
                <select name="genero_id" class="form-control" required>
                    @foreach($generos as $genero)
                        <option value="{{ $genero->id }}" {{ old('genero_id', $libro->genero_id) == $genero->id ? 'selected' : '' }}>
                            {{ $genero->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('genero_id')
                    <span style="color: var(--rosa-oscuro); font-size: 0.9rem;">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label class="form-label">Nueva Portada (opcional)</label>
                <input type="file" name="portada" class="form-control" accept="image/*">
                <small style="color: var(--texto-secundario);">
                    Sube una nueva imagen para reemplazar la actual. Deja vacío para mantener la actual.
                </small>
                @error('portada')
                    <span style="color: var(--rosa-oscuro); font-size: 0.9rem; display: block;">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="flex gap-1">
                <a href="{{ route('admin.libros.index') }}" class="btn btn-secondary">← Cancelar</a>
                <button type="submit" class="btn btn-primary">💾 Actualizar Libro</button>
            </div>
        </form>
    </div>
@endsection