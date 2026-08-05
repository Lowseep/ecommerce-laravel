<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
  ->withRouting(
    web: __DIR__ . '/../routes/web.php',
    commands: __DIR__ . '/../routes/console.php',
    health: '/up',
    then: function () {
      Route::middleware(['web', 'admin'])
        ->group(base_path('routes/admin.php'));
      Route::middleware(['web', 'vendedor'])
        ->group(base_path('routes/vendedor.php'));
    },
  )
  ->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
      'admin' => \App\Http\Middleware\CheckAdmin::class,
      'vendedor' => \App\Http\Middleware\CheckVendedor::class,
    ]);
  })
  ->withExceptions(function (Exceptions $exceptions) {
    //
  })->create();
