@extends('layouts.admin')

@section('titulo', 'Dashboard - Administrador')

@section('contenido-admin')
    <h1 style="color: var(--marron-oscuro); margin-bottom: 2rem; font-size: 2rem;">
        📊 Panel de Administración
    </h1>
    
    <div class="grid-libros" style="grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));">
        <!-- Card Géneros -->
        <div class="card" style="text-align: center;">
            <div style="font-size: 3rem; margin-bottom: 1rem;">📂</div>
            <h3 style="color: var(--marron-oscuro); margin-bottom: 0.5rem;">Géneros</h3>
            <p style="font-size: 2.5rem; font-weight: 700; color: var(--rosa-oscuro);">{{ $totalGeneros }}</p>
            <a href="{{ route('admin.generos.index') }}" class="btn btn-primary btn-sm" style="margin-top: 1rem;">
                Ver Géneros
            </a>
        </div>
        
        <!-- Card Libros -->
        <div class="card" style="text-align: center;">
            <div style="font-size: 3rem; margin-bottom: 1rem;">📖</div>
            <h3 style="color: var(--marron-oscuro); margin-bottom: 0.5rem;">Libros</h3>
            <p style="font-size: 2.5rem; font-weight: 700; color: var(--rosa-oscuro);">{{ $totalLibros }}</p>
            <a href="{{ route('admin.libros.index') }}" class="btn btn-primary btn-sm" style="margin-top: 1rem;">
                Ver Libros
            </a>
        </div>
        
        <!-- Card Usuarios -->
        <div class="card" style="text-align: center;">
            <div style="font-size: 3rem; margin-bottom: 1rem;">👥</div>
            <h3 style="color: var(--marron-oscuro); margin-bottom: 0.5rem;">Usuarios</h3>
            <p style="font-size: 2.5rem; font-weight: 700; color: var(--rosa-oscuro);">{{ $totalUsuarios }}</p>
            <span class="badge badge-user" style="margin-top: 1rem;">Registrados</span>
        </div>
    </div>
@endsection