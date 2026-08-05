<?php

namespace App\Http\Requests\Categorias;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoriaRequest extends FormRequest
{
  public function rules(): array
  {
    return [
      'nombre' => 'required|string|max:255|regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u',
      'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ];
  }

  public function messages(): array
  {
    return [
      'nombre.required' => 'El campo nombre es obligatorio.',
      'nombre.regex' => 'El campo nombre solo puede contener letras y espacios.',
      'nombre.max' => 'El campo nombre no puede tener más de 255 caracteres.',
      'imagen.image' => 'El archivo debe ser una imagen.',
      'imagen.mimes' => 'La imagen debe ser jpg, jpeg, png o webp.',
      'imagen.max' => 'La imagen no puede superar los 2MB.',
    ];
  }
}
