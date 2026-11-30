<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Usuario del sistema. El campo "rol" indica si es administrador,
 * veterinario o dueño de mascota, y define a qué páginas puede entrar.
 */
#[Fillable(['name', 'email', 'password', 'rol', 'activo'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    // Roles posibles
    public const ROL_ADMIN = 'admin';
    public const ROL_VETERINARIO = 'veterinario';
    public const ROL_DUENO = 'dueno';

    // Nombre que se muestra en pantalla para cada rol
    public const ROLES = [
        self::ROL_ADMIN => 'Administrador',
        self::ROL_VETERINARIO => 'Veterinario',
        self::ROL_DUENO => 'Dueño de mascota',
    ];

    // Roles que se crean desde la gestión de personal
    public const ROLES_PERSONAL = [self::ROL_ADMIN, self::ROL_VETERINARIO];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // la contraseña se guarda cifrada con bcrypt
            'activo' => 'boolean',
        ];
    }

    /** Indica si el usuario tiene alguno de los roles recibidos. */
    public function tieneRol(string ...$roles): bool
    {
        return in_array($this->rol, $roles, true);
    }

    /** Ficha de propietario del usuario (solo los dueños de mascota tienen una). */
    public function propietario(): HasOne
    {
        return $this->hasOne(Propietario::class);
    }

    /** Nombre legible del rol, por ejemplo "Veterinario". */
    public function nombreRol(): string
    {
        return self::ROLES[$this->rol] ?? $this->rol;
    }
}
