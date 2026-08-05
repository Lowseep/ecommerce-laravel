<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Producto;

class CatalogoController extends Controller
{
  public function index()
  {
    $search = request('search');
    $categoriaId = request('categoria_id');
    $tipoVenta = request('tipo_venta');
    $categorias = Categoria::all();

    $productos = Producto::with(['user', 'categoria'])
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->where('nombre', 'like', "%{$search}%")
            ->orWhereHas('user', function ($q) use ($search) {
              $q->where('nombre_comercio', 'like', "%{$search}%");
            });
        });
      })
      ->when($categoriaId, function ($query, $categoriaId) {
        return $query->where('categoria_id', $categoriaId);
      })
      ->when($tipoVenta, function ($query, $tipoVenta) {
        return $query->where('tipo_venta', $tipoVenta);
      })
      ->paginate(4)
      ->appends(request()->query());

    return view('web.producto.catalogo', compact('productos', 'categorias'));
  }

  public function show($id)
  {
    $producto = Producto::with(['user', 'categoria'])->findOrFail($id);
    return view('web.producto.show', compact('producto'));
  }
}
