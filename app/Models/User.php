<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = ['nombre', 'email', 'password', 'rol'];

    protected $hidden = ['password'];

    public function carrito()
    {
        return $this->hasMany(Carrito::class);
    }

    public function esAdmin()
    {
        return $this->rol === 'admin';
    }

    public function esUsuario()
    {
        return $this->rol === 'usuario';
    }
}