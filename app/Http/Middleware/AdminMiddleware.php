<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (auth()->user()->rol !== 'admin') {
            return redirect()->route('catalogo')->with('error', 'Acceso denegado. No tienes permisos de administrador.');
        }

        return $next($request);
    }
}