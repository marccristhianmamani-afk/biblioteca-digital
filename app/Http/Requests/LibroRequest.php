<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LibroRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titulo' => 'required|string|min:2|max:200',
            'autor' => 'required|string|min:2|max:150',
            'anio' => 'required|integer|min:1000|max:' . date('Y'),
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',           // ← NUEVO
            'genero_id' => 'required|exists:generos,id',
            'portada' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'titulo.required' => 'El título es obligatorio.',
            'titulo.min' => 'El título debe tener al menos 2 caracteres.',
            'autor.required' => 'El autor es obligatorio.',
            'anio.required' => 'El año es obligatorio.',
            'anio.integer' => 'El año debe ser un número entero.',
            'precio.required' => 'El precio es obligatorio.',
            'precio.numeric' => 'El precio debe ser un número válido.',
            'stock.required' => 'El stock es obligatorio.',           // ← NUEVO
            'stock.integer' => 'El stock debe ser un número entero.', // ← NUEVO
            'stock.min' => 'El stock no puede ser negativo.',         // ← NUEVO
            'genero_id.required' => 'Debes seleccionar un género.',
            'genero_id.exists' => 'El género seleccionado no existe.',
            'portada.image' => 'El archivo debe ser una imagen.',
            'portada.mimes' => 'La imagen debe ser: jpg, jpeg, png o gif.',
            'portada.max' => 'La imagen no debe pesar más de 2MB.',
        ];
    }
}