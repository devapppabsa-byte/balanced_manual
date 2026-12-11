<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Configuracion;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use App\Models\Departamento;
use App\Models\LogBalanced;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class adminController extends Controller
{


    public function login(){

        return view('admin.login_admin');

    }



    public function ingreso_admin(Request $request){

       
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);      
        
        
        $credentials = $request->only('email', 'password');




        if(Auth::guard('admin')->attempt($credentials)){

            $request->session()->regenerate();

            $autor = 'Id: '.auth()->guard('admin')->user()->id.' - '.auth()->guard('admin')->user()->nombre .' - '. $puesto_autor = auth()->guard('admin')->user()->puesto;

            LogBalanced::create([

                'autor' => $autor,
                'accion' => "start_session",
                'descripcion' => "El usuario : ".$request->email . " inicio sesión como administrador",
                'ip' => request()->ip() 
            
            ]);



            return redirect()->route('perfil.admin');

        }


        else{
            LogBalanced::create([
                'autor' => 'Guest',
                'accion' => "failed_login",
                'descripcion' => "Intento de inicio de sesión fallido para el administrador: ".$request->email,
                'ip' => request()->ip()
            ]);

            return back()->with('error', 'Las credenciales no coinciden con los registros');
        }




    }




public function perfil_admin(){

$inicio = request()->filled('fecha_inicio')
    ? Carbon::parse(request('fecha_inicio'), config('app.timezone'))
        ->startOfDay()
        ->utc()
    : Carbon::now(config('app.timezone'))
        ->startOfYear()
        ->utc();

$fin = request()->filled('fecha_fin')
    ? Carbon::parse(request('fecha_fin'), config('app.timezone'))
        ->endOfDay()
        ->utc()
    : Carbon::now(config('app.timezone'))
        ->endOfYear()
        ->utc();

$departamentos = Departamento::orderby("created_at", "ASC")->get();

    $sub = DB::table('indicadores_llenos as il')
        ->join('indicadores as i', 'i.id', '=', 'il.id_indicador')
        ->selectRaw("
            i.id_departamento,
            i.id as indicador_id,
            DATE_FORMAT(il.fecha_periodo, '%Y-%m') as mes,
            AVG(il.informacion_campo) as promedio,
            i.ponderacion
        ")
        ->where('il.final', 'on')
        ->whereBetween('il.fecha_periodo', [$inicio, $fin]) // 
        ->groupBy(
            'i.id_departamento',
            'i.id',
            'mes',
            'i.ponderacion'
        );

    $cumplimiento = DB::query()
        ->fromSub($sub, 't')
        ->selectRaw("
            id_departamento,
            mes,
            ROUND(SUM(promedio * ponderacion) / SUM(ponderacion), 2) as cumplimiento_total
        ")
        ->groupBy('id_departamento', 'mes')
        ->orderBy('mes')
        ->get()
        ->groupBy('id_departamento');
   

       return view('admin.perfil_admin', compact('departamentos', 'cumplimiento'));

    }


    public function configuraciones_llenado(){

        $bloqueo = Configuracion::valor('bloqueo_llenado_indicadores', '0');

        $activo_fecha_periodo = Configuracion::valor('fecha_periodo_manual', '0');

        $departamentos = Departamento::orderBy('nombre')->get();

        $deptos_manual = json_decode(Configuracion::valor('fecha_periodo_manual_departamentos', '[]'), true) ?? [];

        $deptos_estadisticas = json_decode(Configuracion::valor('estadisticas_reevaluacion_departamentos', '[]'), true) ?? [];

        $deptos_agregar_usuarios = Configuracion::departamentosModulo(Configuracion::MODULO_AGREGAR_USUARIOS);

        $deptos_reevaluaciones = Configuracion::departamentosModulo(Configuracion::MODULO_REEVALUACIONES, true);

        $deptos_asignar_reevaluaciones = Configuracion::departamentosModulo(Configuracion::MODULO_ASIGNAR_REEVALUACIONES);

        $particulas = Configuracion::particulasConfig();

        $navidadLuces = Configuracion::navidadLucesConfig();

        return view('admin.configuraciones_llenado', compact('bloqueo', 'activo_fecha_periodo', 'departamentos', 'deptos_manual', 'deptos_estadisticas', 'deptos_agregar_usuarios', 'deptos_reevaluaciones', 'deptos_asignar_reevaluaciones', 'particulas', 'navidadLuces'));

    }


    public function configuraciones_llenado_update(Request $request){

        //solo se actualiza el bloqueo si se envio desde su form
        if ($request->input('form_bloqueo') === '1') {

            $bloqueo = $request->has('bloqueo_llenado') ? '1' : '0';

            Configuracion::updateOrCreate(
                ['clave' => 'bloqueo_llenado_indicadores'],
                ['valor' => $bloqueo]
            );
        } else {
            $bloqueo = Configuracion::valor('bloqueo_llenado_indicadores', '0');
        }

        //solo se actualiza el periodo manual si se envio desde su form
        if ($request->input('form_periodo_manual') === '1') {

            $request->validate([
                'departamentos_manual' => 'nullable|array',
                'departamentos_manual.*' => 'exists:departamentos,id',
            ]);

            $fecha_periodo_manual = $request->has('fecha_periodo_manual') ? '1' : '0';

            $departamentos_manual = array_values(array_map('intval', $request->input('departamentos_manual', [])));

            Configuracion::updateOrCreate(
                ['clave' => 'fecha_periodo_manual'],
                ['valor' => $fecha_periodo_manual]
            );

            Configuracion::updateOrCreate(
                ['clave' => 'fecha_periodo_manual_departamentos'],
                ['valor' => json_encode($departamentos_manual)]
            );
        } else {
            $fecha_periodo_manual = Configuracion::valor('fecha_periodo_manual', '0');
            $departamentos_manual = json_decode(Configuracion::valor('fecha_periodo_manual_departamentos', '[]'), true) ?? [];
        }

        //solo se actualiza el acceso a estadisticas generales si se envio desde su form
        if ($request->input('form_estadisticas') === '1') {

            $request->validate([
                'departamentos_estadisticas' => 'nullable|array',
                'departamentos_estadisticas.*' => 'exists:departamentos,id',
            ]);

            $departamentos_estadisticas = array_values(array_map('intval', $request->input('departamentos_estadisticas', [])));

            Configuracion::updateOrCreate(
                ['clave' => 'estadisticas_reevaluacion_departamentos'],
                ['valor' => json_encode($departamentos_estadisticas)]
            );
        } else {
            $departamentos_estadisticas = json_decode(Configuracion::valor('estadisticas_reevaluacion_departamentos', '[]'), true) ?? [];
        }

        if ($request->input('form_modulos') === '1') {

            $request->validate([
                'departamentos_agregar_usuarios' => 'nullable|array',
                'departamentos_agregar_usuarios.*' => 'exists:departamentos,id',
                'departamentos_reevaluaciones' => 'nullable|array',
                'departamentos_reevaluaciones.*' => 'exists:departamentos,id',
                'departamentos_asignar_reevaluaciones' => 'nullable|array',
                'departamentos_asignar_reevaluaciones.*' => 'exists:departamentos,id',
            ]);

            $departamentos_agregar_usuarios = array_values(array_map('intval', $request->input('departamentos_agregar_usuarios', [])));
            $departamentos_reevaluaciones = array_values(array_map('intval', $request->input('departamentos_reevaluaciones', [])));
            $departamentos_asignar_reevaluaciones = array_values(array_map('intval', $request->input('departamentos_asignar_reevaluaciones', [])));

            Configuracion::updateOrCreate(
                ['clave' => Configuracion::claveModulo(Configuracion::MODULO_AGREGAR_USUARIOS)],
                ['valor' => json_encode($departamentos_agregar_usuarios)]
            );

            Configuracion::updateOrCreate(
                ['clave' => Configuracion::claveModulo(Configuracion::MODULO_REEVALUACIONES)],
                ['valor' => json_encode($departamentos_reevaluaciones)]
            );

            Configuracion::updateOrCreate(
                ['clave' => Configuracion::claveModulo(Configuracion::MODULO_ASIGNAR_REEVALUACIONES)],
                ['valor' => json_encode($departamentos_asignar_reevaluaciones)]
            );
        } else {
            $departamentos_agregar_usuarios = Configuracion::departamentosModulo(Configuracion::MODULO_AGREGAR_USUARIOS);
            $departamentos_reevaluaciones = Configuracion::departamentosModulo(Configuracion::MODULO_REEVALUACIONES, true);
            $departamentos_asignar_reevaluaciones = Configuracion::departamentosModulo(Configuracion::MODULO_ASIGNAR_REEVALUACIONES);
        }

        if ($request->input('form_particulas') === '1') {
            $request->validate([
                'particulas_emojis' => 'required|string|max:255',
                'particulas_cantidad' => 'required|integer|min:1|max:200',
                'particulas_velocidad' => 'required|numeric|min:0.1|max:10',
                'particulas_tamano' => 'required|integer|min:5|max:100',
                'particulas_opacidad' => 'required|numeric|min:0.05|max:1',
                'particulas_direccion' => 'required|in:bottom,bottom-left,bottom-right',
            ]);

            $emojis = Configuracion::normalizarEmojis((string) $request->input('particulas_emojis'));

            $valoresParticulas = [
                'particulas_activo' => $request->has('particulas_activo') ? '1' : '0',
                'particulas_emojis' => implode(',', $emojis),
                'particulas_cantidad' => (string) $request->input('particulas_cantidad'),
                'particulas_velocidad' => (string) $request->input('particulas_velocidad'),
                'particulas_tamano' => (string) $request->input('particulas_tamano'),
                'particulas_opacidad' => (string) $request->input('particulas_opacidad'),
                'particulas_direccion' => (string) $request->input('particulas_direccion'),
                'particulas_rotacion' => $request->has('particulas_rotacion') ? '1' : '0',
            ];

            foreach ($valoresParticulas as $clave => $valor) {
                Configuracion::updateOrCreate(
                    ['clave' => $clave],
                    ['valor' => $valor]
                );
            }
        }

        if ($request->input('form_navidad_luces') === '1') {
            $validarFechaNavidad = function ($attribute, $value, $fail) {
                if (! checkdate((int) substr($value, 0, 2), (int) substr($value, 3, 2), 2000)) {
                    $fail('La fecha debe ser válida en formato MM-DD.');
                }
            };

            $request->validate([
                'navidad_luces_start_date' => [
                    'required',
                    'string',
                    'size:5',
                    'regex:/^(0[1-9]|1[0-2])-(0[1-9]|[12][0-9]|3[01])$/',
                    $validarFechaNavidad,
                ],
                'navidad_luces_end_date' => [
                    'required',
                    'string',
                    'size:5',
                    'regex:/^(0[1-9]|1[0-2])-(0[1-9]|[12][0-9]|3[01])$/',
                    $validarFechaNavidad,
                ],
                'navidad_luces_theme' => [
                    'present',
                    'string',
                    function ($attribute, $value, $fail) {
                        if (! in_array($value, ['', 'light', 'dark'], true)) {
                            $fail('El tema seleccionado no es válido.');
                        }
                    },
                ],
                'navidad_luces_positions' => 'required_if:navidad_luces_activo,1|nullable|array|min:1',
                'navidad_luces_positions.*' => 'in:top,right,bottom,left',
            ]);

            $posiciones = array_values(array_intersect(
                ['top', 'right', 'bottom', 'left'],
                $request->input('navidad_luces_positions', [])
            ));

            if (! $posiciones) {
                $posiciones = ['top', 'right', 'bottom', 'left'];
            }

            $valoresNavidadLuces = [
                'navidad_luces_activo' => $request->has('navidad_luces_activo') ? '1' : '0',
                'navidad_luces_start_date' => (string) $request->input('navidad_luces_start_date'),
                'navidad_luces_end_date' => (string) $request->input('navidad_luces_end_date'),
                'navidad_luces_theme' => (string) $request->input('navidad_luces_theme', ''),
                'navidad_luces_positions' => implode(',', $posiciones),
            ];

            foreach ($valoresNavidadLuces as $clave => $valor) {
                Configuracion::updateOrCreate(
                    ['clave' => $clave],
                    ['valor' => $valor]
                );
            }
        }

        $particulasConfig = Configuracion::particulasConfig();

        $navidadLucesConfig = Configuracion::navidadLucesConfig();

        $autor = 'Id: ' . auth()->guard('admin')->id() . ' - ' . auth()->guard('admin')->user()->nombre . ' - ' . auth()->guard('admin')->user()->puesto;

        LogBalanced::create([
            'autor' => $autor,
            'accion' => "update_configuracion",
            'ip' => request()->ip(),
            'descripcion' => "Se actualizo la configuracion 'bloqueo_llenado_indicadores' a: " . ($bloqueo === '1' ? 'activado' : 'desactivado') . " y 'fecha_periodo_manual' a: " . ($fecha_periodo_manual === '1' ? 'activado' : 'desactivado') . ($fecha_periodo_manual === '1' ? ' con departamentos: ' . ($departamentos_manual ? implode(', ', $departamentos_manual) : 'ninguno') : '') . ". 'estadisticas_reevaluacion_departamentos': " . ($departamentos_estadisticas ? implode(', ', $departamentos_estadisticas) : 'ninguno') . ". 'modulo_agregar_usuarios_departamentos': " . ($departamentos_agregar_usuarios ? implode(', ', $departamentos_agregar_usuarios) : 'ninguno') . ". 'modulo_reevaluaciones_departamentos': " . ($departamentos_reevaluaciones ? implode(', ', $departamentos_reevaluaciones) : 'ninguno') . ". 'modulo_asignar_reevaluaciones_departamentos': " . ($departamentos_asignar_reevaluaciones ? implode(', ', $departamentos_asignar_reevaluaciones) : 'ninguno') . ". 'particulas_activo': " . ($particulasConfig['activo'] ? 'activado' : 'desactivado') . " con emojis: " . $particulasConfig['emojis'] . ". 'navidad_luces_activo': " . ($navidadLucesConfig['activo'] ? 'activado' : 'desactivado') . " con fechas: " . $navidadLucesConfig['start_date'] . " a " . $navidadLucesConfig['end_date'] . ", tema: " . ($navidadLucesConfig['theme'] !== '' ? $navidadLucesConfig['theme'] : 'auto') . " y posiciones: " . implode(', ', $navidadLucesConfig['positions']),
        ]);

        session()->flash('success', 'Configuración actualizada correctamente');

        return redirect()->back();

    }


    public function agregar_usuario(Request $request){
    
        $autor = 'Id: '.auth()->guard('admin')->user()->id.' - '.auth()->guard('admin')->user()->nombre .' - '. $puesto_autor = auth()->guard('admin')->user()->puesto;

        
        $request->validate([
            'nombre_usuario' => 'required',
            'correo_usuario' => 'required|email|unique:users,email',
            'puesto_usuario' => 'required',
           // 'planta' => 'required',
            'departamento' =>'required',
            'password_usuario' => 'required',
            'tipo_usuario' => 'required'
        ]);
        
        
        $usuario = User::create([
            
            'name' => $request->nombre_usuario,
            'email' => $request->correo_usuario,
            'puesto' => $request->puesto_usuario,
            'planta' => $request->planta,
            'password' => $request->password_usuario,
            'id_departamento' => $request->departamento,
            'tipo_usuario' => $request->tipo_usuario
        ]);
        
        
        $departamento = Departamento::where('id', $request->departamento)->first();
        
        
        
        //registro del log
        LogBalanced::create([
            'autor' => $autor,
            'accion' => "add",
            'descripcion' => "Se agrego el usuario : ".$usuario->name . " con el id: ". $usuario->id,
            'ip' => $request->ip() 
        ]);
        //registro del log


        return back()->with('success', 'El usuario fue agregado con exito!');



    }


    public function agregar_departamento(Request $request){

        $autor = 'Id: '.auth()->guard('admin')->user()->id.' - '.auth()->guard('admin')->user()->nombre .' - '. $puesto_autor = auth()->guard('admin')->user()->puesto;


        $request->validate([
            'nombre_departamento' => [
                'required',
                Rule::unique('departamentos', 'nombre')
                    ->where('planta', $request->planta),
            ],
            'planta' => 'required',
        ]);


        $departamento = new Departamento();
        $departamento->nombre = $request->nombre_departamento;
        $departamento->planta = $request->planta;
        $departamento->save();

        //registro del log
        LogBalanced::create([
            'autor' => $autor,
            'accion' => "add",
            'descripcion' => "Se agrego el departamento : ".$departamento->nombre . "  con el id: ". $departamento->id,
            'ip' => $request->ip()                
        ]);
        //registro del log




        return back()->with('success', 'Nuevo departamento creado!');

    }



    public function agregar_cliente(Request $request){

        $autor = 'Id: '.auth()->guard('admin')->user()->id.' - '.auth()->guard('admin')->user()->nombre .' - '. $puesto_autor = auth()->guard('admin')->user()->puesto;



         $request->validate([
             "id_cliente" => "required|unique:clientes,id_interno",
             "nombre_cliente" => "required",
             "correo_cliente" => "required",
            //  "telefono_cliente" => "required",
             "password_cliente" => "required",
             "linea" => "required"

         ]);

         $password = bcrypt($request->password_cliente);


         $cliente = Cliente::create([

            "id_interno" => $request->id_cliente,
            "nombre" => $request->nombre_cliente,
            "linea" => $request->linea,
            "password" => $password,
            "email" => $request->correo_cliente,
            "telefono" => $request->telefono_cliente

         ]);



        //registro del log
        LogBalanced::create([
            'autor' => $autor,
            'accion' => "add",
            'descripcion' => "Se agrego al cliente : ".$cliente->nombre . "  con el id: ". $cliente->id,
            'ip' => $request->ip()                
        ]);
        //registro del log



         return back()->with("success", "El cliente fue agregado");

    }


    
    public function eliminar_cliente(Cliente $cliente){


        $autor = 'Id: '.auth()->guard('admin')->user()->id.' - '.auth()->guard('admin')->user()->nombre .' - '. $puesto_autor = auth()->guard('admin')->user()->puesto;

        $cliente->delete();
        

        LogBalanced::create([

            'autor' => $autor,
            'accion' => "deleted",
            'descripcion' => "Se elimino al cliente : ".$cliente->nombre . "  con el id: ". $cliente->id,
            'ip' => request()->ip()

        ]);

        return back()->with("eliminado", "El cliente fue eliminado");


    }

    public function editar_cliente(Cliente $cliente, Request $request){


        $autor = 'Id: '.auth()->guard('admin')->user()->id.' - '.auth()->guard('admin')->user()->nombre .' - '. $puesto_autor = auth()->guard('admin')->user()->puesto;


        $password = bcrypt($request->password_cliente_edit);

        
        $request->validate([
            "id_cliente_edit" => "required",
            "nombre_cliente_edit" => "required",
            "linea_edit" => "required",
            "correo_cliente_edit" => "required",
            // "telefono_cliente_edit" => "required" 
        ]);

        // Capturar estado anterior para el log
        $cambios = [];
        if($cliente->id_interno != $request->id_cliente_edit) {
            $cambios[] = "ID Interno: '{$cliente->id_interno}' -> '{$request->id_cliente_edit}'";
        }
        if($cliente->nombre != $request->nombre_cliente_edit) {
            $cambios[] = "Nombre: '{$cliente->nombre}' -> '{$request->nombre_cliente_edit}'";
        }
        if($cliente->email != $request->correo_cliente_edit) {
            $cambios[] = "Email: '{$cliente->email}' -> '{$request->correo_cliente_edit}'";
        }
        if($cliente->linea != $request->linea_edit) {
            $cambios[] = "Línea: '{$cliente->linea}' -> '{$request->linea_edit}'";
        }
        if($cliente->telefono != $request->telefono_cliente_edit) {
            $cambios[] = "Teléfono: '{$cliente->telefono}' -> '{$request->telefono_cliente_edit}'";
        }
        if($request->password_cliente_edit) {
            $cambios[] = "Contraseña: [Actualizada]";
        }

        $cliente->id_interno = $request->id_cliente_edit;
        $cliente->nombre = $request->nombre_cliente_edit;
        if($request->password_cliente_edit) $cliente->password = $password;
        $cliente->email = $request->correo_cliente_edit;
        $cliente->linea = $request->linea_edit;
        $cliente->telefono = $request->telefono_cliente_edit;

        $cliente->update();


        $descripcion = "Se edito al cliente: ".$cliente->nombre." (ID: ".$cliente->id.")";
        if(!empty($cambios)) {
            $descripcion .= ". Cambios: ".implode(", ", $cambios);
        }

        LogBalanced::create([

            'autor' => $autor,
            'accion' => "update",
            'descripcion' => $descripcion,
            'ip' => request()->ip()

        ]);



        return  back()->with("actualizado", "El cliente fue editado");

    }






    public function logs(Request $request){

        $request->validate([
            'autor' => 'nullable|string|max:120',
            'departamento' => 'nullable|exists:departamentos,id',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
        ]);

        $total_logs = LogBalanced::count();

        $query = LogBalanced::query();

        $autor = trim((string) $request->input('autor', ''));

        if ($autor !== '') {
            $termino = str_replace(
                ['\\', '%', '_'],
                ['\\\\', '\\%', '\\_'],
                mb_strtolower($autor, 'UTF-8')
            );

            $query->whereRaw('LOWER(autor) LIKE ?', ['%' . $termino . '%']);
        }

        if ($request->filled('departamento')) {
            $autores = $this->autoresDeDepartamento((int) $request->input('departamento'));

            if ($autores) {
                $query->whereIn('autor', $autores);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        if ($request->filled('fecha_inicio')) {
            $inicio = Carbon::parse($request->input('fecha_inicio'), config('app.timezone'))
                ->startOfDay();

            $query->where('created_at', '>=', $inicio);
        }

        if ($request->filled('fecha_fin')) {
            $fin = Carbon::parse($request->input('fecha_fin'), config('app.timezone'))
                ->endOfDay();

            $query->where('created_at', '<=', $fin);
        }

        $total_filtrados = $query->count();

        $logs = $query->orderBy('created_at', 'desc')->simplePaginate(500)->withQueryString();

        if ($request->ajax()) {
            return view('admin.partials.logs-resultados', compact('logs', 'total_logs', 'total_filtrados'));
        }

        $departamentos = Departamento::orderBy('nombre')->get(['id', 'nombre', 'planta']);

        return view('admin.logs', compact('logs', 'total_logs', 'total_filtrados', 'departamentos'));

    }

    private function autoresDeDepartamento(int $idDepartamento): array
    {
        $usuarios = User::where('id_departamento', $idDepartamento)->get(['id', 'name']);

        if ($usuarios->isEmpty()) {
            return [];
        }

        $autores = LogBalanced::query()->select('autor')->distinct()->pluck('autor');
        $resultado = [];

        foreach ($autores as $autor) {
            $autor = trim((string) $autor);

            if ($autor === '') {
                continue;
            }

            if ($this->autorPerteneceAUsuarios($autor, $usuarios)) {
                $resultado[] = $autor;
            }
        }

        return array_values(array_unique($resultado));
    }

    private function autorPerteneceAUsuarios(string $autor, $usuarios): bool
    {
        if (str_starts_with($autor, 'Id: ')) {
            $partes = explode(' - ', substr($autor, 4));
            $id = (int) trim($partes[0] ?? '');
            $nombre = trim($partes[1] ?? '');

            return $usuarios->contains(function ($usuario) use ($id, $nombre) {
                return (int) $usuario->id === $id && $usuario->name === $nombre;
            });
        }

        foreach ($usuarios as $usuario) {
            if (str_starts_with($autor, $usuario->name . ' - ')) {
                return true;
            }
        }

        return false;
    }

    public function logs_delete_all(){

        $autor = 'Id: '.auth()->guard('admin')->user()->id.' - '.auth()->guard('admin')->user()->nombre .' - '. auth()->guard('admin')->user()->puesto;
        $total = LogBalanced::count();

        LogBalanced::truncate();

        LogBalanced::create([
            'autor' => $autor,
            'accion' => "deleted",
            'descripcion' => "Se eliminaron todos los logs del sistema ({$total} registros)",
            'ip' => request()->ip()
        ]);

        return back()->with('success', 'Todos los logs fueron eliminados correctamente.');

    }

    public function logs_delete_one(LogBalanced $log){

        $autor = 'Id: '.auth()->guard('admin')->user()->id.' - '.auth()->guard('admin')->user()->nombre .' - '. auth()->guard('admin')->user()->puesto;
        $log_id = $log->id;
        $descripcion_log = $log->descripcion;

        $log->delete();

        LogBalanced::create([
            'autor' => $autor,
            'accion' => "deleted",
            'descripcion' => "Se elimino el log ID #{$log_id}: '{$descripcion_log}'",
            'ip' => request()->ip()
        ]);

        return back()->with('success', 'El log fue eliminado correctamente.');

    }

    public function eliminar_todos_clientes(){

        $autor = 'Id: '.auth()->guard('admin')->user()->id.' - '.auth()->guard('admin')->user()->nombre .' - '. auth()->guard('admin')->user()->puesto;

        $total = Cliente::count();

        if ($total > 0) {
            DB::statement('SET FOREIGN_KEY_CHECKS=0');
            Cliente::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1');

            LogBalanced::create([
                'autor' => $autor,
                'accion' => "deleted",
                'descripcion' => "Se eliminaron todos los clientes ({$total} registros)",
                'ip' => request()->ip()
            ]);
        }

        return back()->with("eliminado", "Todos los clientes fueron eliminados!");

    }

}
