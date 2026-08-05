<?php

use App\Http\Controllers\auth\LoginController;
use App\Http\Controllers\auth\RegistroController;
use App\Http\Controllers\carrito\CarritoController;
use App\Http\Controllers\web\CatalogoController;
use App\Http\Controllers\web\WelcomeController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {

  Route::get('/login', [LoginController::class, 'index'])->name('login');
  Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

  Route::get('/register', [RegistroController::class, 'index'])->name('register');
  Route::post('/register', [RegistroController::class, 'register'])->name('register.submit');
});

Route::get('/', [WelcomeController::class, 'index'])->name('home');

Route::get('/catalogo', [CatalogoController::class, 'index'])->name('catalogo');
Route::get('/catalogo/{producto}', [CatalogoController::class, 'show'])->name('catalogo.show');

Route::post('/carrito/agregar', [CarritoController::class, 'agregar'])->name('carrito.agregar');
Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito.index');
Route::put('/carrito/{producto}', [CarritoController::class, 'actualizar'])->name('carrito.actualizar');
Route::delete('/carrito/{producto}', [CarritoController::class, 'eliminar'])->name('carrito.eliminar');

Route::middleware('auth')->group(function () {
  Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});
