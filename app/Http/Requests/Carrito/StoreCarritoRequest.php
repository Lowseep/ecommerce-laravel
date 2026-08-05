<?php

namespace App\Http\Requests\Carrito;

use Illuminate\Foundation\Http\FormRequest;

class StoreCarritoRequest extends FormRequest
{
  public function rules(): array
  {
    return [
      'producto_id' => 'required|exists:productos,id',
      'cantidad' => 'required|integer|min:1',
    ];
  }

  public function messages(): array
  {
    return [
      'producto_id.required' => 'Debes seleccionar un producto.',
      'producto_id.exists' => 'El producto seleccionado no existe.',
      'cantidad.required' => 'La cantidad es obligatoria.',
      'cantidad.integer' => 'La cantidad debe ser un número entero.',
      'cantidad.min' => 'La cantidad mínima es 1.',
    ];
  }
}
