<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FormatoReevaluacion;
use App\Models\FormatoReevaluacionCriterio;
use App\Models\FormatoReevaluacionOpcion;
use App\Models\FormatoReevaluacionUsuario;
use App\Models\ReevaluacionProveedor;
use App\Models\ReevaluacionDetalle;
use App\Models\ReevaluacionAporte;
use App\Models\Proveedor;
use App\Models\ProveedorCategoria;
use App\Models\Configuracion;
use App\Models\User;
use App\Models\LogBalanced;
use App\Models\Departamento;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\QueryException;

class ReevaluacionProveedorController extends Controller
{
    /* ======================================================================
       ADMIN - Gestión y edición de formatos (encabezados y códigos)
       ====================================================================== */

    public function gestion_formatos_index()
    {

        
        $formatos = FormatoReevaluacion::withCount(['criterios', 'usuarios'])
            ->with('criterios')
            ->orderBy('id')
            ->get();

        return view('admin.gestion_formatos', compact('formatos'));
    }

    public function gestion_formato_editar(FormatoReevaluacion $formato)
    {
        $formato->load('criterios.opciones', 'criterios.departamento');
        $categorias = ProveedorCategoria::orderBy('nombre')->get();
        $departamentos = Departamento::orderBy('nombre')->get();

        return view('admin.editar_formato', compact('formato', 'categorias', 'departamentos'));
    }

    public function gestion_formato_update(Request $request, FormatoReevaluacion $formato)
    {
        $autor = 'Id: ' . auth()->guard('admin')->user()->id . ' - ' . auth()->guard('admin')->user()->nombre . ' - ' . auth()->guard('admin')->user()->puesto;

        $request->validate([
            'nombre' => 'required|string|max:255',
            'codigo' => 'nullable|string|max:100',
            'version' => 'nullable|string|max:30',
            'vigencia' => 'nullable|string|max:60',
            'tipo_calculo' => 'required|in:ponderado,puntos',
            'umbral_aprobado' => 'required|numeric|min:0|max:100',
            'umbral_condicionado' => 'nullable|numeric|min:0|max:100',
            'id_categoria' => 'nullable|integer|exists:proveedor_categorias,id',
            'pide_planta' => 'nullable',
            'pide_departamento' => 'nullable',
            'pide_producto' => 'nullable',
            'activo' => 'nullable',
        ]);

        $antes = $formato->codigo . ' | ' . $formato->version . ' | ' . $formato->vigencia . ' | ' . $formato->nombre;

        $formato->update([
            'nombre' => $request->nombre,
            'id_categoria' => $request->filled('id_categoria') ? $request->id_categoria : null,
            'codigo' => $request->codigo,
            'version' => $request->version,
            'vigencia' => $request->vigencia,
            'tipo_calculo' => $request->tipo_calculo,
            'umbral_aprobado' => $request->umbral_aprobado,
            'umbral_condicionado' => $request->filled('umbral_condicionado') ? $request->umbral_condicionado : null,
            'pide_planta' => $request->has('pide_planta'),
            'pide_departamento' => $request->has('pide_departamento'),
            'pide_producto' => $request->has('pide_producto'),
            'activo' => $request->has('activo'),
        ]);

        $despues = $formato->codigo . ' | ' . $formato->version . ' | ' . $formato->vigencia . ' | ' . $formato->nombre;

        LogBalanced::create([
            'autor' => $autor,
            'accion' => "edit",
            'descripcion' => "Se actualizó el encabezado del formato '{$formato->nombre}' (ID: {$formato->id}). Antes: [{$antes}] -> Ahora: [{$despues}]",
            'ip' => request()->ip(),
        ]);

        return back()->with('success', 'Formato actualizado correctamente.');
    }

    /* ======================================================================
       ADMIN - Criterios y opciones de los formatos
       ====================================================================== */

    private function autorAdmin()
    {
        $user = auth()->guard('admin')->user();

        return 'Id: ' . $user->id . ' - ' . $user->nombre . ' - ' . $user->puesto;
    }

    private function esContextoUsuarioAsignacion(): bool
    {
        return request()->routeIs('reevaluaciones.usuario.*');
    }

    private function rutaAsignacionFormatos(): string
    {
        return $this->esContextoUsuarioAsignacion()
            ? 'reevaluaciones.usuario.asignacion.formatos'
            : 'reevaluaciones.asignacion.formatos';
    }

    private function autorAsignacion(): string
    {
        if ($this->esContextoUsuarioAsignacion()) {
            $user = auth()->user();

            return 'Id: ' . $user->id . ' - ' . $user->name . ' - ' . $user->puesto;
        }

        return $this->autorAdmin();
    }

    private function validarSumaCriterios(FormatoReevaluacion $formato)
    {
        $total = (float) $formato->criterios()->sum('peso');

        if (abs($total - 100) > 0.01) {
            throw new \RuntimeException('Los criterios deben sumar 100%');
        }
    }

    private function regresarConError(Request $request, string $mensaje, FormatoReevaluacion $formato)
    {
        return back()
            ->withInput($request->only(['concepto', 'peso', 'tipo_entrada', 'etiqueta', 'valor']))
            ->withErrors(['criterios' => $mensaje]);
    }

    public function criterio_store(Request $request, FormatoReevaluacion $formato)
    {
        $request->validate([
            'concepto' => 'required|string|max:255',
            'peso' => 'required|numeric|min:0.01|max:100',
            'tipo_entrada' => 'required|in:radio,numero',
            'id_departamento' => 'nullable|integer|exists:departamentos,id',
        ]);

        try {
            DB::transaction(function () use ($request, $formato) {
                $posicion = (int) $formato->criterios()->max('posicion') + 1;

                $criterio = FormatoReevaluacionCriterio::create([
                    'id_formato' => $formato->id,
                    'posicion' => $posicion,
                    'concepto' => $request->concepto,
                    'tipo_entrada' => $request->tipo_entrada,
                    'peso' => $request->peso,
                    'id_departamento' => $request->filled('id_departamento') ? $request->id_departamento : null,
                ]);

                if ($request->tipo_entrada === 'radio') {
                    FormatoReevaluacionOpcion::create([
                        'id_criterio' => $criterio->id,
                        'posicion' => 1,
                        'etiqueta' => 'Sí',
                        'valor' => 100,
                    ]);
                    FormatoReevaluacionOpcion::create([
                        'id_criterio' => $criterio->id,
                        'posicion' => 2,
                        'etiqueta' => 'No',
                        'valor' => 0,
                    ]);
                }

                $this->validarSumaCriterios($formato);
            });
        } catch (\RuntimeException $e) {
            return $this->regresarConError($request, $e->getMessage(), $formato);
        }

        LogBalanced::create([
            'autor' => $this->autorAdmin(),
            'accion' => 'edit',
            'descripcion' => "Se agregó el criterio '{$request->concepto}' (peso: {$request->peso}) al formato '{$formato->nombre}' (ID: {$formato->id}).",
            'ip' => request()->ip(),
        ]);

        return back()->with('success', 'Criterio agregado correctamente.');
    }

