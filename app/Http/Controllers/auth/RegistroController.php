<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Carrito;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class RegistroController extends Controller
{
  public function index()
  {
    return view('auth.register');
  }

  public function register(RegisterRequest $request)
  {
    $user = User::create([
      'nombres' => $request->nombres,
      'correo' => $request->correo,
      'password' => bcrypt($request->password),
      'nombre_comercio' => $request->nombre_comercio,
      'descripcion' => $request->descripcion,
      'telefono' => $request->telefono,
      'perfil_id' => 2,
      'estado' => 1,
    ]);

    Auth::login($user);

    $this->fusionarCarrito();

    return response()->json(['message' => 'Registro exitoso', 'redirect' => '/'], 200);
  }

  private function fusionarCarrito()
  {
    $sessionCarrito = session('carrito', []);

    foreach ($sessionCarrito as $item) {
      Carrito::create([
        'user_id' => auth()->id(),
        'producto_id' => $item['producto_id'],
        'cantidad' => $item['cantidad'],
      ]);
    }

    session()->forget('carrito');
  }
}
