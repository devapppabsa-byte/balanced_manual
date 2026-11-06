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

        return view('admin.configuraciones_llenado', compact('bloqueo', 'activo_fecha_periodo', 'departamentos', 'deptos_manual', 'deptos_estadisticas'));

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

        $autor = auth()->id();

        LogBalanced::create([
            'autor' => $autor,
            'accion' => "update_configuracion",
            'ip' => request()->ip(),
            'descripcion' => "Se actualizo la configuracion 'bloqueo_llenado_indicadores' a: " . ($bloqueo === '1' ? 'activado' : 'desactivado') . " y 'fecha_periodo_manual' a: " . ($fecha_periodo_manual === '1' ? 'activado' : 'desactivado') . ($fecha_periodo_manual === '1' ? ' con departamentos: ' . ($departamentos_manual ? implode(', ', $departamentos_manual) : 'ninguno') : '') . ". 'estadisticas_reevaluacion_departamentos': " . ($departamentos_estadisticas ? implode(', ', $departamentos_estadisticas) : 'ninguno'),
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






    public function logs(){

        $total_logs = LogBalanced::count();
        $logs = LogBalanced::orderBy('created_at', 'desc' )->simplePaginate(500);

        return view('admin.logs', compact('logs', 'total_logs'));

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