    public function criterios_bulk_update(Request $request, FormatoReevaluacion $formato)
    {
        $request->validate([
            'criterios' => 'required|array|min:1',
            'criterios.*.id' => 'required|integer',
            'criterios.*.peso' => 'required|numeric|min:0.01|max:100',
        ]);

        $permitidos = $formato->criterios()->pluck('id')->map(fn ($id) => (int) $id)->all();

        foreach ($request->criterios as $fila) {
            abort_unless(isset($fila['id']) && in_array((int) $fila['id'], $permitidos, true), 404);
        }

        try {
            DB::transaction(function () use ($request, $formato) {
                foreach ($request->criterios as $fila) {
                    $formato->criterios()->whereKey($fila['id'])->update([
                        'peso' => $fila['peso'],
                    ]);
                }

                $this->validarSumaCriterios($formato);
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['criterios' => $e->getMessage()]);
        }

        LogBalanced::create([
            'autor' => $this->autorAdmin(),
            'accion' => 'edit',
            'descripcion' => "Se actualizaron los pesos de los criterios del formato '{$formato->nombre}' (ID: {$formato->id}).",
            'ip' => request()->ip(),
        ]);

        return back()->with('success', 'Pesos actualizados correctamente.');
    }

    public function criterio_update(Request $request, FormatoReevaluacion $formato, FormatoReevaluacionCriterio $criterio)
    {
        abort_unless($criterio->id_formato === $formato->id, 404);

        $request->validate([
            'concepto' => 'required|string|max:255',
            'peso' => 'required|numeric|min:0.01|max:100',
            'tipo_entrada' => 'required|in:radio,numero',
            'id_departamento' => 'nullable|integer|exists:departamentos,id',
        ]);

        $antes = "{$criterio->concepto} | {$criterio->peso} | {$criterio->tipo_entrada}";

        try {
            DB::transaction(function () use ($request, $formato, $criterio) {
                $criterio->update([
                    'concepto' => $request->concepto,
                    'peso' => $request->peso,
                    'tipo_entrada' => $request->tipo_entrada,
                    'id_departamento' => $request->filled('id_departamento') ? $request->id_departamento : null,
                ]);

                if ($request->tipo_entrada === 'numero' && $criterio->opciones()->exists()) {
                    $criterio->opciones()->delete();
                }

                if ($request->tipo_entrada === 'radio' && !$criterio->opciones()->exists()) {
                    FormatoReevaluacionOpcion::create([
                        'id_criterio' => $criterio->id,
                        'posicion' => 1,
                        'etiqueta' => 'Sí',
                        'valor' => 100,
                    ]);
                    FormatoReevaluacionOpcion::create([
                        'id_criterio' => $criterio->id,
                        'posicion' => 2,
                        'etiqueta' => 'No',
                        'valor' => 0,
                    ]);
                }

                $this->validarSumaCriterios($formato);
            });
        } catch (\RuntimeException $e) {
            return $this->regresarConError($request, $e->getMessage(), $formato);
        }

        $despues = "{$request->concepto} | {$request->peso} | {$request->tipo_entrada}";

        LogBalanced::create([
            'autor' => $this->autorAdmin(),
            'accion' => 'edit',
            'descripcion' => "Se editó el criterio (ID: {$criterio->id}) del formato '{$formato->nombre}' (ID: {$formato->id}). Antes: [{$antes}] -> Ahora: [{$despues}]",
            'ip' => request()->ip(),
        ]);

        return back()->with('success', 'Criterio actualizado correctamente.');
    }

    public function criterio_destroy(FormatoReevaluacion $formato, FormatoReevaluacionCriterio $criterio)
    {
        abort_unless($criterio->id_formato === $formato->id, 404);

        if ($criterio->detalles()->exists()) {
            return $this->regresarConError(request(), 'No se puede eliminar: el criterio ya tiene evaluaciones registradas.', $formato);
        }

        try {
            DB::transaction(function () use ($formato, $criterio) {
                $criterio->opciones()->delete();
                $criterio->delete();

                $this->validarSumaCriterios($formato);
            });
        } catch (\RuntimeException $e) {
            return $this->regresarConError(request(), $e->getMessage(), $formato);
        }

        LogBalanced::create([
            'autor' => $this->autorAdmin(),
            'accion' => 'delete',
            'descripcion' => "Se eliminó el criterio '{$criterio->concepto}' (ID: {$criterio->id}) del formato '{$formato->nombre}' (ID: {$formato->id}).",
            'ip' => request()->ip(),
        ]);

        return back()->with('success', 'Criterio eliminado correctamente.');
    }

    public function opcion_store(Request $request, FormatoReevaluacion $formato, FormatoReevaluacionCriterio $criterio)
    {
        abort_unless($criterio->id_formato === $formato->id, 404);

        $request->validate([
            'etiqueta' => 'required|string|max:60',
            'valor' => 'required|numeric|min:0|max:100',
            'es_no_aplica' => 'nullable|boolean',
        ]);

        $esNoAplica = $request->boolean('es_no_aplica');
        $valor = $esNoAplica ? 0 : $request->valor;

        $posicion = (int) $criterio->opciones()->max('posicion') + 1;

        FormatoReevaluacionOpcion::create([
            'id_criterio' => $criterio->id,
            'posicion' => $posicion,
            'etiqueta' => $request->etiqueta,
            'valor' => $valor,
            'es_no_aplica' => $esNoAplica,
        ]);

        LogBalanced::create([
            'autor' => $this->autorAdmin(),
            'accion' => 'edit',
            'descripcion' => "Se agregó la opción '{$request->etiqueta}' (valor: {$request->valor}) al criterio (ID: {$criterio->id}) del formato '{$formato->nombre}' (ID: {$formato->id}).",
            'ip' => request()->ip(),
        ]);

        return back()->with('success', 'Opción agregada correctamente.');
    }

    public function opcion_update(Request $request, FormatoReevaluacion $formato, FormatoReevaluacionCriterio $criterio, FormatoReevaluacionOpcion $opcion)
    {
        abort_unless($criterio->id_formato === $formato->id && $opcion->id_criterio === $criterio->id, 404);

        $request->validate([
            'etiqueta' => 'required|string|max:60',
            'valor' => 'required|numeric|min:0|max:100',
            'es_no_aplica' => 'nullable|boolean',
        ]);

        $esNoAplica = $request->boolean('es_no_aplica');
        $valor = $esNoAplica ? 0 : $request->valor;

        $antes = "{$opcion->etiqueta} | {$opcion->valor} | " . ($opcion->es_no_aplica ? 'N/A' : 'NA');

        $opcion->update([
            'etiqueta' => $request->etiqueta,
            'valor' => $valor,
            'es_no_aplica' => $esNoAplica,
        ]);

        LogBalanced::create([
            'autor' => $this->autorAdmin(),
            'accion' => 'edit',
            'descripcion' => "Se editó la opción (ID: {$opcion->id}) del criterio (ID: {$criterio->id}) en el formato '{$formato->nombre}' (ID: {$formato->id}). Antes: [{$antes}] -> Ahora: [{$request->etiqueta} | {$request->valor}]",
            'ip' => request()->ip(),
        ]);

        return back()->with('success', 'Opción actualizada correctamente.');
    }

    public function opcion_destroy(FormatoReevaluacion $formato, FormatoReevaluacionCriterio $criterio, FormatoReevaluacionOpcion $opcion)
    {
        abort_unless($criterio->id_formato === $formato->id && $opcion->id_criterio === $criterio->id, 404);

        if ($criterio->opciones()->count() <= 1) {
            return $this->regresarConError(request(), 'No se puede eliminar: el criterio debe tener al menos una opción.', $formato);
        }

        $opcion->delete();

        LogBalanced::create([
            'autor' => $this->autorAdmin(),
            'accion' => 'delete',
            'descripcion' => "Se eliminó la opción '{$opcion->etiqueta}' (valor: {$opcion->valor}) del criterio (ID: {$criterio->id}) en el formato '{$formato->nombre}' (ID: {$formato->id}).",
            'ip' => request()->ip(),
        ]);

        return back()->with('success', 'Opción eliminada correctamente.');
    }

    /* ======================================================================
       ADMIN - Asignación de formatos a usuarios
       ====================================================================== */

    public function asignacion_formatos_index(Request $request)
    {
        $usuarios = User::with('departamento')->orderBy('name')->get();
        $formatos = FormatoReevaluacion::where('activo', true)
            ->withCount('criterios')
            ->with('criterios.departamento')
            ->orderBy('nombre')
            ->get();
        $asignaciones = FormatoReevaluacionUsuario::with('formato', 'user.departamento')
            ->orderBy('id_user')
            ->orderBy('id_formato')
            ->get();

        $asignacionesArea = $formatos
            ->filter(fn ($formato) => $formato->esPorArea())
            ->map(fn ($formato) => [
                'formato' => $formato,
                'departamentos' => $formato->criterios
                    ->pluck('departamento')
                    ->filter()
                    ->unique('id')
                    ->values(),
            ]);

        $usuarioSeleccionado = null;
        $idsAsignados = [];

        if ($request->filled('id_user')) {
            $usuarioSeleccionado = User::with('departamento')->find($request->id_user);
            if ($usuarioSeleccionado) {
                $idsAsignados = FormatoReevaluacionUsuario::where('id_user', $usuarioSeleccionado->id)
                    ->pluck('id_formato');
            }
        }

        $vista = $this->esContextoUsuarioAsignacion() ? 'user.asignacion_formatos' : 'admin.asignacion_formatos';

        return view($vista, compact('usuarios', 'formatos', 'asignaciones', 'asignacionesArea', 'usuarioSeleccionado', 'idsAsignados'));
    }

    public function asignacion_formatos_datos(Request $request)
    {
        $validado = $request->validate([
            'id_user' => 'required|exists:users,id',
        ]);

        $user = User::with('departamento')->findOrFail($validado['id_user']);
        $formatos = FormatoReevaluacion::where('activo', true)
            ->withCount('criterios')
            ->with('criterios:id,id_formato,id_departamento')
            ->orderBy('nombre')
            ->get();
        $idsAsignados = FormatoReevaluacionUsuario::where('id_user', $user->id)
            ->pluck('id_formato')
            ->map(fn ($id) => (int) $id);

        $idDepto = $user->id_departamento;

        $formatosJson = $formatos->map(function ($formato) use ($idsAsignados, $idDepto, $user) {
            $porArea = $idDepto !== null
                && $formato->esPorArea()
                && $formato->criterios->contains('id_departamento', $idDepto);

            return [
                'id' => $formato->id,
                'nombre' => $formato->nombre,
                'codigo' => $formato->codigo,
                'tipo_calculo' => $formato->tipo_calculo,
                'criterios_count' => $formato->criterios_count,
                'asignado' => $idsAsignados->contains($formato->id) || $porArea,
                'por_area' => $porArea,
                'area' => $porArea ? ($user->departamento->nombre ?? null) : null,
            ];
        });

        return response()->json([
            'usuario' => [
                'id' => $user->id,
                'nombre' => $user->name,
                'departamento' => $user->departamento->nombre ?? null,
                'total_asignados' => $formatosJson->where('asignado', true)->count(),
            ],
            'formatos' => $formatosJson,
        ]);
    }

    public function asignacion_formatos_sync(Request $request)
    {
        $autor = $this->autorAsignacion();

        $validator = Validator::make($request->all(), [
            'id_user' => 'required|exists:users,id',
            'formatos' => 'nullable|array',
            'formatos.*' => 'integer|min:1|distinct|exists:formatos_reevaluacion,id',
        ], [
            'formatos.*.integer' => 'Cada formato debe ser un ID numérico válido.',
            'formatos.*.min' => 'Cada formato debe ser un ID mayor a cero.',
            'formatos.*.distinct' => 'Hay formatos duplicados en la selección.',
            'formatos.*.exists' => 'No todos los formatos seleccionados existen.',
        ]);

        if ($validator->fails()) {
            return redirect()->route($this->rutaAsignacionFormatos(), ['id_user' => $request->input('id_user')])
                ->withErrors($validator)
                ->withInput();
        }

        $user = User::findOrFail($validator->validated()['id_user']);

        $marcados = collect($validator->validated()['formatos'] ?? [])
            ->map(fn ($id) => (int) $id)
            ->filter(fn ($id) => $id > 0)
            ->values();

        $idsActivos = FormatoReevaluacion::where('activo', true)
            ->whereIn('id', $marcados->isEmpty() ? [0] : $marcados)
            ->pluck('id');

        $noPermitidos = $marcados->reject(fn ($id) => $idsActivos->contains($id));

        if ($noPermitidos->isNotEmpty()) {
            $nombres = FormatoReevaluacion::whereIn('id', $noPermitidos)->pluck('nombre')->implode(', ');

            return redirect()->route($this->rutaAsignacionFormatos(), ['id_user' => $user->id])
                ->withErrors(['No se puede asignar el formato inactivo o inexistente: ' . $nombres . '.']);
        }

        $actuales = FormatoReevaluacionUsuario::where('id_user', $user->id)->pluck('id_formato');

        $aAgregar = $marcados->diff($actuales);
        $aEliminar = $actuales->diff($marcados);

        try {
            DB::transaction(function () use ($user, $aAgregar, $aEliminar) {
                foreach ($aAgregar as $idFormato) {
                    FormatoReevaluacionUsuario::firstOrCreate([
                        'id_user' => $user->id,
                        'id_formato' => $idFormato,
                    ]);
                }

                if ($aEliminar->isNotEmpty()) {
                    FormatoReevaluacionUsuario::where('id_user', $user->id)
                        ->whereIn('id_formato', $aEliminar)
                        ->delete();
                }
            });
        } catch (QueryException $e) {
            Log::warning('Error al sincronizar formatos de reevaluación', [
                'user_id' => $user->id,
                'payload' => $request->input('formatos'),
                'exception' => $e->getMessage(),
            ]);

            return redirect()->route($this->rutaAsignacionFormatos(), ['id_user' => $user->id])
                ->withErrors(['Ocurrió un error al guardar la asignación. Por favor inténtalo de nuevo.']);
        }

        LogBalanced::create([
            'autor' => $autor,
            'accion' => "edit",
            'descripcion' => "Se sincronizaron los formatos de reevaluación del usuario '{$user->name}' (ID: {$user->id}). Agregados: " . $aAgregar->count() . ", eliminados: " . $aEliminar->count() . ". Total asignado: " . $marcados->count() . ".",
            'ip' => request()->ip(),
        ]);

        return redirect()->route($this->rutaAsignacionFormatos(), ['id_user' => $user->id])
            ->with('success', 'Asignación de formatos para "' . $user->name . '" actualizada correctamente.');
    }

    public function asignacion_formato_destroy(FormatoReevaluacionUsuario $asignacion)
    {
        $autor = $this->autorAsignacion();

        $asignacion->load('formato', 'user');

        LogBalanced::create([
            'autor' => $autor,
            'accion' => "delete",
            'descripcion' => "Se eliminó la asignación del formato '{$asignacion->formato->nombre}' (ID: {$asignacion->formato->id}) al usuario '{$asignacion->user->name}' (ID: {$asignacion->user->id}).",
            'ip' => request()->ip(),
        ]);

        $asignacion->delete();

        return back()->with('success', 'Formato "' . $asignacion->formato->nombre . '" desasignado de "' . $asignacion->user->name . '" correctamente.');
    }

    public function asignacion_formatos_por_formato_index(Request $request)
    {
        $formatos = FormatoReevaluacion::where('activo', true)
            ->withCount('criterios')
            ->with('criterios.departamento')
            ->orderBy('nombre')
            ->get();

        $formatoSeleccionado = null;
        $usuariosAsignados = collect();
        $asignaciones = collect();

        if ($request->filled('id_formato')) {
            $formatoSeleccionado = $formatos->firstWhere('id', (int) $request->id_formato);

            if ($formatoSeleccionado) {
                $usuariosAsignados = FormatoReevaluacionUsuario::where('id_formato', $formatoSeleccionado->id)
                    ->pluck('id_user')
                    ->map(fn ($id) => (int) $id);

                $asignaciones = FormatoReevaluacionUsuario::with('user.departamento')
                    ->where('id_formato', $formatoSeleccionado->id)
                    ->orderBy('id_user')
                    ->get();
            }
        }

        return view('admin.asignacion_formatos_por_formato', compact('formatos', 'formatoSeleccionado', 'usuariosAsignados', 'asignaciones'));
    }

    public function asignacion_formatos_por_formato_datos(Request $request)
    {
        $validado = $request->validate([
            'id_formato' => 'required|exists:formatos_reevaluacion,id',
        ]);

        $formato = FormatoReevaluacion::withCount('criterios')
            ->with([
                'criterios:id,id_formato,id_departamento,posicion',
                'criterios.departamento:id,nombre',
            ])
            ->findOrFail($validado['id_formato']);

        $usuarios = User::with('departamento')->orderBy('name')->get();
        $idsAsignados = FormatoReevaluacionUsuario::where('id_formato', $formato->id)
            ->pluck('id_user')
            ->map(fn ($id) => (int) $id);

        $departamentosArea = $formato->criterios
            ->pluck('id_departamento')
            ->filter()
            ->unique()
            ->values();

        $usuariosJson = $usuarios->map(function ($user) use ($idsAsignados, $departamentosArea) {
            $porArea = $departamentosArea->contains($user->id_departamento);

            return [
                'id' => $user->id,
                'nombre' => trim($user->name . ' ' . ($user->apellidos ?? '')),
                'puesto' => $user->puesto,
                'departamento' => $user->departamento->nombre ?? null,
                'id_departamento' => $user->id_departamento,
                'asignado' => $idsAsignados->contains($user->id) || $porArea,
                'por_area' => $porArea,
                'area' => $porArea ? ($user->departamento->nombre ?? null) : null,
            ];
        });

        return response()->json([
            'formato' => [
                'id' => $formato->id,
                'nombre' => $formato->nombre,
                'codigo' => $formato->codigo,
                'tipo_calculo' => $formato->tipo_calculo,
                'criterios_count' => $formato->criterios_count,
                'es_por_area' => $departamentosArea->isNotEmpty(),
                'departamentos_area' => $formato->criterios
                    ->pluck('departamento')
                    ->filter()
                    ->unique('id')
                    ->pluck('nombre')
                    ->values(),
                'activo' => (bool) $formato->activo,
            ],
            'usuarios' => $usuariosJson,
            'total_asignados' => $usuariosJson->where('asignado', true)->count(),
        ]);
    }

    public function asignacion_formatos_por_formato_sync(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_formato' => 'required|exists:formatos_reevaluacion,id',
            'usuarios' => 'nullable|array',
            'usuarios.*' => 'integer|min:1|distinct|exists:users,id',
        ], [
            'usuarios.*.integer' => 'Cada usuario debe tener un ID numérico válido.',
            'usuarios.*.min' => 'Cada usuario debe tener un ID mayor a cero.',
            'usuarios.*.distinct' => 'Hay usuarios duplicados en la selección.',
            'usuarios.*.exists' => 'No todos los usuarios seleccionados existen.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('reevaluaciones.asignacion.por.formato', ['id_formato' => $request->input('id_formato')])
                ->withErrors($validator)
                ->withInput();
        }

        $formato = FormatoReevaluacion::with([
            'criterios:id,id_formato,id_departamento,posicion',
        ])->findOrFail($validator->validated()['id_formato']);

        if (! $formato->activo) {
            return redirect()->route('reevaluaciones.asignacion.por.formato', ['id_formato' => $formato->id])
                ->withErrors(['El formato seleccionado está inactivo.']);
        }

        $seleccionados = collect($validator->validated()['usuarios'] ?? [])
            ->map(fn ($id) => (int) $id)
            ->filter(fn ($id) => $id > 0)
            ->unique()
            ->values();

        $departamentosArea = $formato->criterios
            ->pluck('id_departamento')
            ->filter()
            ->unique()
            ->values();

        $usuariosArea = $departamentosArea->isEmpty()
            ? collect()
            : User::whereIn('id_departamento', $departamentosArea)
                ->pluck('id')
                ->map(fn ($id) => (int) $id);

        $seleccionadosManuales = $seleccionados->diff($usuariosArea);

        $actuales = FormatoReevaluacionUsuario::where('id_formato', $formato->id)
            ->pluck('id_user')
            ->map(fn ($id) => (int) $id);

        $aAgregar = $seleccionadosManuales->diff($actuales);
        $aEliminar = $actuales->diff($seleccionadosManuales)->diff($usuariosArea);

        try {
            DB::transaction(function () use ($formato, $aAgregar, $aEliminar) {
                foreach ($aAgregar as $idUser) {
                    FormatoReevaluacionUsuario::firstOrCreate([
                        'id_formato' => $formato->id,
                        'id_user' => $idUser,
                    ]);
                }

                if ($aEliminar->isNotEmpty()) {
                    FormatoReevaluacionUsuario::where('id_formato', $formato->id)
                        ->whereIn('id_user', $aEliminar)
                        ->delete();
                }
            });
        } catch (QueryException $e) {
            Log::warning('Error al sincronizar usuarios de un formato de reevaluación', [
                'id_formato' => $formato->id,
                'payload' => $request->input('usuarios'),
                'exception' => $e->getMessage(),
            ]);

            return redirect()->route('reevaluaciones.asignacion.por.formato', ['id_formato' => $formato->id])
                ->withErrors(['Ocurrió un error al guardar la asignación. Por favor inténtalo de nuevo.']);
        }

        $totalAsignados = $actuales->diff($aEliminar)->merge($aAgregar)->merge($usuariosArea)->unique()->count();

        LogBalanced::create([
            'autor' => $this->autorAdmin(),
            'accion' => 'edit',
            'descripcion' => "Se sincronizaron los usuarios del formato '{$formato->nombre}' (ID: {$formato->id}). Agregados: " . $aAgregar->count() . ", eliminados: " . $aEliminar->count() . ". Total asignado/automático: {$totalAsignados}.",
            'ip' => request()->ip(),
        ]);

        return redirect()->route('reevaluaciones.asignacion.por.formato', ['id_formato' => $formato->id])
            ->with('success', 'Asignación del formato "' . $formato->nombre . '" actualizada correctamente.');
    }

