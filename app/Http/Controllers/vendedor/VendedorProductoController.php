<?php

namespace App\Http\Controllers\vendedor;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Producto;
use App\Http\Requests\Productos\StoreProductoRequest;
use App\Http\Requests\Productos\UpdateProductoRequest;
use Illuminate\Support\Facades\Storage;

class VendedorProductoController extends Controller
{
  public function index()
  {
    $search = request('search');
    $productos = Producto::with('categoria')
      ->where('user_id', request()->user()->id)
      ->when($search, function ($query, $search) {
        return $query->where('nombre', 'like', "%{$search}%");
      })
      ->paginate(5);

    return view('vendedor.productos.index', compact('productos'));
  }

  public function create()
  {
    $categorias = Categoria::all();
    return view('vendedor.productos.create', compact('categorias'));
  }

  public function store(StoreProductoRequest $request)
  {
    $data = $request->validated();
    $producto = new Producto();
    $producto->user_id = request()->user()->id;
    $producto->categoria_id = $data['categoria_id'];
    $producto->nombre = $data['nombre'];
    $producto->descripcion = $data['descripcion'];
    $producto->tipo_venta = $data['tipo_venta'];
    $producto->precio = $data['tipo_venta'] === 'estandar' ? ($data['precio'] ?? null) : null;

    if ($request->hasFile('imagen')) {
      $producto->imagen = $request->file('imagen')->store('productos', 'public');
    }

    $producto->save();

    return response()->json(['message' => 'Producto creado correctamente.', 'redirect' => route('vendedor.productos.index')], 200);
  }

  public function edit(int $id)
  {
    $producto = Producto::where('user_id', request()->user()->id)->findOrFail($id);
    $categorias = Categoria::all();
    return view('vendedor.productos.edit', compact('producto', 'categorias'));
  }

  public function update(UpdateProductoRequest $request, int $id)
  {
    $data = $request->validated();
    $producto = Producto::where('user_id', request()->user()->id)->findOrFail($id);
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

    return response()->json(['message' => 'Producto actualizado correctamente.', 'redirect' => route('vendedor.productos.index')], 200);
  }

  public function destroy(int $id)
  {
    $producto = Producto::where('user_id', request()->user()->id)->findOrFail($id);

    if ($producto->imagen && Storage::disk('public')->exists($producto->imagen)) {
      Storage::disk('public')->delete($producto->imagen);
    }

    $producto->delete();

    return response()->json(['message' => 'Producto eliminado correctamente.'], 200);
  }
}
