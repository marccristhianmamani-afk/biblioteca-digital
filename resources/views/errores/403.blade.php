@extends('layouts.principal')

@section('titulo', 'Acceso Denegado')

@section('contenido')
    <div style="min-height: 100vh; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, var(--rosa-muy-suave) 0%, var(--rosa-claro) 100%);">
        <div class="card" style="text-align: center; padding: 3rem; max-width: 500px;">
            <div style="font-size: 5rem; margin-bottom: 1rem;">🚫</div>
            <h1 style="color: var(--rosa-oscuro); font-size: 2rem; margin-bottom: 1rem;">
                Acceso Denegado
            </h1>
            <p style="color: var(--texto-secundario); margin-bottom: 2rem; line-height: 1.8;">
                No tienes permisos para acceder a esta sección del sistema.
            </p>
            <a href="{{ auth()->check() ? (auth()->user()->esAdmin() ? route('admin.dashboard') : route('catalogo')) : route('login') }}" 
               class="btn btn-primary">
                ← Volver al Inicio
            </a>
        </div>
    </div>
@endsection