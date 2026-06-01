@extends('layouts.principal')

@section('contenido')
    <!-- Navbar Usuario -->
    <nav class="navbar">
        <a href="{{ route('catalogo') }}" class="navbar-brand">Biblioteca Digital</a>
        
        <ul class="nav-menu">
            <li><a href="{{ route('catalogo') }}">📚 Catálogo</a></li>
            <li>
                <a href="{{ route('carrito') }}">
                    🛒 Carrito
                    @php
                        $cantidadCarrito = \App\Models\Carrito::where('user_id', auth()->id())->sum('cantidad');
                    @endphp
                    @if($cantidadCarrito > 0)
                        <span class="badge badge-admin">{{ $cantidadCarrito }}</span>
                    @endif
                </a>
            </li>
            <li><a href="{{ route('perfil') }}">👤 Perfil</a></li>
        </ul>
        
        <div class="nav-user">
            <span>📖 {{ auth()->user()->nombre }}</span>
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
        
        @yield('contenido-usuario')
    </div>
@endsection