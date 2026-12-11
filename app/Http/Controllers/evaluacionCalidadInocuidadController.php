<?php

namespace App\Http\Controllers;

use App\Models\Encuesta;
use App\Models\EvaluacionCalidadInocuidadElemento;
use App\Models\Indicador;
use App\Models\LogBalanced;
use App\Models\Norma;
use App\Services\CumplimientoService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class evaluacionCalidadInocuidadController extends Controller
{
    public function index(Request $request)
    {
        [$inicio, $fin] = $this->rangoFechas($request);

        $elementos = EvaluacionCalidadInocuidadElemento::with([
            'indicador.departamento',
            'encuesta.departamento',
            'norma.departamento',
        ])->orderBy('id')->get();

        foreach ($elementos as $elemento) {
            $resultado = $this->calcularElemento($elemento, $inicio, $fin);
            $elemento->resultado = $resultado;
            $elemento->aporte = round(($resultado['cumplimiento'] * (float) $elemento->ponderacion) / 100, 2);
        }

        $total = round((float) $elementos->sum('aporte'), 2);
        $sumaPonderaciones = round((float) $elementos->sum(fn ($elemento) => (float) $elemento->ponderacion), 2);
        $disponibles = $this->elementosDisponibles($elementos);

        $fechaInicio = $inicio->copy()->timezone(config('app.timezone'))->format('Y-m-d');
        $fechaFin = $fin->copy()->timezone(config('app.timezone'))->format('Y-m-d');

        return view('admin.evaluacion_calidad_inocuidad', compact(
            'elementos',
            'disponibles',
            'total',
            'sumaPonderaciones',
            'fechaInicio',
            'fechaFin'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'elemento' => ['required', 'regex:/^(indicador|encuesta|norma):\d+$/'],
            'ponderacion' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        [$tipo, $id] = explode(':', $request->input('elemento'));
        $id = (int) $id;

        $data = [
            'tipo' => $tipo,
            'id_indicador' => null,
            'id_encuesta' => null,
            'id_norma' => null,
            'ponderacion' => $request->input('ponderacion'),
        ];

        if ($tipo === 'indicador') {
            $modelo = Indicador::find($id);
            $columna = 'id_indicador';
        } elseif ($tipo === 'encuesta') {
            $modelo = Encuesta::find($id);
            $columna = 'id_encuesta';
        } else {
            $modelo = Norma::find($id);
            $columna = 'id_norma';
        }

        if (! $modelo) {
            throw ValidationException::withMessages([
                'elemento' => 'El elemento seleccionado no existe.',
            ]);
        }

        if (EvaluacionCalidadInocuidadElemento::where($columna, $id)->exists()) {
            throw ValidationException::withMessages([
                'elemento' => 'Ese elemento ya fue agregado a la evaluación.',
            ]);
        }

        $data[$columna] = $id;
        $elemento = EvaluacionCalidadInocuidadElemento::create($data);

        $this->registrarLog(
            'add',
            "Se agregó el elemento '{$modelo->nombre}' ({$this->tipoLabel($tipo)}) a la evaluación de calidad e inocuidad con ponderación {$elemento->ponderacion}%"
        );

        return back()->with('success', 'El elemento fue agregado correctamente.');
    }

    public function update(Request $request, EvaluacionCalidadInocuidadElemento $elemento)
    {
        $request->validate([
            'ponderacion' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $anterior = $elemento->ponderacion;
        $elemento->update(['ponderacion' => $request->input('ponderacion')]);

        $this->registrarLog(
            'update',
            "Se actualizó la ponderación de '{$elemento->nombre}' ({$elemento->tipo_label}) de {$anterior}% a {$elemento->ponderacion}% en la evaluación de calidad e inocuidad"
        );

        return back()->with('success', 'La ponderación fue actualizada.');
    }

    public function destroy(EvaluacionCalidadInocuidadElemento $elemento)
    {
        $nombre = $elemento->nombre;
        $tipo = $elemento->tipo_label;

        $elemento->delete();

        $this->registrarLog(
            'deleted',
            "Se eliminó el elemento '{$nombre}' ({$tipo}) de la evaluación de calidad e inocuidad"
        );

        return back()->with('deleted', 'El elemento fue eliminado de la evaluación.');
    }

    private function calcularElemento(EvaluacionCalidadInocuidadElemento $elemento, Carbon $inicio, Carbon $fin): array
    {
        return match ($elemento->tipo) {
            'indicador' => $elemento->indicador
                ? CumplimientoService::calcularIndicadorCalidadInocuidad($elemento->indicador, $inicio, $fin)
                : $this->sinDatos('El indicador ya no está disponible.'),
            'encuesta' => $elemento->encuesta
                ? CumplimientoService::calcularEncuestaCalidadInocuidad($elemento->encuesta, $inicio, $fin)
                : $this->sinDatos('La encuesta ya no está disponible.'),
            'norma' => $elemento->norma
                ? CumplimientoService::calcularNormaCalidadInocuidad($elemento->norma, $inicio, $fin)
                : $this->sinDatos('La norma ya no está disponible.'),
            default => $this->sinDatos('Tipo de elemento no válido.'),
        };
    }

    private function sinDatos(string $detalle): array
    {
        return [
            'cumplimiento' => 0,
            'sin_datos' => true,
            'detalle' => $detalle,
        ];
    }

    private function elementosDisponibles($elementos): array
    {
        $idsIndicadores = $elementos->where('tipo', 'indicador')->pluck('id_indicador')->filter();
        $idsEncuestas = $elementos->where('tipo', 'encuesta')->pluck('id_encuesta')->filter();
        $idsNormas = $elementos->where('tipo', 'norma')->pluck('id_norma')->filter();

        return [
            'indicadores' => Indicador::with('departamento')
                ->whereNotIn('id', $idsIndicadores)
                ->orderBy('nombre')
                ->get(),
            'encuestas' => Encuesta::with('departamento')
                ->whereNotIn('id', $idsEncuestas)
                ->orderBy('nombre')
                ->get(),
            'normas' => Norma::with('departamento')
                ->whereNotIn('id', $idsNormas)
                ->orderBy('nombre')
                ->get(),
        ];
    }

    private function rangoFechas(Request $request): array
    {
        $inicio = Carbon::parse(
            $request->input('fecha_inicio', '2025-01-01'),
            config('app.timezone')
        )->startOfDay();

        $fin = Carbon::parse(
            $request->input('fecha_fin', now(config('app.timezone'))->format('Y-m-d')),
            config('app.timezone')
        )->endOfDay();

        if ($fin->lt($inicio)) {
            [$inicio, $fin] = [$fin->copy()->startOfDay(), $inicio->copy()->endOfDay()];
        }

        return [$inicio->copy()->utc(), $fin->copy()->utc()];
    }

    private function tipoLabel(string $tipo): string
    {
        return match ($tipo) {
            'indicador' => 'Indicador',
            'encuesta' => 'Encuesta',
            'norma' => 'Norma',
            default => ucfirst($tipo),
        };
    }

    private function registrarLog(string $accion, string $descripcion): void
    {
        $admin = auth()->guard('admin')->user();

        LogBalanced::create([
            'autor' => $admin
                ? "Id: {$admin->id} - {$admin->nombre} - {$admin->puesto}"
                : 'Sistema',
            'accion' => $accion,
            'descripcion' => $descripcion,
            'ip' => request()->ip(),
        ]);
    }
}
