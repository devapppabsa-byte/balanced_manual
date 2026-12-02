<?php

namespace App\Http\Middleware;

use App\Models\Configuracion;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureModuloDepartamento
{
    public function handle(Request $request, Closure $next, string $modulo): Response
    {
        $user = $request->user();

        abort_unless($user, 403);

        $permitido = match ($modulo) {
            Configuracion::MODULO_REEVALUACIONES => Configuracion::departamentoConAccesoReevaluaciones($user->id_departamento ?? 0),
            Configuracion::MODULO_AGREGAR_USUARIOS => Configuracion::departamentoConAccesoAgregarUsuarios($user->id_departamento ?? 0),
            Configuracion::MODULO_ASIGNAR_REEVALUACIONES => Configuracion::departamentoConAccesoAsignarReevaluaciones($user->id_departamento ?? 0),
            default => false,
        };

        if ($modulo === Configuracion::MODULO_AGREGAR_USUARIOS) {
            abort_unless($user->tipo_usuario === 'principal', 403);
        }

        abort_unless($permitido, 403, 'No tienes acceso a este módulo.');

        return $next($request);
    }
}
