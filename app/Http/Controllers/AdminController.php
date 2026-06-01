<?php

namespace App\Http\Controllers;

use App\Models\Genero;
use App\Models\Libro;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalGeneros = Genero::count();
        $totalLibros = Libro::count();
        $totalUsuarios = User::where('rol', 'usuario')->count();
        
        return view('admin.dashboard', compact('totalGeneros', 'totalLibros', 'totalUsuarios'));
    }
}