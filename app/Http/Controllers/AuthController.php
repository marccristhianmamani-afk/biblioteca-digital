<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Mostrar formulario de login
    public function loginForm()
    {
        if (auth()->check()) {
            return auth()->user()->esAdmin() 
                ? redirect()->route('admin.dashboard') 
                : redirect()->route('catalogo');
        }
        return view('auth.login');
    }

    // Procesar login
    public function login(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            $user = auth()->user();
            
            if ($user->esAdmin()) {
                return redirect()->route('admin.dashboard')->with('success', '¡Bienvenido Administrador!');
            }
            
            return redirect()->route('catalogo')->with('success', '¡Bienvenido ' . $user->nombre . '!');
        }

        return back()->withErrors([
            'email' => 'Las credenciales no coinciden con nuestros registros.',
        ])->withInput();
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Sesión cerrada correctamente.');
    }
}