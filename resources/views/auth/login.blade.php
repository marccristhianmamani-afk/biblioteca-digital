@extends('layouts.principal')

@section('titulo', 'Iniciar Sesión - Biblioteca Digital')

@section('contenido')
    <div class="login-container">
        <div class="login-card">
            <div class="login-icon">📚</div>
            <h1>Biblioteca Digital</h1>
            <p>Ingresa tus credenciales para continuar</p>
            
            @if($errors->any())
                <div class="alert alert-error">
                    ⚠️ {{ $errors->first() }}
                </div>
            @endif
            
            <form action="{{ route('login.post') }}" method="POST">
                @csrf  {{-- ESTO ES IMPORTANTE --}}
                
                <div class="form-group">
                    <label class="form-label">📧 Correo Electrónico</label>
                    <input type="email" name="email" class="form-control" 
                           placeholder="tu@email.com" value="{{ old('email') }}" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">🔒 Contraseña</label>
                    <input type="password" name="password" class="form-control" 
                           placeholder="••••••••" required>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem;">
                    ✨ Iniciar Sesión
                </button>
            </form>
            
            <div class="mt-2" style="color: var(--texto-secundario); font-size: 0.9rem;">
                <p>👑 Admin: <strong>admin@biblioteca.com</strong> / <strong>admin12345</strong></p>
                <p>📖 Usuario: <strong>usuario@biblioteca.com</strong> / <strong>usuario123</strong></p>
            </div>
        </div>
    </div>
@endsection