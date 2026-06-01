@extends('layouts.usuario')

@section('titulo', 'Mi Carrito')

@section('contenido-usuario')
    <h1 style="color: var(--marron-oscuro); margin-bottom: 2rem; font-size: 2rem;">
        🛒 Mi Carrito de Compras
    </h1>
    
    @if($carrito->count() > 0)
        @foreach($carrito as $item)
            <div class="carrito-item">
                @if($item->libro->portada_url)
                    <img src="{{ $item->libro->portada_url }}" alt="{{ $item->libro->titulo }}" style="width: 80px; height: 110px; object-fit: cover; border-radius: 8px; border: 2px solid var(--marron-suave);">
                @else
                    <div style="width: 80px; height: 110px; background: var(--rosa-claro); display: flex; align-items: center; justify-content: center; border-radius: 8px; border: 2px solid var(--marron-suave);">
                        <span style="font-size: 0.6rem; color: var(--marron-oscuro);">Sin imagen</span>
                    </div>
                @endif
                
                <div class="carrito-info">
                    <h3 style="color: var(--marron-oscuro); margin-bottom: 0.3rem;">
                        {{ $item->libro->titulo }}
                    </h3>
                    <p style="color: var(--texto-secundario); font-size: 0.9rem; margin-bottom: 0.3rem;">
                        ✍️ {{ $item->libro->autor }}
                    </p>
                    <p style="color: var(--rosa-oscuro); font-weight: 600;">
                        S/ {{ number_format($item->libro->precio, 2) }} c/u
                    </p>
                </div>
                
                <div style="text-align: center;">
                    <span class="carrito-cantidad">Cantidad: {{ $item->cantidad }}</span>
                    <p style="margin-top: 0.5rem; font-weight: 700; color: var(--marron-oscuro);">
                        Subtotal: S/ {{ number_format($item->subtotal, 2) }}
                    </p>
                </div>
                
                <form action="{{ route('carrito.eliminar', $item) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" 
                            onclick="return confirmarEliminar('¿Eliminar este ítem del carrito?')">
                        🗑️ Eliminar
                    </button>
                </form>
            </div>
        @endforeach
        
        <!-- Total -->
        <div class="carrito-total">
            <div class="flex justify-between items-center" style="margin-bottom: 1rem;">
                <span style="font-size: 1.2rem; color: var(--marron-oscuro);">
                    Total de ítems: {{ $carrito->sum('cantidad') }}
                </span>
                <h3>
                    Total: S/ {{ number_format($total, 2) }}
                </h3>
            </div>
            
            <div class="flex gap-1 justify-between">
                <form action="{{ route('carrito.vaciar') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" 
                            onclick="return confirmarEliminar('¿Vaciar todo el carrito?')">
                        🗑️ Vaciar Carrito
                    </button>
                </form>
                
                <a href="{{ route('catalogo') }}" class="btn btn-secondary">
                    ← Seguir Comprando
                </a>
            </div>
        </div>
    @else
        <div class="card" style="text-align: center; padding: 3rem;">
            <div style="font-size: 4rem; margin-bottom: 1rem;">🛒</div>
            <h2 style="color: var(--marron-oscuro); margin-bottom: 1rem;">Tu carrito está vacío</h2>
            <p style="color: var(--texto-secundario); margin-bottom: 1.5rem;">
                Explora nuestro catálogo y agrega tus libros favoritos.
            </p>
            <a href="{{ route('catalogo') }}" class="btn btn-primary">
                📚 Ir al Catálogo
            </a>
        </div>
    @endif
@endsection