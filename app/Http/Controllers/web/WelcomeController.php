<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Categoria;

class WelcomeController extends Controller
{
  public function index()
  {
    $categorias = Categoria::all();
    return view('web.welcome', compact('categorias'));
  }
}