    /* ======================================================================
       USER - Mis formatos y llenado (con recálculo servidor)
       ====================================================================== */

    public function mis_formatos()
    {
        $user = auth()->user();
        $idDepto = $user->id_departamento;

        $asignaciones = FormatoReevaluacionUsuario::with([
                'formato' => fn ($q) => $q->with('criterios.opciones'),
                'formato.reevaluaciones',
            ])
            ->where('id_user', $user->id)
            ->get()
            ->filter(fn ($a) => $a->formato && ! $a->formato->esPorArea())
            ->values();

        $formatosArea = FormatoReevaluacion::where('activo', true)
            ->whereHas('criterios', fn ($q) => $q->where('id_departamento', $idDepto))
            ->with('criterios.opciones')
            ->orderBy('nombre')
            ->get();

        $idsArea = $formatosArea->pluck('id');

        $pendientes = $idsArea->isEmpty() ? collect() : ReevaluacionProveedor::with([
                'formato' => fn ($q) => $q->with(['criterios.departamento']),
                'proveedor',
                'aportes.departamento',
            ])
            ->where('estado', 'abierto')
            ->whereIn('id_formato', $idsArea)
            ->whereDoesntHave('aportes', fn ($q) => $q->where('id_departamento', $idDepto))
            ->orderByDesc('created_at')
            ->get();

        $pendientesPorFormato = $pendientes->groupBy('id_formato');

        return view('user.mis_formatos', compact('asignaciones', 'formatosArea', 'pendientes', 'pendientesPorFormato'));
    }

