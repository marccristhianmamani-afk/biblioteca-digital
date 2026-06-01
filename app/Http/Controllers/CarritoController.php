<?php

namespace App\Http\Controllers;

use App\Models\Carrito;
use App\Models\Libro;
use Illuminate\Http\Request;

class CarritoController extends Controller
{
    public function index()
    {
        $carrito = Carrito::with('libro')
            ->where('user_id', auth()->id())
            ->get();
        
        $total = $carrito->sum('subtotal');
        
        return view('usuario.carrito', compact('carrito', 'total'));
    }

    public function agregar(Request $request, Libro $libro)
    {
        $carritoExistente = Carrito::where('user_id', auth()->id())
            ->where('libro_id', $libro->id)
            ->first();

        if ($carritoExistente) {
            $carritoExistente->cantidad++;
            $carritoExistente->save();
        } else {
            Carrito::create([
                'user_id' => auth()->id(),
                'libro_id' => $libro->id,
                'cantidad' => 1,
            ]);
        }

        return back()->with('success', 'Libro agregado al carrito.');
    }

    public function eliminar(Carrito $item)
    {
        // Verificar que el item pertenece al usuario actual
        if ($item->user_id !== auth()->id()) {
            return back()->with('error', 'Acceso no autorizado.');
        }

        $item->delete();
        return back()->with('success', 'Ítem eliminado del carrito.');
    }

    public function vaciar()
    {
        Carrito::where('user_id', auth()->id())->delete();
        return back()->with('success', 'Carrito vaciado correctamente.');
    }
}