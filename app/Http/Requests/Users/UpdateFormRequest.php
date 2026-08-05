<?php

namespace App\Http\Requests\Users;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateFormRequest extends FormRequest
{
  public function rules(): array
  {
    $userId = $this->route('id');
    return [
      'nombres' => 'required|string|max:255',
      'correo' => 'required|email|unique:users,correo,' . $userId,
      'password' => 'nullable|string|min:6',
      'dni' => 'required|numeric|digits:8',
      'nombre_comercio' => 'required|string|max:255',
      'descripcion' => 'required|string',
      'telefono' => 'required|digits_between:9,20',
      'facebook' => 'nullable|string|max:255',
      'instagram' => 'nullable|string|max:255',
      'youtube' => 'nullable|string|max:255',
      'pais' => 'required|string|max:100',
      'provincia' => 'required|string|max:100',
      'distrito' => 'required|string|max:100',
      'direccion' => 'required|string',
      'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
    ];
  }

  public function messages(): array
  {
    return [
      'nombres.required' => 'El campo nombres es obligatorio.',
      'correo.required' => 'El campo correo es obligatorio.',
      'correo.email' => 'El campo correo debe ser una dirección de correo válida.',
      'correo.unique' => 'El correo ya está en uso.',
      'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
      'dni.numeric' => 'El DNI debe contener solo números.',
      'dni.digits' => 'El DNI debe tener exactamente 8 dígitos.',
      'nombre_comercio.required' => 'El campo nombre del comercio es obligatorio.',
      'telefono.digits_between' => 'El teléfono debe tener entre 9 y 20 dígitos.',
      'facebook.max' => 'El campo Facebook no puede tener más de 255 caracteres.',
      'instagram.max' => 'El campo Instagram no puede tener más de 255 caracteres.',
      'youtube.max' => 'El campo YouTube no puede tener más de 255 caracteres.',
      'pais.required' => 'El campo país es obligatorio.',
      'provincia.required' => 'El campo provincia es obligatorio.',
      'distrito.required' => 'El campo distrito es obligatorio.',
    ];
  }
}