    private function historialParaUsuario($user)
    {
        return ReevaluacionProveedor::with(['formato.criterios.departamento', 'aportes'])
            ->where(function ($q) use ($user) {
                $q->where('id_user', $user->id)
                    ->orWhereHas('formato.criterios', fn ($c) => $c->where('id_departamento', $user->id_departamento));
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id');
    }

    /* ======================================================================
       USER - Formatos por área (folio compartido, múltiples evaluadores)
       ====================================================================== */

    private function departamentoParticipante(FormatoReevaluacion $formato): int
    {
        abort_unless($formato->activo, 404);

        if (method_exists($formato, 'capturaServicioLaboratorio') && $formato->capturaServicioLaboratorio()) {
            abort(403, 'Este formato se evalúa desde el formulario individual.');
        }

        $idDepto = auth()->user()->id_departamento;
        abort_if($idDepto === null, 403, 'Tu usuario no tiene un área asignada.');

        $criterios = $formato->criterios()->get();
        if ($criterios->isEmpty()) {
            abort(403, 'Este formato no tiene criterios definidos.');
        }

        if ($criterios->every(function ($c) {
            return $c->id_departamento === null;
        })) {
            return (int) $idDepto;
        }

        abort_unless(
            $formato->criterios()->where('id_departamento', $idDepto)->exists(),
            403,
            'Tu área no participa en este formato.'
        );

        return (int) $idDepto;
    }

    private function propsCompartidos(FormatoReevaluacion $formato)
    {
        $proveedores = $formato->id_categoria
            ? Proveedor::where('id_categoria', $formato->id_categoria)->orderBy('nombre')->pluck('nombre')
            : collect();

        return [$proveedores];
    }

    public function nueva_reevaluacion_area(FormatoReevaluacion $formato)
    {
        if (method_exists($formato, 'capturaServicioLaboratorio') && $formato->capturaServicioLaboratorio()) {
            return redirect()->route('reevaluaciones.llenar.formato', $formato->id)->with('success', 'Este formato se evalúa desde el formulario individual.');
        }

        $idDepto = $this->departamentoParticipante($formato);

        $formato->load('categoria');
        [$proveedores] = $this->propsCompartidos($formato);

        // Cargar TODOS los criterios del formato para vista completa
        $criterios = $formato->criterios()
            ->with(['opciones', 'departamento'])
            ->orderBy('posicion')
            ->orderBy('id')
            ->get();

        // Criterios editables para el área actual (propios + sin departamento)
        $idsEditables = $criterios
            ->filter(function ($c) use ($idDepto) {
                return $c->id_departamento === null || (int) $c->id_departamento === (int) $idDepto;
            })
            ->pluck('id');

        $reevaluacion = null;
        $detallesPorCriterio = collect();
        $aportes = collect();
        $totalAcumuladoBase = 0;
        $departamentosInvolucrados = $criterios->pluck('departamento')->filter()->unique('id')->values();
        $aportesPorDepto = collect();
        $areasResumen = $departamentosInvolucrados->map(function ($d) use ($aportesPorDepto) {
            return [
                'departamento' => $d,
                'completado' => false,
                'aporte' => null,
            ];
        });

        return view('user.area_reevaluacion', compact(
            'formato',
            'proveedores',
            'criterios',
            'reevaluacion',
            'idsEditables',
            'detallesPorCriterio',
            'aportes',
            'totalAcumuladoBase',
            'departamentosInvolucrados',
            'aportesPorDepto',
            'areasResumen'
        ));
    }

    public function crear_folio_area(Request $request, FormatoReevaluacion $formato)
    {
        $idDepto = $this->departamentoParticipante($formato);

        $criterios = $formato->criterios()
            ->where(function ($q) use ($idDepto) {
                $q->where('id_departamento', $idDepto)->orWhereNull('id_departamento');
            })
            ->with('opciones')
            ->get();

        $datos = $this->validarDatosCompartidos($request);
        $this->validarRespuestas($request, $criterios, $formato);

        $idProveedor = $this->resolverProveedor($formato, $datos['proveedor']);
        if ($formato->id_categoria && ! $idProveedor) {
            return back()->withErrors(['El proveedor seleccionado no pertenece a la categoría asignada a este formato.'])->withInput();
        }

        $resultado = DB::transaction(function () use ($request, $formato, $criterios, $datos, $idProveedor, $idDepto) {
            $reevaluacion = ReevaluacionProveedor::create([
                'id_formato' => $formato->id,
                'id_user' => auth()->id(),
                'id_proveedor' => $idProveedor,
                'proveedor_nombre' => $datos['proveedor'],
                'departamento' => $datos['departamento'],
                'planta' => $datos['planta'],
                'producto' => $datos['producto'],
                'firma' => auth()->user()->name,
                'estado' => 'abierto',
                'fecha_evaluacion' => $datos['fecha_evaluacion'],
                'calificacion_total' => null,
                'dictamen' => null,
                'observaciones' => $datos['observaciones'],
            ]);

            $this->registrarAporte($request, $formato, $criterios, $reevaluacion, $idDepto);
            $completado = $this->talVezCompletarFolio($formato, $reevaluacion);

            return [$reevaluacion, $completado];
        });

        [$reevaluacion, $completado] = $resultado;

        $folioCod = $reevaluacion->folioCodigo();

        LogBalanced::create([
            'autor' => 'Id: ' . auth()->id() . ' - ' . auth()->user()->name . ' - ' . auth()->user()->puesto,
            'accion' => 'add',
            'descripcion' => "Se inició la reevaluación del formato '{$formato->nombre}' (ID: {$formato->id}) para el proveedor '{$datos['proveedor']}' (folio #{$folioCod} / ID: {$reevaluacion->id}). Aporte del área ID: {$idDepto}.",
            'ip' => request()->ip(),
        ]);

        if ($completado) {
            return redirect()->route('reevaluaciones.historial.user')->with('success', "Folio #{$folioCod} completado correctamente (calificación " . $reevaluacion->fresh()->calificacion_total . ").");
        }

        return redirect()->route('reevaluaciones.mis.formatos')->with('success', "Folio #{$folioCod} creado correctamente. Tu parte se registró y queda pendiente de las demás áreas.");
    }

    public function llenar_aporte_area(FormatoReevaluacion $formato, ReevaluacionProveedor $reevaluacion)
    {
        $idDepto = $this->departamentoParticipante($formato);

        abort_unless($reevaluacion->id_formato === $formato->id, 404);

        if ($reevaluacion->estado !== 'abierto') {
            return redirect()->route('reevaluaciones.mis.formatos')->with('success', 'Este folio ya está completado.');
        }

        $yaAporto = $reevaluacion->aportes()->where('id_departamento', $idDepto)->exists();
        if ($yaAporto) {
            return redirect()->route('reevaluaciones.mis.formatos')->with('success', 'Tu área ya registró su parte en este folio.');
        }

        $formato->load('categoria');
        [$proveedores] = $this->propsCompartidos($formato);

        $reevaluacion->load([
            'detalles.opcion',
            'detalles.aporte.user',
            'detalles.aporte.departamento',
            'aportes.user',
            'aportes.departamento',
        ]);

        // Cargar TODOS los criterios del formato para vista completa
        $criterios = $formato->criterios()
            ->with(['opciones', 'departamento'])
            ->orderBy('posicion')
            ->orderBy('id')
            ->get();

        // Criterios pendientes de este área para editar
        $yaRespondidosPorFolio = $reevaluacion->detalles()->pluck('id_criterio')->unique();

        $criteriosEditables = $criterios->filter(function ($c) use ($idDepto, $yaRespondidosPorFolio) {
            if ($c->id_departamento === null) {
                return ! $yaRespondidosPorFolio->contains($c->id);
            }

            if ((int) $c->id_departamento !== (int) $idDepto) {
                return false;
            }

            return ! $yaRespondidosPorFolio->contains($c->id);
        });

        $idsEditables = $criteriosEditables->pluck('id');

        $detallesPorCriterio = $reevaluacion->detalles->groupBy('id_criterio');
        $aportes = $reevaluacion->aportes;
        $totalAcumuladoBase = $this->calcularTotalFolio($formato, $criterios, $reevaluacion);

        $departamentosInvolucrados = $criterios->pluck('departamento')->filter()->unique('id')->values();
        $aportesPorDepto = $aportes->keyBy('id_departamento');

        $areasResumen = $departamentosInvolucrados->map(function ($d) use ($aportesPorDepto, $idDepto) {
            $aporte = $aportesPorDepto->get((int) $d->id);

            return [
                'departamento' => $d,
                'completado' => $aporte !== null,
                'aporte' => $aporte,
                'esActual' => (int) $d->id === (int) $idDepto,
            ];
        });

        return view('user.area_reevaluacion', compact(
            'formato',
            'proveedores',
            'criterios',
            'reevaluacion',
            'idsEditables',
            'detallesPorCriterio',
            'aportes',
            'totalAcumuladoBase',
            'departamentosInvolucrados',
            'aportesPorDepto',
            'areasResumen'
        ));
    }

    public function guardar_aporte_area(Request $request, FormatoReevaluacion $formato, ReevaluacionProveedor $reevaluacion)
    {
        $idDepto = $this->departamentoParticipante($formato);

        abort_unless($reevaluacion->id_formato === $formato->id, 404);

        if ($reevaluacion->estado !== 'abierto') {
            return redirect()->route('reevaluaciones.mis.formatos')->with('success', 'Este folio ya está completado.');
        }

        if ($reevaluacion->aportes()->where('id_departamento', $idDepto)->exists()) {
            return redirect()->route('reevaluaciones.mis.formatos')->with('success', 'Tu área ya registró su parte en este folio.');
        }

        $yaRespondidos = ReevaluacionDetalle::where('id_reevaluacion', $reevaluacion->id)->pluck('id_criterio');

        $criterios = $formato->criterios()
            ->where('id_departamento', $idDepto)
            ->whereNotIn('id', $yaRespondidos)
            ->with('opciones')
            ->get();

        abort_if($criterios->isEmpty(), 403, 'No hay criterios pendientes para tu área en este folio.');

        $this->validarRespuestas($request, $criterios, $formato);

        $completado = DB::transaction(function () use ($request, $formato, $criterios, $reevaluacion, $idDepto) {
            $this->registrarAporte($request, $formato, $criterios, $reevaluacion, $idDepto);

            return $this->talVezCompletarFolio($formato, $reevaluacion);
        });

        $folioCod = $reevaluacion->folioCodigo();

        LogBalanced::create([
            'autor' => 'Id: ' . auth()->id() . ' - ' . auth()->user()->name . ' - ' . auth()->user()->puesto,
            'accion' => 'edit',
            'descripcion' => "Se registró el aporte del área ID: {$idDepto} en el folio #{$folioCod} / ID: {$reevaluacion->id} del formato '{$formato->nombre}' (ID: {$formato->id}).",
            'ip' => request()->ip(),
        ]);

        if ($completado) {
            return redirect()->route('reevaluaciones.historial.user')->with('success', "Folio #{$folioCod} completado correctamente (calificación " . $reevaluacion->fresh()->calificacion_total . ").");
        }

        return redirect()->route('reevaluaciones.mis.formatos')->with('success', "Tu parte del Folio #{$folioCod} se registró correctamente. Queda pendiente de las demás áreas.");
    }

    private function validarDatosCompartidos(Request $request): array
    {
        $request->validate([
            'proveedor' => 'required|string|max:255',
            'fecha_evaluacion' => 'required|date',
            'departamento' => 'nullable|string|max:255',
            'planta' => 'nullable|string|max:255',
            'producto' => 'nullable|string|max:255',
            'observaciones' => 'nullable|string|max:5000',
        ]);

        return [
            'proveedor' => $request->proveedor,
            'fecha_evaluacion' => $request->fecha_evaluacion,
            'departamento' => $request->departamento,
            'planta' => $request->planta,
            'producto' => $request->producto,
            'observaciones' => $request->observaciones,
        ];
    }

    private function validarRespuestas(Request $request, $criterios, FormatoReevaluacion $formato): void
    {
        if ($formato->capturaServicioLaboratorio()) {
            $this->validarServicioLaboratorio($request, $criterios);
            return;
        }

        foreach ($criterios as $criterio) {
            if ($criterio->tipo_entrada === 'radio') {
                $request->validate([
                    "respuestas.{$criterio->id}" => 'required|exists:formato_reevaluacion_opciones,id',
                ]);
            } else {
                $esNumeroUnico = $formato->capturaNumeroUnico($criterio);
                $maximoNumero = $formato->tipo_calculo === 'ponderado' ? 100 : (float) $criterio->peso;
                $minNumero = $esNumeroUnico ? 1 : 0;
                $reglasArray = $esNumeroUnico ? ['required', 'array', 'size:1'] : ['required', 'array', 'min:1'];
                $request->validate([
                    "numeros.{$criterio->id}" => $reglasArray,
                    "numeros.{$criterio->id}.*" => 'required|numeric|min:' . $minNumero . '|max:' . $maximoNumero,
                ]);
            }
        }
    }

    private function validarServicioLaboratorio(Request $request, $criterios): void
    {
        $request->validate([
            'laboratorio.precision' => 'required|array|min:1',
            'laboratorio.precision.*.solicitados' => 'required|numeric|min:1',
            'laboratorio.precision.*.esperados' => 'required|numeric|min:0',
            'laboratorio.precision.*.calificacion' => 'required|numeric|min:0|max:50',
            'laboratorio.tiempo' => 'required|array|min:1',
            'laboratorio.tiempo.*.fecha_compromiso' => 'required|date',
            'laboratorio.tiempo.*.fecha_entrega' => 'required|date',
        ]);
    }

    private function puntajeTiempoLaboratorio(string $fechaCompromiso, string $fechaEntrega): float
    {
        try {
            $comp = new \DateTime($fechaCompromiso);
            $ent = new \DateTime($fechaEntrega);
            if ($ent < $comp) {
                return 0;
            }
            $diff = $ent->diff($comp);
            $dias = (int) $diff->days;
            if ($dias < 0) {
                $dias = 0;
            }
            if ($dias <= 1) {
                return 50;
            }
            if ($dias <= 4) {
                return 30;
            }
            return 0;
        } catch (\Throwable $e) {
            return 0;
        }
    }

    private function resolverProveedor(FormatoReevaluacion $formato, string $nombre)
    {
        $query = Proveedor::where('nombre', $nombre);

        if ($formato->id_categoria) {
            $query->where('id_categoria', $formato->id_categoria);
        }

        return $query->value('id');
    }

    private function registrarAporte(Request $request, FormatoReevaluacion $formato, $criterios, ReevaluacionProveedor $reevaluacion, int $idDepto): void
    {
        $totales = $this->calcularPuntaje($formato, $criterios, $request->respuestas ?? [], $request->numeros ?? []);

        $aporte = ReevaluacionAporte::create([
            'id_reevaluacion' => $reevaluacion->id,
            'id_user' => auth()->id(),
            'id_departamento' => $idDepto,
            'firma' => auth()->user()->name,
            'observaciones' => $request->observaciones,
        ]);

        foreach ($criterios as $criterio) {
            if ($criterio->tipo_entrada === 'radio') {
                $opcion = FormatoReevaluacionOpcion::find($request->respuestas[$criterio->id]);
                ReevaluacionDetalle::create([
                    'id_reevaluacion' => $reevaluacion->id,
                    'id_aporte' => $aporte->id,
                    'id_criterio' => $criterio->id,
                    'id_opcion' => $opcion->id,
                    'puntos_obtenidos' => $totales['aportes'][$criterio->id] ?? 0,
                    'numero_fila' => null,
                ]);
            } else {
                $numeros = $request->numeros[$criterio->id];
                foreach (array_values($numeros) as $i => $valor) {
                    ReevaluacionDetalle::create([
                        'id_reevaluacion' => $reevaluacion->id,
                        'id_aporte' => $aporte->id,
                        'id_criterio' => $criterio->id,
                        'id_opcion' => null,
                        'puntos_obtenidos' => (float) $valor,
                        'numero_fila' => $i + 1,
                    ]);
                }
            }
        }
    }

    private function talVezCompletarFolio(FormatoReevaluacion $formato, ReevaluacionProveedor $reevaluacion): bool
    {
        $criterios = $formato->criterios()->get();
        $respondidos = ReevaluacionDetalle::where('id_reevaluacion', $reevaluacion->id)
            ->pluck('id_criterio')
            ->unique();

        if ($criterios->pluck('id')->diff($respondidos)->isNotEmpty()) {
            return false;
        }

        $total = $this->calcularTotalFolio($formato, $criterios, $reevaluacion);

        $reevaluacion->update([
            'calificacion_total' => $total,
            'dictamen' => $this->dictamenPara($formato, $total),
            'estado' => 'completado',
        ]);

        return true;
    }

    private function calcularTotalFolio(FormatoReevaluacion $formato, $criterios, ReevaluacionProveedor $reevaluacion): float
    {
        $detalles = ReevaluacionDetalle::where('id_reevaluacion', $reevaluacion->id)
            ->get()
            ->groupBy('id_criterio');

        $total = 0;
        $maximo = 0;
        $maximoAplicable = 0;
        $hayNoAplica = false;

        foreach ($criterios as $criterio) {
            $items = $detalles->get($criterio->id, collect());

            if ($criterio->tipo_entrada === 'radio') {
                $detalle = $items->first(fn ($d) => $d->id_opcion !== null);
                $opcion = $detalle ? FormatoReevaluacionOpcion::find($detalle->id_opcion) : null;
                if ($opcion) {
                    if ($opcion->es_no_aplica) {
                        $hayNoAplica = true;
                        continue;
                    }

                    $aporte = $formato->tipo_calculo === 'ponderado'
                        ? ($opcion->valor / 100) * $criterio->peso
                        : (float) $opcion->valor;

                    $total += $aporte;
                    $maximo += (float) $criterio->peso;
                    $maximoAplicable += (float) $criterio->peso;
                    continue;
                }
                $maximo += (float) $criterio->peso;
                continue;
            } else {
                $valores = $items->pluck('puntos_obtenidos')->map(fn ($v) => (float) $v);
                if ($valores->isNotEmpty()) {
                    $promedio = $valores->sum() / $valores->count();
                    if ($formato->tipo_calculo === 'ponderado') {
                        $total += ($promedio / 100) * (float) $criterio->peso;
                    } else {
                        $total += $promedio;
                    }
                    $maximo += (float) $criterio->peso;
                    $maximoAplicable += (float) $criterio->peso;
                } else {
                    $maximo += (float) $criterio->peso;
                }
            }
        }

        if ($hayNoAplica) {
            if ($maximoAplicable > 0) {
                $total = ($total / $maximoAplicable) * 100;
                $maximo = $maximoAplicable;
            } else {
                $total = 0;
                $maximo = 0;
            }
        } elseif ($maximo > 0 && $total > $maximo) {
            $total = $maximo;
        }

        return round($total, 2);
    }

    private function datosDepartamentoPlantaUsuario(): array
    {
        $user = auth()->user()->loadMissing('departamento');
        $dep = $user->departamento;

        return [
            'departamento' => $dep->nombre ?? null,
            'planta' => $dep && $dep->planta ? 'Planta ' . $dep->planta : null,
        ];
    }

    public function llenar_formato(FormatoReevaluacion $formato)
    {
        abort_unless($formato->activo, 404);

        $asignado = FormatoReevaluacionUsuario::where('id_formato', $formato->id)
            ->where('id_user', auth()->id())
            ->exists();

        abort_unless($asignado, 403, 'No tienes asignado este formato.');

        $formato->load('criterios.opciones', 'categoria');
        $proveedores = $formato->id_categoria
            ? Proveedor::where('id_categoria', $formato->id_categoria)->orderBy('nombre')->pluck('nombre')
            : collect();

        $datosUsuario = $this->datosDepartamentoPlantaUsuario();

        return view('user.llenar_formato', compact('formato', 'proveedores', 'datosUsuario'));
    }

    public function guardar_reevaluacion(Request $request, FormatoReevaluacion $formato)
    {
        abort_unless($formato->activo, 404);

        $asignado = FormatoReevaluacionUsuario::where('id_formato', $formato->id)
            ->where('id_user', auth()->id())
            ->exists();

        abort_unless($asignado, 403, 'No tienes asignado este formato.');

        $criterios = $formato->criterios()->with('opciones')->get();

        $request->validate([
            'proveedor' => 'required|string|max:255',
            'fecha_evaluacion' => 'required|date',
            'departamento' => 'nullable|string|max:255',
            'planta' => 'nullable|string|max:255',
            'producto' => 'nullable|string|max:255',
            'observaciones' => 'nullable|string|max:5000',
        ]);

        $user = auth()->user()->loadMissing('departamento');
        $datosUsuario = $this->datosDepartamentoPlantaUsuario();

        if ($formato->pide_departamento && empty($datosUsuario['departamento'])) {
            return back()->withErrors(['Tu usuario no tiene departamento asignada. Contacta al administrador.'])->withInput();
        }

        if ($formato->pide_planta && empty($datosUsuario['planta'])) {
            return back()->withErrors(['Tu usuario no tiene planta asignada. Contacta al administrador.'])->withInput();
        }

        $departamento = $formato->pide_departamento ? ($datosUsuario['departamento'] ?? null) : null;
        $planta = $formato->pide_planta ? ($datosUsuario['planta'] ?? null) : null;

        $criterioPorId = $criterios->keyBy('id');

        // Validación de las respuestas por criterio
        $this->validarRespuestas($request, $criterios, $formato);

        // Recálculo en servidor
        if ($formato->capturaServicioLaboratorio()) {
            $criteriosOrdenados = $criterios->sortBy('posicion')->values();
            $criterioPrecision = $criteriosOrdenados->first();
            $criterioTiempo = $criteriosOrdenados->skip(1)->first() ?? $criteriosOrdenados->last();

            $filasPrecision = $request->input('laboratorio.precision', []);
            $filasTiempo = $request->input('laboratorio.tiempo', []);

            $puntajesPrecision = [];
            $puntajesTiempo = [];

            $datosPrecision = [];
            $datosTiempo = [];

            foreach ($filasPrecision as $idx => $fila) {
                $sol = (float) ($fila['solicitados'] ?? 0);
                $esp = (float) ($fila['esperados'] ?? 0);
                $var = $sol - $esp;
                $p = (float) ($fila['calificacion'] ?? 0);
                $puntajesPrecision[] = $p;
                $datosPrecision[] = [
                    'tipo' => 'precision',
                    'solicitados' => $sol,
                    'esperados' => $esp,
                    'variacion' => $var,
                    'calificacion' => $p,
                ];
            }

            foreach ($filasTiempo as $idx => $fila) {
                $fc = $fila['fecha_compromiso'] ?? null;
                $fe = $fila['fecha_entrega'] ?? null;
                $fenv = $fila['fecha_envio'] ?? null;
                $p = $this->puntajeTiempoLaboratorio($fc, $fe);
                $dias = 0;
                try {
                    if ($fc && $fe) {
                        $c = new \DateTime($fc);
                        $e = new \DateTime($fe);
                        if ($e >= $c) {
                            $dias = $e->diff($c)->days;
                        }
                    }
                } catch (\Throwable $th) {
                    $dias = 0;
                }
                $puntajesTiempo[] = $p;
                $datosTiempo[] = [
                    'tipo' => 'tiempo',
                    'fecha_envio' => $fenv,
                    'fecha_compromiso' => $fc,
                    'fecha_entrega' => $fe,
                    'dias_demora' => $dias,
                ];
            }

            $promPrecision = count($puntajesPrecision) > 0 ? array_sum($puntajesPrecision) / count($puntajesPrecision) : 0;
            $promTiempo = count($puntajesTiempo) > 0 ? array_sum($puntajesTiempo) / count($puntajesTiempo) : 0;

            $numerosLab = [];
            if ($criterioPrecision) {
                $numerosLab[$criterioPrecision->id] = [$promPrecision];
            }
            if ($criterioTiempo) {
                $numerosLab[$criterioTiempo->id] = [$promTiempo];
            }

            $totales = $this->calcularPuntaje($formato, $criterios, [], $numerosLab);
            $total = $totales['total'];
            $dictamen = $this->dictamenPara($formato, $total);
            $datosGuardado = [
                'precision' => $datosPrecision,
                'tiempo' => $datosTiempo,
                'promedios' => [
                    'precision' => round($promPrecision, 2),
                    'tiempo' => round($promTiempo, 2),
                ],
            ];
        } else {
            $totales = $this->calcularPuntaje($formato, $criterios, $request->respuestas ?? [], $request->numeros ?? []);
            $total = $totales['total'];
            $dictamen = $this->dictamenPara($formato, $total);
            $datosGuardado = null;
        }

        $proveedorQuery = Proveedor::where('nombre', $request->proveedor);

        if ($formato->id_categoria) {
            $proveedorQuery->where('id_categoria', $formato->id_categoria);
        }

        $idProveedor = $proveedorQuery->value('id');

        if ($formato->id_categoria && ! $idProveedor) {
            return back()->withErrors(['El proveedor seleccionado no pertenece a la categoría asignada a este formato.'])->withInput();
        }

        DB::transaction(function () use ($request, $formato, $criterios, $totales, $total, $dictamen, $idProveedor, $departamento, $planta, $datosGuardado) {
            $reevaluacion = ReevaluacionProveedor::create([
                'id_formato' => $formato->id,
                'id_user' => auth()->id(),
                'id_proveedor' => $idProveedor,
                'proveedor_nombre' => $request->proveedor,
                'departamento' => $departamento,
                'planta' => $planta,
                'producto' => $request->producto,
                'firma' => auth()->user()->name,
                'fecha_evaluacion' => $request->fecha_evaluacion,
                'calificacion_total' => $total,
                'dictamen' => $dictamen,
                'observaciones' => $request->observaciones,
            ]);

            if ($formato->capturaServicioLaboratorio()) {
                $criteriosOrdenados = $criterios->sortBy('posicion')->values();
                $criterioPrecision = $criteriosOrdenados->first();
                $criterioTiempo = $criteriosOrdenados->skip(1)->first() ?? $criteriosOrdenados->last();

                if ($criterioPrecision) {
                    $filasPrecision = $datosGuardado['precision'] ?? [];
                    foreach (array_values($filasPrecision) as $i => $fila) {
                        $pFila = (float) ($fila['calificacion'] ?? 0);
                        ReevaluacionDetalle::create([
                            'id_reevaluacion' => $reevaluacion->id,
                            'id_criterio' => $criterioPrecision->id,
                            'id_opcion' => null,
                            'puntos_obtenidos' => $pFila,
                            'numero_fila' => $i + 1,
                            'datos' => $fila,
                        ]);
                    }
                }

                if ($criterioTiempo) {
                    $filasTiempo = $datosGuardado['tiempo'] ?? [];
                    foreach (array_values($filasTiempo) as $i => $fila) {
                        $pFila = $this->puntajeTiempoLaboratorio($fila['fecha_compromiso'] ?? null, $fila['fecha_entrega'] ?? null);
                        ReevaluacionDetalle::create([
                            'id_reevaluacion' => $reevaluacion->id,
                            'id_criterio' => $criterioTiempo->id,
                            'id_opcion' => null,
                            'puntos_obtenidos' => $pFila,
                            'numero_fila' => $i + 1,
                            'datos' => $fila,
                        ]);
                    }
                }

                return;
            }

            foreach ($criterios as $criterio) {
                if ($criterio->tipo_entrada === 'radio') {
                    $opcion = FormatoReevaluacionOpcion::find($request->respuestas[$criterio->id]);
                    ReevaluacionDetalle::create([
                        'id_reevaluacion' => $reevaluacion->id,
                        'id_criterio' => $criterio->id,
                        'id_opcion' => $opcion->id,
                        'puntos_obtenidos' => $totales['aportes'][$criterio->id] ?? 0,
                        'numero_fila' => null,
                    ]);
                } else {
                    $numeros = $request->numeros[$criterio->id];
                    foreach (array_values($numeros) as $i => $valor) {
                        ReevaluacionDetalle::create([
                            'id_reevaluacion' => $reevaluacion->id,
                            'id_criterio' => $criterio->id,
                            'id_opcion' => null,
                            'puntos_obtenidos' => (float) $valor,
                            'numero_fila' => $i + 1,
                        ]);
                    }
                }
            }
        });

        LogBalanced::create([
            'autor' => 'Id: ' . auth()->id() . ' - ' . auth()->user()->name . ' - ' . auth()->user()->puesto,
            'accion' => "add",
            'descripcion' => "Se registró una reevaluación del formato '{$formato->nombre}' (ID: {$formato->id}) para el proveedor '{$request->proveedor}'. Calificación: {$total}, Dictamen: " . strtoupper($dictamen),
            'ip' => request()->ip(),
        ]);

        return redirect()->route('reevaluaciones.historial.user')->with('success', 'Reevaluación guardada correctamente (tuvo una calificación de ' . $total . ').');
    }

    public function historial_user()
    {
        $reevaluaciones = $this->historialParaUsuario(auth()->user())
            ->with('user', 'proveedor')
            ->get();

        return view('user.historial_reevaluaciones', compact('reevaluaciones'));
    }

    public function detalle_reevaluacion_user(ReevaluacionProveedor $reevaluacion)
    {
        $user = auth()->user();
        $esArea = $user->id_departamento
            && $reevaluacion->formato->criterios()
                ->where('id_departamento', $user->id_departamento)
                ->exists();

        abort_unless($reevaluacion->id_user === $user->id || $esArea, 403);

        return $this->renderDetalle($reevaluacion, true);
    }

    public function estadisticas_reevaluaciones_user(Request $request)
    {
        $idsFormatos = FormatoReevaluacionUsuario::where('id_user', auth()->id())->pluck('id_formato');

        $idsArea = FormatoReevaluacion::whereHas('criterios', fn ($q) => $q->where('id_departamento', auth()->user()->id_departamento))
            ->pluck('id');
        $idsFormatos = $idsFormatos->merge($idsArea)->unique()->values();

        // Incluir formatos donde el usuario haya registrado aporte aunque no esté asignado
        $idsPorAporte = ReevaluacionAporte::where('id_user', auth()->id())
            ->with('reevaluacion:id,id_formato')
            ->get()
            ->pluck('reevaluacion.id_formato')
            ->filter();
        if ($idsPorAporte->isNotEmpty()) {
            $idsFormatos = $idsFormatos->merge($idsPorAporte)->unique()->values();
        }

        $query = ReevaluacionProveedor::with('formato', 'user', 'proveedor')
            ->where('estado', 'completado')
            ->whereIn('id_formato', $idsFormatos)
            ->where(function ($q) {
                $q->where('id_user', auth()->id())
                    ->orWhereHas('aportes', function ($a) {
                        $a->where('id_user', auth()->id());
                    });
            });

        if ($request->filled('formato') && $idsFormatos->contains((int) $request->formato)) {
            $query->where('id_formato', $request->formato);
        }
        if ($request->filled('categoria')) {
            $query->whereHas('proveedor', fn ($q) => $q->where('id_categoria', $request->categoria));
        }
        if ($request->filled('proveedor')) {
            $query->where('id_proveedor', $request->proveedor);
        }
        if ($request->filled('fecha_inicio')) {
            $query->where('fecha_evaluacion', '>=', $request->fecha_inicio);
        }
        if ($request->filled('fecha_fin')) {
            $query->where('fecha_evaluacion', '<=', $request->fecha_fin);
        }
        if ($request->filled('dictamen')) {
            $query->where('dictamen', $request->dictamen);
        }

        $reevaluaciones = $query->orderByDesc('fecha_evaluacion')->get();

        $total = $reevaluaciones->count();
        $promedioGlobal = $reevaluaciones->avg('calificacion_total');
        $porDictamen = $reevaluaciones->groupBy('dictamen')->map->count();

        $porFormato = $reevaluaciones->groupBy('id_formato')->map(function ($grupo) {
            return [
                'formato' => $grupo->first()->formato->nombre,
                'promedio' => round($grupo->avg('calificacion_total'), 2),
                'conteo' => $grupo->count(),
            ];
        })->values()->sortByDesc('promedio');

        $porProveedor = $reevaluaciones->groupBy('proveedor_nombre')->map(function ($grupo) {
            return [
                'proveedor' => $grupo->first()->proveedor_nombre,
                'formato' => $grupo->first()->formato->nombre,
                'promedio' => round($grupo->avg('calificacion_total'), 2),
                'conteo' => $grupo->count(),
            ];
        })->values()->sortByDesc('promedio');

        $porMes = $reevaluaciones->groupBy(fn ($r) => $r->fecha_evaluacion->format('Y-m'))
            ->map(fn ($grupo) => round($grupo->avg('calificacion_total'), 2))
            ->sortKeys();

        $formatos = FormatoReevaluacion::whereIn('id', $idsFormatos)->orderBy('nombre')->get();
        $categorias = ProveedorCategoria::orderBy('nombre')->get();
        $proveedores = Proveedor::orderBy('nombre')->get(['id', 'nombre', 'id_categoria']);

        return view('user.estadisticas_reevaluaciones', compact(
            'reevaluaciones',
            'total',
            'promedioGlobal',
            'porDictamen',
            'porFormato',
            'porProveedor',
            'porMes',
            'formatos',
            'categorias',
            'proveedores'
        ));
    }

    /* ======================================================================
       ADMIN - Estadísticas, detalle y exportaciones
       ====================================================================== */

    public function estadisticas_reevaluaciones(Request $request)
    {
        $query = $this->filtrarReevaluaciones($request)->with('formato', 'user.departamento', 'proveedor');

        $reevaluaciones = $query->orderByDesc('fecha_evaluacion')->get();

        $total = $reevaluaciones->count();
        $promedioGlobal = $reevaluaciones->avg('calificacion_total');
        $porDictamen = $reevaluaciones->groupBy('dictamen')->map->count();

        // Por formato
        $porFormato = $reevaluaciones->groupBy('id_formato')->map(function ($grupo) {
            return [
                'formato' => $grupo->first()->formato->nombre,
                'promedio' => round($grupo->avg('calificacion_total'), 2),
                'conteo' => $grupo->count(),
            ];
        })->values()->sortByDesc('promedio');

        // Por proveedor
        $porProveedor = $reevaluaciones->groupBy('proveedor_nombre')->map(function ($grupo) {
            return [
                'proveedor' => $grupo->first()->proveedor_nombre,
                'formato' => $grupo->first()->formato->nombre,
                'promedio' => round($grupo->avg('calificacion_total'), 2),
                'conteo' => $grupo->count(),
            ];
        })->values()->sortByDesc('promedio');

        // Tendencia mensual
        $porMes = $reevaluaciones->groupBy(fn ($r) => $r->fecha_evaluacion->format('Y-m'))
            ->map(fn ($grupo) => round($grupo->avg('calificacion_total'), 2))
            ->sortKeys();

        $formatos = FormatoReevaluacion::orderBy('nombre')->get();
        $categorias = ProveedorCategoria::orderBy('nombre')->get();
        $proveedores = Proveedor::orderBy('nombre')->get(['id', 'nombre', 'id_categoria']);

        $plantas = \App\Models\Departamento::query()
            ->whereNotNull('planta')
            ->where('planta', '<>', '')
            ->distinct()
            ->orderBy('planta')
            ->pluck('planta');

        return view('admin.estadisticas_reevaluaciones', compact(
            'reevaluaciones',
            'total',
            'promedioGlobal',
            'porDictamen',
            'porFormato',
            'porProveedor',
            'porMes',
            'formatos',
            'categorias',
            'proveedores',
            'plantas'
        ));
    }

    /* ======================================================================
       USUARIO - Estadísticas generales (acceso por departamento)
       ====================================================================== */

    private function abortarSinAccesoEstadisticas(): void
    {
        abort_unless(
            Configuracion::departamentoConAccesoEstadisticas(auth()->user()->id_departamento ?? 0),
            403
        );
    }

    public function estadisticas_reevaluaciones_todas(Request $request)
    {
        $this->abortarSinAccesoEstadisticas();

        $query = ReevaluacionProveedor::with('formato', 'user', 'proveedor')->where('estado', 'completado');

        if ($request->filled('formato')) {
            $query->where('id_formato', $request->formato);
        }
        if ($request->filled('categoria')) {
            $query->whereHas('proveedor', fn ($q) => $q->where('id_categoria', $request->categoria));
        }
        if ($request->filled('proveedor')) {
            $query->where('id_proveedor', $request->proveedor);
        }
        if ($request->filled('fecha_inicio')) {
            $query->where('fecha_evaluacion', '>=', $request->fecha_inicio);
        }
        if ($request->filled('fecha_fin')) {
            $query->where('fecha_evaluacion', '<=', $request->fecha_fin);
        }
        if ($request->filled('dictamen')) {
            $query->where('dictamen', $request->dictamen);
        }

        $reevaluaciones = $query->orderByDesc('fecha_evaluacion')->get();

        $total = $reevaluaciones->count();
        $promedioGlobal = $reevaluaciones->avg('calificacion_total');
        $porDictamen = $reevaluaciones->groupBy('dictamen')->map->count();

        $porFormato = $reevaluaciones->groupBy('id_formato')->map(function ($grupo) {
            return [
                'formato' => $grupo->first()->formato->nombre,
                'promedio' => round($grupo->avg('calificacion_total'), 2),
                'conteo' => $grupo->count(),
            ];
        })->values()->sortByDesc('promedio');

        $porProveedor = $reevaluaciones->groupBy('proveedor_nombre')->map(function ($grupo) {
            return [
                'proveedor' => $grupo->first()->proveedor_nombre,
                'formato' => $grupo->first()->formato->nombre,
                'promedio' => round($grupo->avg('calificacion_total'), 2),
                'conteo' => $grupo->count(),
            ];
        })->values()->sortByDesc('promedio');

        $porMes = $reevaluaciones->groupBy(fn ($r) => $r->fecha_evaluacion->format('Y-m'))
            ->map(fn ($grupo) => round($grupo->avg('calificacion_total'), 2))
            ->sortKeys();

        $formatos = FormatoReevaluacion::orderBy('nombre')->get();
        $categorias = ProveedorCategoria::orderBy('nombre')->get();
        $proveedores = Proveedor::orderBy('nombre')->get(['id', 'nombre', 'id_categoria']);

        return view('user.estadisticas_reevaluaciones_todas', compact(
            'reevaluaciones',
            'total',
            'promedioGlobal',
            'porDictamen',
            'porFormato',
            'porProveedor',
            'porMes',
            'formatos',
            'categorias',
            'proveedores'
        ));
    }

    public function export_excel_user(Request $request)
    {
        $this->abortarSinAccesoEstadisticas();

        $reevaluaciones = $this->filtrarReevaluaciones($request)
            ->with('formato', 'user', 'proveedor', 'user.departamento', 'proveedor.categoria')
            ->get();

        if ($reevaluaciones->isEmpty()) {
            return back()->withErrors(['No hay reevaluaciones para exportar con los filtros seleccionados.']);
        }

        $porProveedor = $this->resumenPorProveedor($reevaluaciones);
        $resumenFiltros = $this->resumenFiltros($request);

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\ReevaluacionesExport($reevaluaciones, $porProveedor, $resumenFiltros, now(), $reevaluaciones->count()),
            'reevaluaciones_proveedores_' . now()->format('Ymd_His') . '.xlsx'
        );
    }

    public function export_pdf_user(Request $request)
    {
        $this->abortarSinAccesoEstadisticas();

        $reevaluaciones = $this->filtrarReevaluaciones($request)->with('formato', 'user', 'proveedor', 'user.departamento', 'proveedor.categoria')->get();

        if ($reevaluaciones->isEmpty()) {
            return back()->withErrors(['No hay reevaluaciones para exportar con los filtros seleccionados.']);
        }

        $porProveedor = $this->resumenPorProveedor($reevaluaciones);
        $resumenFiltros = $this->resumenFiltros($request);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.pdf_reevaluaciones', compact('reevaluaciones', 'porProveedor', 'resumenFiltros'));
        $pdf->setPaper('letter', 'landscape');

        $user = auth()->user();

        LogBalanced::create([
            'autor' => 'Id: ' . $user->id . ' - ' . $user->name . ' - ' . $user->puesto,
            'accion' => "export",
            'descripcion' => "Se exportó a PDF el reporte general de reevaluaciones (" . $reevaluaciones->count() . " registros)",
            'ip' => request()->ip(),
        ]);

        return $pdf->download('reevaluaciones_proveedores_' . now()->format('Ymd_His') . '.pdf');
    }

    public function detalle_reevaluacion_todas(ReevaluacionProveedor $reevaluacion)
    {
        $this->abortarSinAccesoEstadisticas();

        return $this->renderDetalle($reevaluacion, true, 'reevaluaciones.estadisticas.todas');
    }

    public function detalle_reevaluacion_admin(ReevaluacionProveedor $reevaluacion)
    {
        return $this->renderDetalle($reevaluacion);
    }

    public function export_excel(Request $request)
    {
        $reevaluaciones = $this->filtrarReevaluaciones($request)
            ->with('formato', 'user', 'proveedor', 'user.departamento', 'proveedor.categoria')
            ->get();

        if ($reevaluaciones->isEmpty()) {
            return back()->withErrors(['No hay reevaluaciones para exportar con los filtros seleccionados.']);
        }

        $porProveedor = $this->resumenPorProveedor($reevaluaciones);
        $resumenFiltros = $this->resumenFiltros($request);

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\ReevaluacionesExport($reevaluaciones, $porProveedor, $resumenFiltros, now(), $reevaluaciones->count()),
            'reevaluaciones_proveedores_' . now()->format('Ymd_His') . '.xlsx'
        );
    }

