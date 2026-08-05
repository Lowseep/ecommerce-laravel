<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Producto;
use App\Http\Requests\Productos\UpdateProductoRequest;
use Illuminate\Support\Facades\Storage;

class ProductoController extends Controller
{
  public function index()
  {
    $search = request('search');
    $productos = Producto::with(['user', 'categoria'])
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->where('nombre', 'like', "%{$search}%")
            ->orWhereHas('user', function ($q) use ($search) {
              $q->where('nombre_comercio', 'like', "%{$search}%");
            });
        });
      })
      ->paginate(5);

    return view('admin.producto.index', compact('productos'));
  }

  public function show($id)
  {
    $producto = Producto::with(['user', 'categoria'])->findOrFail($id);
    return view('admin.producto.show', compact('producto'));
  }

  public function edit($id)
  {
    $producto = Producto::findOrFail($id);
    $categorias = Categoria::all();
    return view('admin.producto.edit', compact('producto', 'categorias'));
  }

  public function update(UpdateProductoRequest $request, $id)
  {
    $data = $request->validated();
    $producto = Producto::findOrFail($id);
    $producto->categoria_id = $data['categoria_id'];
    $producto->nombre = $data['nombre'];
    $producto->descripcion = $data['descripcion'];
    $producto->tipo_venta = $data['tipo_venta'];
    $producto->precio = $data['tipo_venta'] === 'estandar' ? ($data['precio'] ?? null) : null;

    if ($request->hasFile('imagen')) {
      if ($producto->imagen && Storage::disk('public')->exists($producto->imagen)) {
        Storage::disk('public')->delete($producto->imagen);
      }
      $producto->imagen = $request->file('imagen')->store('productos', 'public');
    }

    $producto->save();

    return response()->json(['message' => 'Producto actualizado correctamente.', 'redirect' => route('productos.index')], 200);
  }

  public function destroy($id)
  {
    $producto = Producto::findOrFail($id);

    if ($producto->imagen && Storage::disk('public')->exists($producto->imagen)) {
      Storage::disk('public')->delete($producto->imagen);
    }

    $producto->delete();

    return response()->json(['message' => 'Producto eliminado correctamente.'], 200);
  }
}
