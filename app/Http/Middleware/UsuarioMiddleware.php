<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UsuarioMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (auth()->user()->rol !== 'usuario') {
            return redirect()->route('admin.dashboard')->with('error', 'Acceso denegado. Esta función es solo para usuarios.');
        }

        return $next($request);
    }
}