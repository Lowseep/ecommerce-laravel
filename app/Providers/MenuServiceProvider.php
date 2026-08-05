<?php

namespace App\Providers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class MenuServiceProvider extends ServiceProvider
{
  public function register(): void
  {
    //
  }

  public function boot(): void
  {
    View::composer('*', function ($view) {
      $file = (Auth::check() && Auth::user()->perfil_id == 2)
        ? base_path('resources/menu/vendedorMenu.json')
        : base_path('resources/menu/adminMenu.json');

      $verticalMenuJson = file_get_contents($file);
      $verticalMenuData = json_decode($verticalMenuJson);

      $view->with('menuData', [$verticalMenuData]);
    });
  }
}
