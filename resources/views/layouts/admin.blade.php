@extends('layouts.principal')

@section('contenido')
    <!-- Navbar Admin -->
    <nav class="navbar">
        <a href="{{ route('admin.dashboard') }}" class="navbar-brand">Biblioteca Digital</a>
        
        <ul class="nav-menu">
            <li><a href="{{ route('admin.dashboard') }}">📊 Dashboard</a></li>
            <li><a href="{{ route('admin.generos.index') }}">📂 Géneros</a></li>
            <li><a href="{{ route('admin.libros.index') }}">📖 Libros</a></li>
            <li><a href="{{ route('perfil') }}">👤 Perfil</a></li>
        </ul>
        
        <div class="nav-user">
            <span>👑 {{ auth()->user()->nombre }}</span>
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn-logout">🚪 Cerrar Sesión</button>
            </form>
        </div>
    </nav>
    
    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">
                ✨ {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-error">
                ⚠️ {{ session('error') }}
            </div>
        @endif
        
        @yield('contenido-admin')
    </div>
@endsection