<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Carrito;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
  public function index()
  {
    return view('auth.login');
  }

  public function login(LoginRequest $request)
  {
    $input = $request->input('email');
    $password = $request->input('password');

    $campo = filter_var($input, FILTER_VALIDATE_EMAIL) ? 'correo' : 'nombres';

    $credenciales = [
      $campo => $input,
      'password' => $password
    ];

    if (Auth::attempt($credenciales)) {
      if (Auth::user()->estado == 2) {
        Auth::logout();

        return response()->json(['message' => 'Tu cuenta está deshabilitada'], 403);
      }

      $this->fusionarCarrito();

      if (Auth::user()->perfil_id == 2) {
        return response()->json(['message' => 'Inicio de sesión exitoso', 'redirect' => '/mis-productos'], 200);
      }

      return response()->json(['message' => 'Inicio de sesión exitoso', 'redirect' => '/'], 200);
    }

    return response()->json(['message' => 'Credenciales incorrectas'], 401);
  }

  public function logout(Request $request)
  {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');
  }

  private function fusionarCarrito()
  {
    $sessionCarrito = session('carrito', []);

    foreach ($sessionCarrito as $item) {
      $existe = Carrito::where('user_id', auth()->id())
        ->where('producto_id', $item['producto_id'])
        ->first();

      if ($existe) {
        $existe->increment('cantidad', $item['cantidad']);
      } else {
        Carrito::create([
          'user_id' => auth()->id(),
          'producto_id' => $item['producto_id'],
          'cantidad' => $item['cantidad'],
        ]);
      }
    }

    session()->forget('carrito');
  }
}
