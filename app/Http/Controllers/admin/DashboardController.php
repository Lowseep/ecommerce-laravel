<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Producto;
use App\Models\User;

class DashboardController extends Controller
{
  public function index()
  {
    $emprendimientos = User::where('perfil_id', 2)->count();
    $categorias = Categoria::count();
    $productos = Producto::count();

    return view('admin.dashboard', compact('emprendimientos', 'categorias', 'productos'));
  }
}
