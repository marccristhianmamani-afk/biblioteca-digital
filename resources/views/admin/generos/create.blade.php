@extends('layouts.admin')

@section('titulo', 'Nuevo Género')

@section('contenido-admin')
    <h1 style="color: var(--marron-oscuro); margin-bottom: 2rem; font-size: 2rem;">
        Crear Nuevo Género
    </h1>
    
    <div class="card" style="max-width: 600px;">
        <form action="{{ route('admin.generos.store') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label class="form-label">Nombre del Género *</label>
                <input type="text" name="nombre" class="form-control" 
                       value="{{ old('nombre') }}" placeholder="Ej: Ciencia Ficción" required>
                @error('nombre')
                    <span style="color: var(--rosa-oscuro); font-size: 0.9rem;">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label class="form-label">Descripción</label>
                <textarea name="descripcion" class="form-control" 
                          placeholder="Describe las características de este género...">{{ old('descripcion') }}</textarea>
                @error('descripcion')
                    <span style="color: var(--rosa-oscuro); font-size: 0.9rem;">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="flex gap-1">
                <a href="{{ route('admin.generos.index') }}" class="btn btn-secondary">← Cancelar</a>
                <button type="submit" class="btn btn-primary">Guardar Género</button>
            </div>
        </form>
    </div>
@endsection