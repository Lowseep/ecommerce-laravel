<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nombres',
        'correo',
        'password',
        'dni',
        'nombre_comercio',
        'descripcion',
        'telefono',
        'facebook',
        'instagram',
        'youtube',
        'pais',
        'provincia',
        'distrito',
        'direccion',
        'logo',
        'estado',
        'perfil_id',
    ];

    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->nombres,
            set: fn ($value) => ['nombres' => $value]
        );
    }

    protected function email(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->correo,
            set: fn ($value) => ['correo' => $value]
        );
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    public function perfil(): BelongsTo
    {
        return $this->belongsTo(Perfil::class);
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
