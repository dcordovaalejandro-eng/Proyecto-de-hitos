<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Deja pasar solo a los usuarios con alguno de los roles indicados en la ruta.
 * Uso en rutas: ->middleware('rol:admin') o ->middleware('rol:admin,veterinario').
 */
class VerificarRol
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $usuario = $request->user();

        // Si no tiene el rol, se responde con error 403 (acceso denegado)
        if (! $usuario || ! $usuario->tieneRol(...$roles)) {
            abort(403, 'No tiene permiso para acceder a esta página.');
        }

        return $next($request);
    }
}