    public function export_pdf(Request $request)
    {
        $reevaluaciones = $this->filtrarReevaluaciones($request)->with('formato', 'user', 'proveedor', 'user.departamento', 'proveedor.categoria')->get();

        if ($reevaluaciones->isEmpty()) {
            return back()->withErrors(['No hay reevaluaciones para exportar con los filtros seleccionados.']);
        }

        $porProveedor = $this->resumenPorProveedor($reevaluaciones);
        $resumenFiltros = $this->resumenFiltros($request);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.pdf_reevaluaciones', compact('reevaluaciones', 'porProveedor', 'resumenFiltros'));
        $pdf->setPaper('letter', 'landscape');

        LogBalanced::create([
            'autor' => 'Id: ' . auth()->guard('admin')->user()->id . ' - ' . auth()->guard('admin')->user()->nombre . ' - ' . auth()->guard('admin')->user()->puesto,
            'accion' => "export",
            'descripcion' => "Se exportó a PDF el reporte de reevaluaciones (" . $reevaluaciones->count() . " registros)",
            'ip' => request()->ip(),
        ]);

        return $pdf->download('reevaluaciones_proveedores_' . now()->format('Ymd_His') . '.pdf');
    }

    /* ======================================================================
       Lógica compartida
       ====================================================================== */

