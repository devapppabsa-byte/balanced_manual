<?php

namespace App\Http\Controllers;

use App\Models\Encuesta;
use App\Models\Indicador;
use App\Models\LogBalanced;
use App\Models\Norma;
use App\Models\OrdenDia;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrdenDiaController extends Controller
{
    public function index(Request $request)
    {
         $periodo = $request->input('periodo', now()->format('Y-m'));

        try {
            $fecha = Carbon::createFromFormat('Y-m', $periodo)->startOfMonth();
        } catch (\Exception $exception) {
            $fecha = now()->startOfMonth();
            $periodo = $fecha->format('Y-m');
        }

        $orden = OrdenDia::with('items')
            ->where('anio', $fecha->year)
            ->where('mes', $fecha->month)
            ->first();

        $indicadores = Indicador::with('departamento:id,nombre')
            ->orderBy('nombre')
            ->get(['id', 'nombre', 'id_departamento']);

        $encuestas = Encuesta::with('departamento:id,nombre')
            ->orderBy('nombre')
            ->get(['id', 'nombre', 'id_departamento']);

        $normas = Norma::with('departamento:id,nombre')
            ->orderBy('nombre')
            ->get(['id', 'nombre', 'id_departamento']);

        $mapas = [
            'indicador' => $indicadores->keyBy('id'),
            'encuesta' => $encuestas->keyBy('id'),
            'norma' => $normas->keyBy('id'),
        ];

        $disponibles = collect()
            ->merge($indicadores->map(fn ($indicador) => $this->formatearDisponible('indicador', $indicador)))
            ->merge($encuestas->map(fn ($encuesta) => $this->formatearDisponible('encuesta', $encuesta)))
            ->merge($normas->map(fn ($norma) => $this->formatearDisponible('norma', $norma)))
            ->values();

        $itemsGuardados = $orden
            ? $orden->items->map(function ($item) use ($mapas) {
                $registro = ($mapas[$item->tipo] ?? collect())->get($item->id_referencia);

                return [
                    'tipo' => $item->tipo,
                    'id' => $item->id_referencia,
                    'nombre' => $registro?->nombre ?? $item->nombre,
                    'departamento' => $registro?->departamento?->nombre,
                    'url' => $registro ? $this->urlPara($item->tipo, $registro->id) : null,
                    'disponible' => (bool) $registro,
                ];
            })->values()
            : collect();

        $conteos = [
            'todos' => $disponibles->count(),
            'indicador' => $indicadores->count(),
            'encuesta' => $encuestas->count(),
            'norma' => $normas->count(),
        ];

        $mesesGuardados = OrdenDia::withCount('items')
            ->orderByDesc('anio')
            ->orderByDesc('mes')
            ->get()
            ->map(function (OrdenDia $ordenGuardada) {
                $fechaGuardada = Carbon::create($ordenGuardada->anio, $ordenGuardada->mes, 1);

                return [
                    'id' => $ordenGuardada->id,
                    'periodo' => $fechaGuardada->format('Y-m'),
                    'label' => ucfirst($fechaGuardada->locale('es')->translatedFormat('F Y')),
                    'total' => $ordenGuardada->items_count,
                ];
            });

        $periodoLabel = ucfirst($fecha->copy()->locale('es')->translatedFormat('F Y'));

        return view('admin.orden_dia.index', compact(
            'periodo',
            'periodoLabel',
            'orden',
            'disponibles',
            'itemsGuardados',
            'conteos',
            'mesesGuardados'
        ));
    }

    public function guardar(Request $request)
    {
        $validated = $request->validate([
            'periodo' => ['required', 'date_format:Y-m'],
            'items' => ['nullable', 'array'],
            'items.*.tipo' => ['required', Rule::in(['indicador', 'encuesta', 'norma'])],
            'items.*.id' => ['required', 'integer'],
        ]);

        $fecha = Carbon::createFromFormat('Y-m', $validated['periodo'])->startOfMonth();
        $periodo = $fecha->format('Y-m');
        $items = $validated['items'] ?? [];

        $idsPorTipo = collect($items)
            ->groupBy('tipo')
            ->map(fn ($grupo) => $grupo->pluck('id')->map(fn ($id) => (int) $id)->unique()->values()->all());

        $mapas = [
            'indicador' => Indicador::whereIn('id', $idsPorTipo->get('indicador', []))->get()->keyBy('id'),
            'encuesta' => Encuesta::whereIn('id', $idsPorTipo->get('encuesta', []))->get()->keyBy('id'),
            'norma' => Norma::whereIn('id', $idsPorTipo->get('norma', []))->get()->keyBy('id'),
        ];

        $itemsNormalizados = [];
        $vistos = [];

        foreach ($items as $posicion => $item) {
            $tipo = $item['tipo'];
            $id = (int) $item['id'];
            $llave = $tipo.':'.$id;

            if (isset($vistos[$llave])) {
                throw ValidationException::withMessages([
                    'items' => 'La orden del día contiene un elemento repetido.',
                ]);
            }

            $vistos[$llave] = true;
            $registro = $mapas[$tipo]->get($id);

            if (! $registro) {
                throw ValidationException::withMessages([
                    'items' => 'Uno de los elementos seleccionados ya no existe. Quítalo de la orden del día e intenta de nuevo.',
                ]);
            }

            $itemsNormalizados[] = [
                'tipo' => $tipo,
                'id_referencia' => $id,
                'nombre' => $registro->nombre,
                'posicion' => $posicion,
            ];
        }

        DB::transaction(function () use ($fecha, $itemsNormalizados) {
            $orden = OrdenDia::updateOrCreate(
                [
                    'anio' => $fecha->year,
                    'mes' => $fecha->month,
                ],
                [
                    'id_admin' => auth('admin')->id(),
                ]
            );

            $orden->items()->delete();

            if (! empty($itemsNormalizados)) {
                $orden->items()->createMany($itemsNormalizados);
            }
        });

        $admin = auth('admin')->user();
        $autor = 'Id: '.$admin->id.' - '.$admin->nombre.' - '.$admin->puesto;
        $periodoLabel = ucfirst($fecha->copy()->locale('es')->translatedFormat('F Y'));

        LogBalanced::create([
            'autor' => $autor,
            'accion' => 'update',
            'descripcion' => "Se guardó la orden del día de {$periodoLabel} con ".count($itemsNormalizados).' elementos',
            'ip' => $request->ip(),
        ]);

        return redirect()
            ->route('orden.dia.index', ['periodo' => $periodo])
            ->with('success', 'La orden del día fue guardada correctamente.');
    }

    public function destroy(Request $request, OrdenDia $ordenDia)
    {
        $periodo = $request->input('periodo', now()->format('Y-m'));

        try {
            $periodo = Carbon::createFromFormat('Y-m', $periodo)->startOfMonth()->format('Y-m');
        } catch (\Exception $exception) {
            $periodo = now()->format('Y-m');
        }

        $fechaOrden = Carbon::create($ordenDia->anio, $ordenDia->mes, 1);
        $periodoLabel = ucfirst($fechaOrden->locale('es')->translatedFormat('F Y'));
        $totalItems = $ordenDia->items()->count();

        DB::transaction(function () use ($ordenDia) {
            $ordenDia->items()->delete();
            $ordenDia->delete();
        });

        $admin = auth('admin')->user();
        $autor = 'Id: '.$admin->id.' - '.$admin->nombre.' - '.$admin->puesto;

        LogBalanced::create([
            'autor' => $autor,
            'accion' => 'deleted',
            'descripcion' => "Se eliminó la orden del día de {$periodoLabel} con {$totalItems} elementos",
            'ip' => $request->ip(),
        ]);

        return redirect()
            ->route('orden.dia.index', ['periodo' => $periodo])
            ->with('success', "La orden del día de {$periodoLabel} fue eliminada.");
    }

    private function formatearDisponible(string $tipo, $registro): array
    {
        return [
            'tipo' => $tipo,
            'id' => $registro->id,
            'nombre' => $registro->nombre,
            'departamento' => $registro->departamento?->nombre,
            'url' => $this->urlPara($tipo, $registro->id),
        ];
    }

    private function urlPara(string $tipo, int $id): ?string
    {
        return match ($tipo) {
            'indicador' => route('indicador.lleno.show.admin', $id),
            'encuesta' => route('encuesta.index', $id),
            'norma' => route('apartado.norma', $id),
            default => null,
        };
    }
}
