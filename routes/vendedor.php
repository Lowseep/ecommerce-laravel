<?php

use App\Http\Controllers\vendedor\VendedorProductoController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'vendedor'])->group(function () {

  Route::group(['prefix' => 'mis-productos/', 'as' => 'vendedor.productos.'], function () {
    Route::get('/', [VendedorProductoController::class, 'index'])->name('index');
    Route::get('/create', [VendedorProductoController::class, 'create'])->name('create');
    Route::post('/', [VendedorProductoController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [VendedorProductoController::class, 'edit'])->name('edit');
    Route::put('/{id}', [VendedorProductoController::class, 'update'])->name('update');
    Route::delete('/{id}', [VendedorProductoController::class, 'destroy'])->name('destroy');
  });
});