    private function filtrarReevaluaciones(Request $request)
    {
        $query = ReevaluacionProveedor::query()->where('estado', 'completado');

        if ($request->filled('formato')) {
            $query->where('id_formato', $request->formato);
        }
        if ($request->filled('categoria')) {
            $query->whereHas('proveedor', fn ($q) => $q->where('id_categoria', $request->categoria));
        }
        if ($request->filled('proveedor')) {
            $query->where('id_proveedor', $request->proveedor);
        }
        if ($request->filled('fecha_inicio')) {
            $query->where('fecha_evaluacion', '>=', $request->fecha_inicio);
        }
        if ($request->filled('fecha_fin')) {
            $query->where('fecha_evaluacion', '<=', $request->fecha_fin);
        }
        if ($request->filled('dictamen')) {
            $query->where('dictamen', $request->dictamen);
        }
        if ($request->filled('planta')) {
            $planta = $request->planta;
            if ($planta === 'sin_planta') {
                $query->where(function ($q) {
                    $q->whereDoesntHave('user.departamento')
                        ->orWhereHas('user.departamento', function ($d) {
                            $d->whereNull('planta')->orWhere('planta', '');
                        });
                });
            } else {
                $query->whereHas('user.departamento', function ($q) use ($planta) {
                    $q->where('planta', $planta);
                });
            }
        }

        return $query;
    }

