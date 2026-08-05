<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckVendedor
{
  public function handle(Request $request, Closure $next): Response
  {
    if (!Auth::check() || Auth::user()->perfil_id != 2) {
      Auth::logout();
      $request->session()->invalidate();
      $request->session()->regenerateToken();

      return redirect('/login');
    }

    return $next($request);
  }
}
