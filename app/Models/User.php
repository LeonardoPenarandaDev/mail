<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'username',
        'password',
        'level'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    // protected $casts = [
    //     'email_verified_at' => 'datetime',
    //     'password' => 'hashed',
    // ];

    /**
     * Niveles de acceso: valor guardado en la columna `level` => nombre que se muestra.
     */
    public const NIVELES = [
        'kepsek' => 'Director/a',
        'kurikulum' => 'Currículo',
        'tatausaha' => 'Secretaría',
        'kesiswaan' => 'Asuntos estudiantiles',
        'humas' => 'Relaciones públicas',
        'sarpras' => 'Instalaciones e infraestructura',
        'guru' => 'Docente',
    ];

    /** Secretaría y Dirección ven toda la correspondencia; el resto, solo la dirigida a su cuenta. */
    public function veTodo(): bool
    {
        return in_array($this->level, ['tatausaha', 'kepsek'], true);
    }

    /**
     * Nombre del nivel en español ($user->nivel_nombre).
     */
    public function getNivelNombreAttribute(): string
    {
        return self::NIVELES[strtolower((string) $this->level)] ?? (string) $this->level;
    }
}