    private function resumenPorProveedor($reevaluaciones)
    {
        return $reevaluaciones->groupBy('proveedor_nombre')->map(function ($grupo) {
            return [
                'proveedor' => $grupo->first()->proveedor_nombre,
                'formato' => $grupo->first()->formato->nombre ?? '—',
                'promedio' => round($grupo->avg('calificacion_total'), 2),
                'conteo' => $grupo->count(),
            ];
        })->values()->sortByDesc('promedio')->values();
    }

    private function resumenFiltros(Request $request): array
    {
        $formato = $request->filled('formato') ? FormatoReevaluacion::find($request->formato) : null;

        if ($request->filled('categoria')) {
            $categoriaNombre = ProveedorCategoria::whereKey($request->categoria)->value('nombre') ?? 'Todas';
        } elseif ($formato && $formato->id_categoria) {
            $categoriaNombre = $formato->categoria?->nombre ?? 'Todas';
        } else {
            $categoriaNombre = 'Todas';
        }

        $proveedor = $request->filled('proveedor') ? Proveedor::find($request->proveedor) : null;

        $dictamenes = [
            'aprobado' => 'Aprobado',
            'condicionado' => 'Condicionado',
            'no_aprobado' => 'No aprobado',
        ];
        $dictamen = $request->input('dictamen');

        $planta = $request->filled('planta')
            ? ($request->planta === 'sin_planta' ? 'Sin planta' : 'Planta ' . $request->planta)
            : 'Todas';

        return [
            'Formato' => $formato?->nombre ?? 'Todos',
            'Planta' => $planta,
            'Categoría' => $categoriaNombre,
            'Proveedor' => $proveedor?->nombre ?? 'Todos',
            'Desde' => $request->filled('fecha_inicio') ? \Carbon\Carbon::parse($request->fecha_inicio)->format('d/m/Y') : 'Sin límite',
            'Hasta' => $request->filled('fecha_fin') ? \Carbon\Carbon::parse($request->fecha_fin)->format('d/m/Y') : 'Sin límite',
            'Dictamen' => ($dictamen && isset($dictamenes[$dictamen])) ? $dictamenes[$dictamen] : 'Todos',
        ];
    }

