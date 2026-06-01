<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    use HasFactory;

    protected $fillable = ['titulo', 'autor', 'anio', 'precio', 'stock', 'portada', 'genero_id'];

    public function genero()
    {
        return $this->belongsTo(Genero::class);
    }

    public function carritos()
    {
        return $this->hasMany(Carrito::class);
    }

    public function getPortadaUrlAttribute()
    {
        // Buscar en public/imagenes/ (SIN subcarpeta libros)
        if ($this->portada) {
            $ruta = public_path('imagenes/' . $this->portada);
            if (file_exists($ruta)) {
                return asset('imagenes/' . $this->portada);
            }
        }
        return null;
    }
}