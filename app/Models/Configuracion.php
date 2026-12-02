<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Configuracion extends Model
{
    public const MODULO_AGREGAR_USUARIOS = 'agregar_usuarios';
    public const MODULO_REEVALUACIONES = 'reevaluaciones';
    public const MODULO_ASIGNAR_REEVALUACIONES = 'asignar_reevaluaciones';

    protected $table = 'configuraciones';

    protected $fillable = ['clave', 'valor'];

    public static function valor(string $clave, $default = null)
    {
        $configuracion = static::where('clave', $clave)->first();

        return $configuracion ? $configuracion->valor : $default;
    }

    public static function departamentoConAccesoEstadisticas($idDepartamento): bool
    {
        $lista = json_decode(static::valor('estadisticas_reevaluacion_departamentos', '[]'), true) ?? [];
        $lista = array_map('intval', $lista);

        return in_array((int) $idDepartamento, $lista);
    }

    public static function claveModulo(string $modulo): string
    {
        return 'modulo_' . $modulo . '_departamentos';
    }

    public static function departamentosModulo(string $modulo, bool $porDefectoTodos = false): array
    {
        $clave = static::claveModulo($modulo);
        $registro = static::where('clave', $clave)->first();

        if (! $registro) {
            return $porDefectoTodos
                ? Departamento::orderBy('nombre')->pluck('id')->map(fn ($id) => (int) $id)->all()
                : [];
        }

        $lista = json_decode($registro->valor, true) ?? [];

        return is_array($lista) ? array_values(array_map('intval', $lista)) : [];
    }

    public static function departamentoConAccesoModulo(string $modulo, $idDepartamento, bool $porDefectoTodos = false): bool
    {
        $clave = static::claveModulo($modulo);
        $registro = static::where('clave', $clave)->first();

        if (! $registro) {
            return $porDefectoTodos;
        }

        return in_array((int) $idDepartamento, static::departamentosModulo($modulo), true);
    }

    public static function departamentoConAccesoAgregarUsuarios($idDepartamento): bool
    {
        return static::departamentoConAccesoModulo(static::MODULO_AGREGAR_USUARIOS, $idDepartamento);
    }

    public static function departamentoConAccesoReevaluaciones($idDepartamento): bool
    {
        return static::departamentoConAccesoModulo(static::MODULO_REEVALUACIONES, $idDepartamento, true);
    }

    public static function departamentoConAccesoAsignarReevaluaciones($idDepartamento): bool
    {
        return static::departamentoConAccesoModulo(static::MODULO_ASIGNAR_REEVALUACIONES, $idDepartamento);
    }

    public static function normalizarEmojis(string $valor): array
    {
        $partes = preg_split('/[\s,]+/u', $valor, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $partes = array_map('trim', $partes);
        $partes = array_values(array_unique(array_filter($partes)));

        return array_slice($partes, 0, 20);
    }

    public static function particulasConfig(): array
    {
        $valores = static::where('clave', 'like', 'particulas%')->pluck('valor', 'clave');

        $defaults = [
            'activo' => '0',
            'emojis' => '🎉,✨,❄️,🎊,⭐',
            'cantidad' => '40',
            'velocidad' => '2',
            'tamano' => '35',
            'opacidad' => '0.85',
            'direccion' => 'bottom',
            'rotacion' => '1',
        ];

        $emojis = static::normalizarEmojis((string) ($valores['particulas_emojis'] ?? $defaults['emojis']));
        $direccion = (string) ($valores['particulas_direccion'] ?? $defaults['direccion']);
        $direcciones = ['bottom', 'bottom-left', 'bottom-right'];

        if (! in_array($direccion, $direcciones, true)) {
            $direccion = $defaults['direccion'];
        }

        return [
            'activo' => ((string) ($valores['particulas_activo'] ?? $defaults['activo'])) === '1',
            'emojis' => implode(',', $emojis),
            'emojis_lista' => $emojis,
            'cantidad' => max(1, min(200, (int) ($valores['particulas_cantidad'] ?? $defaults['cantidad']))),
            'velocidad' => max(0.1, min(10, (float) ($valores['particulas_velocidad'] ?? $defaults['velocidad']))),
            'tamano' => max(5, min(100, (int) ($valores['particulas_tamano'] ?? $defaults['tamano']))),
            'opacidad' => max(0.05, min(1, (float) ($valores['particulas_opacidad'] ?? $defaults['opacidad']))),
            'direccion' => $direccion,
            'rotacion' => ((string) ($valores['particulas_rotacion'] ?? $defaults['rotacion'])) === '1',
        ];
    }
}