    private function calcularPuntaje(FormatoReevaluacion $formato, $criterios, $respuestas, $numeros)
    {
        $aportes = [];
        $total = 0;
        $maximo = 0;
        $maximoAplicable = 0;
        $hayNoAplica = false;

        foreach ($criterios as $criterio) {
            if ($criterio->tipo_entrada === 'radio') {
                if (isset($respuestas[$criterio->id])) {
                    $opcion = FormatoReevaluacionOpcion::find($respuestas[$criterio->id]);
                    if ($opcion) {
                        if ($opcion->es_no_aplica) {
                            $aportes[$criterio->id] = 0;
                            $hayNoAplica = true;
                            continue;
                        }

                        $aporte = $formato->tipo_calculo === 'ponderado'
                            ? ($opcion->valor / 100) * $criterio->peso
                            : (float) $opcion->valor;

                        $aportes[$criterio->id] = round($aporte, 2);
                        $total += $aporte;
                        $maximo += (float) $criterio->peso;
                        $maximoAplicable += (float) $criterio->peso;
                    }
                }
            } else {
                $valores = $numeros[$criterio->id] ?? [];
                $valores = array_map('floatval', array_values($valores));
                $promedio = count($valores) > 0 ? array_sum($valores) / count($valores) : 0;
                if ($formato->tipo_calculo === 'ponderado') {
                    $aporte = ($promedio / 100) * (float) $criterio->peso;
                    $aportes[$criterio->id] = round($aporte, 2);
                    $total += $aporte;
                    $maximo += (float) $criterio->peso;
                    $maximoAplicable += (float) $criterio->peso;
                } else {
                    $aportes[$criterio->id] = round($promedio, 2);
                    $total += $promedio;
                    $maximo += (float) $criterio->peso;
                    $maximoAplicable += (float) $criterio->peso;
                }
            }
        }

        if ($hayNoAplica) {
            if ($maximoAplicable > 0) {
                $total = ($total / $maximoAplicable) * 100;
                $maximo = $maximoAplicable;
            } else {
                $total = 0;
                $maximo = 0;
            }
        } elseif ($maximo > 0 && $total > $maximo) {
            $total = $maximo;
        }

        return [
            'aportes' => $aportes,
            'total' => round($total, 2),
            'maximo' => $maximo,
        ];
    }

    private function dictamenPara(FormatoReevaluacion $formato, $total)
    {
        $total = (float) $total;
        if ($total <= 0) {
            return 'no_aprobado';
        }

        if ($formato->umbral_condicionado === null) {
            return $total >= $formato->umbral_aprobado ? 'aprobado' : 'no_aprobado';
        }

        if ($total >= $formato->umbral_aprobado) {
            return 'aprobado';
        }

        if ($total >= $formato->umbral_condicionado) {
            return 'condicionado';
        }

        return 'no_aprobado';
    }

    private function renderDetalle(ReevaluacionProveedor $reevaluacion, $esUsuario = false, $volverRuta = null)
    {
        $reevaluacion->load('formato.criterios.opciones', 'formato.criterios.departamento', 'user', 'proveedor', 'detalles.criterio', 'detalles.opcion', 'detalles.aporte.user', 'detalles.aporte.departamento');
        $detallesPorCriterio = $reevaluacion->detalles->groupBy('id_criterio');

        return view('admin.detalle_reevaluacion', compact('reevaluacion', 'detallesPorCriterio', 'esUsuario', 'volverRuta'));
    }

    public function vista_previa_formato(FormatoReevaluacion $formato)
    {
        $formato->load('criterios.opciones', 'categoria');
        $proveedores = $formato->id_categoria
            ? Proveedor::where('id_categoria', $formato->id_categoria)->orderBy('nombre')->pluck('nombre')
            : collect();

        return view('admin.vista_previa_formato', compact('formato', 'proveedores'));
    }
}