@extends('layouts.principal')

@section('titulo', 'Mi Perfil')

@section('contenido')
    <!-- Navbar según rol -->
    <nav class="navbar">
        <a href="{{ auth()->user()->esAdmin() ? route('admin.dashboard') : route('catalogo') }}" class="navbar-brand">
            Biblioteca Digital
        </a>
        
        <ul class="nav-menu">
            @if(auth()->user()->esAdmin())
                <li><a href="{{ route('admin.dashboard') }}">📊 Dashboard</a></li>
                <li><a href="{{ route('admin.generos.index') }}">📂 Géneros</a></li>
                <li><a href="{{ route('admin.libros.index') }}">📖 Libros</a></li>
            @else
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
            @endif
            <li><a href="{{ route('perfil') }}">👤 Perfil</a></li>
        </ul>
        
        <div class="nav-user">
            <span>{{ auth()->user()->esAdmin() ? '👑' : '📖' }} {{ auth()->user()->nombre }}</span>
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
        
        <h1 style="color: var(--marron-oscuro); margin-bottom: 2rem; font-size: 2rem;">
            👤 Mi Perfil
        </h1>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2rem;">
            <!-- Card: Editar Nombre -->
            <div class="card">
                <h3 style="color: var(--rosa-oscuro); margin-bottom: 1.5rem; font-size: 1.3rem;">
                    ✏️ Editar Nombre
                </h3>
                
                <form action="{{ route('perfil.nombre') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group">
                        <label class="form-label">Nombre completo *</label>
                        <input type="text" name="nombre" class="form-control" 
                               value="{{ old('nombre', auth()->user()->nombre) }}" required>
                        @error('nombre')
                            <span style="color: var(--rosa-oscuro); font-size: 0.9rem;">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Correo electrónico</label>
                        <input type="email" class="form-control" value="{{ auth()->user()->email }}" disabled 
                               style="background: var(--marron-suave); opacity: 0.7;">
                        <small style="color: var(--texto-secundario);">El correo no se puede modificar.</small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        💾 Actualizar Nombre
                    </button>
                </form>
            </div>
            
            <!-- Card: Cambiar Contraseña -->
            <div class="card">
                <h3 style="color: var(--rosa-oscuro); margin-bottom: 1.5rem; font-size: 1.3rem;">
                    🔒 Cambiar Contraseña
                </h3>
                
                <form action="{{ route('perfil.password') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group">
                        <label class="form-label">Contraseña actual *</label>
                        <input type="password" name="password_actual" class="form-control" 
                               placeholder="••••••••" required>
                        @error('password_actual')
                            <span style="color: var(--rosa-oscuro); font-size: 0.9rem;">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Nueva contraseña *</label>
                        <input type="password" name="password_nueva" class="form-control" 
                               placeholder="Mínimo 8 caracteres" required>
                        @error('password_nueva')
                            <span style="color: var(--rosa-oscuro); font-size: 0.9rem;">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Confirmar nueva contraseña *</label>
                        <input type="password" name="password_nueva_confirmation" class="form-control" 
                               placeholder="Repite la contraseña" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        🔐 Cambiar Contraseña
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Info del usuario -->
        <div class="card mt-2" style="text-align: center;">
            <h3 style="color: var(--marron-oscuro); margin-bottom: 1rem;">Información de la Cuenta</h3>
            <p>
                <span class="badge {{ auth()->user()->esAdmin() ? 'badge-admin' : 'badge-user' }}">
                    {{ auth()->user()->esAdmin() ? '👑 Administrador' : '📖 Usuario Registrado' }}
                </span>
            </p>
            <p style="color: var(--texto-secundario); margin-top: 0.5rem;">
                Miembro desde: {{ auth()->user()->created_at->format('d/m/Y') }}
            </p>
        </div>
    </div>
@endsection