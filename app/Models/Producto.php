<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Producto extends Model
{
  protected $table = 'productos';

  protected $fillable = [
    'user_id',
    'categoria_id',
    'nombre',
    'descripcion',
    'tipo_venta',
    'precio',
    'imagen',
  ];

  public function user(): BelongsTo
  {
    return $this->belongsTo(User::class);
  }

  public function categoria(): BelongsTo
  {
    return $this->belongsTo(Categoria::class);
  }
}
