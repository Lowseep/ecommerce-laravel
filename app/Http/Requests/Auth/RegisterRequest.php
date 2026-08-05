<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
  public function authorize(): bool
  {
    return true;
  }

  public function rules(): array
  {
    return [
      'nombre_comercio' => 'required|string|max:255|min:3',
      'descripcion' => 'required|string|min:10|max:500',
      'nombres' => 'required|string|max:255|min:3|regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u',
      'telefono' => 'required|digits_between:9,20',
      'correo' => 'required|email|unique:users,correo',
      'password' => 'required|string|min:6|confirmed',
    ];
  }

  public function messages(): array
  {
    return [
      'nombre_comercio.required' => 'El nombre del comercio es obligatorio.',
      'nombre_comercio.min' => 'El nombre del comercio debe tener al menos 3 caracteres.',
      'nombre_comercio.max' => 'El nombre del comercio no debe exceder 255 caracteres.',
      'nombre_comercio.regex' => 'El nombre del comercio solo puede contener letras.',
      'descripcion.required' => 'La descripción del comercio es obligatoria.',
      'descripcion.min' => 'La descripción debe tener al menos 10 caracteres.',
      'descripcion.max' => 'La descripción no debe exceder 500 caracteres.',
      'nombres.required' => 'Los nombres y apellidos son obligatorios.',
      'nombres.min' => 'Los nombres deben tener al menos 3 caracteres.',
      'nombres.max' => 'Los nombres no deben exceder 255 caracteres.',
      'nombres.regex' => 'Los nombres solo pueden contener letras.',
      'telefono.required' => 'El teléfono es obligatorio.',
      'telefono.digits_between' => 'El teléfono debe tener entre 9 y 20 dígitos.',
      'correo.required' => 'El correo electrónico es obligatorio.',
      'correo.email' => 'Ingresa un correo electrónico válido.',
      'correo.unique' => 'Este correo ya está registrado.',
      'correo.regex' => 'Ingresa un correo electrónico válido.',
      'password.required' => 'La contraseña es obligatoria.',
      'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
      'password.confirmed' => 'Las contraseñas no coinciden.',
    ];
  }
}
