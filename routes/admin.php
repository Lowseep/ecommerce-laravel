<?php

use App\Http\Controllers\admin\CategoriaController;
use App\Http\Controllers\admin\ProductoController;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'admin'])->group(function () {

  Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

  Route::group(['prefix' => 'users/', 'as' => 'users.'], function () {
    Route::get('/', [UserController::class, 'index'])->name('index');
    Route::get('/create', [UserController::class, 'create'])->name('create');
    Route::post('/', [UserController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [UserController::class, 'edit'])->name('edit');
    Route::put('/{id}', [UserController::class, 'update'])->name('update');
    Route::get('/toggle-estado/{id}', [UserController::class, 'toggleEstado'])->name('toggleEstado');
    Route::delete('/{id}', [UserController::class, 'destroy'])->name('destroy');
  });
  Route::group(['prefix' => 'categorias/', 'as' => 'categorias.'], function () {
    Route::get('/', [CategoriaController::class, 'index'])->name('index');
    Route::get('/create', [CategoriaController::class, 'create'])->name('create');
    Route::post('/', [CategoriaController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [CategoriaController::class, 'edit'])->name('edit');
    Route::put('/{id}', [CategoriaController::class, 'update'])->name('update');
    Route::delete('/{id}', [CategoriaController::class, 'destroy'])->name('destroy');
  });
  Route::group(['prefix' => 'productos/', 'as' => 'productos.'], function () {
    Route::get('/', [ProductoController::class, 'index'])->name('index');
    Route::get('/show/{id}', [ProductoController::class, 'show'])->name('show');
    Route::get('/edit/{id}', [ProductoController::class, 'edit'])->name('edit');
    Route::put('/{id}', [ProductoController::class, 'update'])->name('update');
    Route::delete('/{id}', [ProductoController::class, 'destroy'])->name('destroy');
  });
});
