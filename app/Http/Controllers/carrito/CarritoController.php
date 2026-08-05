<?php

namespace App\Http\Controllers\carrito;

use App\Http\Controllers\Controller;
use App\Http\Requests\Carrito\StoreCarritoRequest;
use App\Http\Requests\Carrito\UpdateCarritoRequest;
use App\Models\Carrito;
use App\Models\Producto;

class CarritoController extends Controller
{
  private function getCarritoItems()
  {
    if (auth()->check()) {
      return Carrito::with('producto')
        ->where('user_id', auth()->id())
        ->get();
    }

    $sessionItems = session('carrito', []);
    $items = collect();
    foreach ($sessionItems as $key => $item) {
      $producto = Producto::find($item['producto_id']);
      if ($producto) {
        $items->push((object) [
          'id' => $key,
          'producto' => $producto,
          'cantidad' => $item['cantidad'],
        ]);
      }
    }
    return $items;
  }

  public function index()
  {
    $items = $this->getCarritoItems();
    $total = $items->sum(fn($item) => $item->producto->precio * $item->cantidad);

    return view('web.carrito.index', compact('items', 'total'));
  }

  public function agregar(StoreCarritoRequest $request)
  {
    if (auth()->check()) {
      $existe = Carrito::where('user_id', auth()->id())
        ->where('producto_id', $request->producto_id)
        ->first();

      if ($existe) {
        $existe->increment('cantidad', $request->cantidad);
      } else {
        Carrito::create([
          'user_id' => auth()->id(),
          'producto_id' => $request->producto_id,
          'cantidad' => $request->cantidad,
        ]);
      }

      $carritoCount = Carrito::where('user_id', auth()->id())->sum('cantidad');
    } else {
      $carrito = session('carrito', []);
      $productoId = (string) $request->producto_id;

      if (isset($carrito[$productoId])) {
        $carrito[$productoId]['cantidad'] += $request->cantidad;
      } else {
        $carrito[$productoId] = [
          'producto_id' => $request->producto_id,
          'cantidad' => $request->cantidad,
        ];
      }

      session(['carrito' => $carrito]);
      $carritoCount = collect($carrito)->sum('cantidad');
    }

    return response()->json([
      'message' => 'Producto agregado al carrito',
      'carrito_count' => $carritoCount,
    ]);
  }

  public function actualizar(UpdateCarritoRequest $request, $producto)
  {
    if (auth()->check()) {
      $carrito = Carrito::where('user_id', auth()->id())->where('producto_id', $producto)->firstOrFail();
      $carrito->update(['cantidad' => $request->cantidad]);
    } else {
      $carrito = session('carrito', []);
      $key = (string) $producto;
      if (isset($carrito[$key])) {
        $carrito[$key]['cantidad'] = $request->cantidad;
        session(['carrito' => $carrito]);
      }
    }

    return redirect()->route('carrito.index')->with('success', 'Carrito actualizado');
  }

  public function eliminar($producto)
  {
    if (auth()->check()) {
      Carrito::where('user_id', auth()->id())->where('producto_id', $producto)->delete();
    } else {
      $carrito = session('carrito', []);
      $key = (string) $producto;
      unset($carrito[$key]);
      session(['carrito' => $carrito]);
    }

    return redirect()->route('carrito.index')->with('success', 'Producto eliminado del carrito');
  }
}
