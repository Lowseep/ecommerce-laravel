<?php

namespace App\Http\Requests\Productos;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductoRequest extends FormRequest
{
  public function rules(): array
  {
    return [
      'categoria_id' => 'required|exists:categorias,id',
      'nombre' => 'required|string|max:255',
      'descripcion' => 'required|string|max:1000',
      'tipo_venta' => 'required|in:estandar,a_tratar',
      'precio' => 'required_if:tipo_venta,estandar|nullable|numeric|min:1',
      'imagen' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
    ];
  }

  public function messages(): array
  {
    return [
      'categoria_id.required' => 'Debe seleccionar una categoría.',
      'categoria_id.exists' => 'La categoría seleccionada no existe.',
      'nombre.required' => 'El nombre del producto es obligatorio.',
      'descripcion.required' => 'La descripción es obligatoria.',
      'descripcion.max' => 'La descripción no puede tener más de 1000 caracteres.',
      'tipo_venta.required' => 'Seleccione un tipo de venta.',
      'tipo_venta.in' => 'El tipo de venta debe ser estándar o a tratar.',
      'precio.required_if' => 'Debe ingresar un precio para el tipo de venta seleccionado.',
      'precio.numeric' => 'El precio debe ser un número.',
      'precio.min' => 'El precio debe ser mayor o igual a 1.',
      'imagen.image' => 'El archivo debe ser una imagen.',
      'imagen.mimes' => 'La imagen debe ser jpeg, png, jpg o webp.',
      'imagen.max' => 'La imagen no debe superar los 2MB.',
    ];
  }
}
