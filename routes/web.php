<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\GeneroController;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\PerfilController;

// ============================================
// RUTA RAÍZ → Redirigir al login
// ============================================
Route::get('/', function () {
    return redirect()->route('login');
});

// ============================================
// RUTAS PÚBLICAS (Login)
// ============================================
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// ============================================
// RUTAS PROTEGIDAS (Requieren autenticación)
// ============================================
Route::middleware(['autenticar'])->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ========================================
    // RUTAS ADMINISTRADOR
    // ========================================
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        
        // Dashboard
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        
        // CRUD Géneros
        Route::resource('generos', GeneroController::class);
        
        // CRUD Libros
        Route::resource('libros', LibroController::class);
    });

    // ========================================
    // RUTAS USUARIO NORMAL
    // ========================================
    Route::middleware(['usuario'])->group(function () {
    
    // Catálogo
        Route::get('/catalogo', [CatalogoController::class, 'index'])->name('catalogo');
        Route::get('/catalogo/{libro}', [CatalogoController::class, 'show'])->name('catalogo.show');
        
        // Carrito
        Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito');
        Route::post('/carrito/agregar/{libro}', [CarritoController::class, 'agregar'])->name('carrito.agregar');
        Route::delete('/carrito/eliminar/{item}', [CarritoController::class, 'eliminar'])->name('carrito.eliminar');
        Route::delete('/carrito/vaciar', [CarritoController::class, 'vaciar'])->name('carrito.vaciar');
    });

    // ========================================
    // RUTAS COMUNES (Admin y Usuario)
    // ========================================
    Route::get('/perfil', [PerfilController::class, 'edit'])->name('perfil');
    Route::put('/perfil/nombre', [PerfilController::class, 'updateNombre'])->name('perfil.nombre');
    Route::put('/perfil/password', [PerfilController::class, 'updatePassword'])->name('perfil.password');
});