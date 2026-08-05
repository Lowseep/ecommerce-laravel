<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Categorias\StoreCategoriaRequest;
use App\Http\Requests\Categorias\UpdateCategoriaRequest;
use App\Models\Categoria;
use Illuminate\Support\Facades\Storage;

class CategoriaController extends Controller
{
  public function index()
  {
    $search = request('search');
    $categorias = Categoria::when($search, function ($query, $search) {
        return $query->where('nombre', 'like', "%{$search}%");
      })
      ->paginate(5);

    return view('admin.categoria.index', compact('categorias'));
  }

  public function create()
  {
    return view('admin.categoria.create');
  }

  public function store(StoreCategoriaRequest $request)
  {
    $data = $request->validated();
    $categoria = new Categoria();
    $categoria->nombre = $data['nombre'];

    if ($request->hasFile('imagen')) {
      $categoria->imagen = $request->file('imagen')->store('categorias', 'public');
    }

    $categoria->save();

    return response()->json(['message' => 'Categoría creada correctamente.', 'redirect' => route('categorias.index')], 200);
  }

  public function edit($id)
  {
    $categoria = Categoria::findOrFail($id);

    return view('admin.categoria.edit', compact('categoria'));
  }

  public function update(UpdateCategoriaRequest $request, $id)
  {
    $data = $request->validated();
    $categoria = Categoria::findOrFail($id);
    $categoria->nombre = $data['nombre'];

    if ($request->hasFile('imagen')) {
      if ($categoria->imagen && Storage::disk('public')->exists($categoria->imagen)) {
        Storage::disk('public')->delete($categoria->imagen);
      }

      $categoria->imagen = $request->file('imagen')->store('categorias', 'public');
    }

    $categoria->save();

    return response()->json(['message' => 'Categoría actualizada correctamente.', 'redirect' => route('categorias.index')], 200);
  }

  public function destroy($id)
  {
    $categoria = Categoria::findOrFail($id);

    if ($categoria->imagen && Storage::disk('public')->exists($categoria->imagen)) {
      Storage::disk('public')->delete($categoria->imagen);
    }

    $categoria->delete();

    return response()->json(['message' => 'Categoría eliminada correctamente.'], 200);
  }
}
