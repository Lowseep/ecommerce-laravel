<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
  public function authorize(): bool
  {
    return true;
  }

  public function rules(): array
  {
    return [
      'email' => 'required|string|min:3|max:255',
      'password' => 'required|string|min:6',
    ];
  }

  public function messages(): array
  {
    return [
      'email.required' => 'El correo o usuario es obligatorio.',
      'email.min' => 'El correo o usuario debe tener al menos 3 caracteres.',
      'email.max' => 'El correo o usuario no debe exceder 255 caracteres.',
      'password.required' => 'La contraseña es obligatoria.',
      'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
    ];
  }
}
