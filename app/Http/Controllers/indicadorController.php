<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\AdjuntoIndicador;
use App\Models\AuxIndicadorForaneo;
use App\Models\CampoForaneoInformacion;
use Illuminate\Support\Str;
use App\Models\CampoCalculado;
use App\Models\CampoForaneo;
use App\Models\CumplimientoNorma;
use App\Models\CampoInvolucrado;
use App\Models\CampoPrecargado;
use App\Models\CampoVacio;
use App\Models\Configuracion;
use App\Models\InformacionInputVacio;
use App\Models\InformacionForanea;
use App\Models\InformacionInputPrecargado;
use App\Models\InformacionInputCalculado;
use Illuminate\Http\Request;
use App\Models\Departamento;
use App\Models\Norma;
use App\Models\Indicador;
use App\Models\IndicadorLleno;
use App\Models\Encuesta;
use App\Models\User;
use App\Models\LogBalanced;
use App\Models\MetaIndicador;
use App\Models\IndicadorCruzado;
use App\Models\ChatIaMensaje;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
class indicadorController extends Controller
{


    public function agregar_indicadores_index(Departamento $departamento){

        
        $indicadores = Indicador::where('id_departamento', $departamento->id)->get();
        $usuarios = User::with('departamento')->where('id_departamento', $departamento->id)->get();
        $encuestas = Encuesta::where("id_departamento", $departamento->id)->get();
        $normas = Norma::where("id_departamento", $departamento->id)->get();
        $departamentos = Departamento::get();

       // $indicadores_foraneos = Indicador::with('departamento')->where('id_departamento', '!=', $departamento->id)->get();
        $id_departamento = $departamento->id;

        $indicadores_foraneos = Indicador::with('departamento')
            ->where(function ($query) use ($id_departamento) {
                $query->where('id_departamento', '!=', $id_departamento)
                    ->orWhereNull('id_departamento');
            })
            ->whereDoesntHave('departamentosForaneos', function ($query) use ($id_departamento) {
                $query->where('departamentos.id', $id_departamento);
            })
            ->get();


        $indicadores_foraneos_agregados = Indicador::whereHas('departamentosForaneos', function ($query) use ($id_departamento) {
            $query->where('departamentos.id', $id_departamento);
        })->get();


    
        //Teniendo el departamento tomo los indicadores que se le estan registrando.
        $indicadores_ponderaciones = Indicador::where('id_departamento', $departamento->id)->get();
        $ponderacion_indicadores = [];
        foreach($indicadores_ponderaciones as $indicador_ponderacion){
            array_push($ponderacion_indicadores, $indicador_ponderacion->ponderacion);
        }



        $normas_ponderaciones = Norma::where('id_departamento', $departamento->id)->get();
        $ponderacion_normas = [];
        foreach($normas_ponderaciones as $norma_ponderacion){
            array_push($ponderacion_normas, $norma_ponderacion->ponderacion);
        }



        $encuestas_ponderaciones = Encuesta::where('id_departamento', $departamento->id)->get();
        $ponderacion_encuestas = [];
        foreach($encuestas_ponderaciones as $encuesta_ponderacion){
            array_push($ponderacion_encuestas, $encuesta_ponderacion->ponderacion);
        }


        $ponderacion = array_sum(array_merge($ponderacion_indicadores, $ponderacion_normas, $ponderacion_encuestas));





        

        return view('admin.agregar_indicadores', compact('departamento','indicadores', 'usuarios', 'departamentos', 'encuestas', 'normas', 'ponderacion', 'indicadores_foraneos', 'indicadores_foraneos_agregados' ));

    }




    public function agregar_indicadores_store(Request $request, Departamento $departamento){

    

        $autor = 'Id: '.auth()->guard('admin')->user()->id.' - '.auth()->guard('admin')->user()->nombre .' - '. $puesto_autor = auth()->guard('admin')->user()->puesto;

         
        $nombre_admin = Auth::guard('admin')->user()->nombre;
        $puesto = Auth::guard('admin')->user()->puesto;


        $request->validate([

            'nombre_indicador' => 'required'

        ]);



        $indicador = new Indicador();
        $indicador->nombre = $request->nombre_indicador;
        $indicador->id_departamento = $departamento->id;
        $indicador->descripcion = $request->descripcion;
        $indicador->meta_esperada = $request->meta_esperada;
        $indicador->meta_minima = $request->meta_minima;
        $indicador->unidad_medida = $request->unidad_medida;
        $indicador->ponderacion = $request->ponderacion_indicador;
        $indicador->tipo_indicador = $request->tipo_indicador;
        $indicador->variacion = $request->indicador_variacion;
        $indicador->planta = $request->planta;
        $indicador->mostrar_grafica_pie = $request->has('mostrar_grafica_pie') ? 1 : 0;

        // if ($request->planta_1 == "active") $indicador->planta_1 = $request->planta_1;
        // if ($request->planta_2 == "active") $indicador->planta_2 =  $request->planta_2;
        // if ($request->planta_3 == "active") $indicador->planta_3 = $request->planta_3;

        $indicador->creador = $nombre_admin . ' - ' . $puesto;
        $indicador->save();


        //registro del log
        LogBalanced::create([
            'autor' => $autor,
            'accion' => "add",
            'descripcion' => "Se agrego el indicador : ".$indicador->nombre . " con el id: ". $indicador->id,
            'ip' => $request->ip() 
        ]);
        //registro del log

        
        return back()->with('success', 'El indicador fue creado!');

    }


    public function borrar_indicador(Indicador $indicador){

        $autor = 'Id: '.auth()->guard('admin')->user()->id.' - '.auth()->guard('admin')->user()->nombre .' - '. $puesto_autor = auth()->guard('admin')->user()->puesto;



        $indicador->delete();


        //registro del log
        LogBalanced::create([
            'autor' => $autor,
            'accion' => "deleted",
            'descripcion' => "Se elimino el indicador : ".$indicador->nombre . " con el id: ". $indicador->id,
            'ip' => request()->ip() 
        ]);
        //registro del log



        return back()->with('eliminado', 'El indicador fue eliminado');


    }


    public function indicador_edit(Request $request, Indicador $indicador){

        
        $autor = 'Id: '.auth()->guard('admin')->user()->id.' - '.auth()->guard('admin')->user()->nombre .' - '. $puesto_autor = auth()->guard('admin')->user()->puesto;


        $request->validate([

            "nombre_indicador_edit" => "required",
            "meta_minima" => "required",
            "meta_esperada" => "required",
            "ponderacion_indicador_edit" => "required",
            "unidad_medida" => "required",
            "planta_indicador" => "required"

        ]);

        // Capturar estado anterior para el log
        $cambios = [];
        if($indicador->meta_esperada != $request->meta_esperada) {
            $cambios[] = "Meta Esperada: '{$indicador->meta_esperada}' -> '{$request->meta_esperada}'";
        }
        if($indicador->meta_minima != $request->meta_minima) {
            $cambios[] = "Meta Mínima: '{$indicador->meta_minima}' -> '{$request->meta_minima}'";
        }
        
        if($indicador->ponderacion != $request->ponderacion_indicador_edit) {
            $cambios[] = "Ponderación: '{$indicador->ponderacion}' -> '{$request->ponderacion_indicador_edit}'";
        }

        if($indicador->tipo_indicador != $request->tipo_indicador) {
            $cambios[] = "Tipo Indicador: '{$indicador->tipo_indicador}' -> '{$request->tipo_indicador}'";
        }

        $nuevo_mostrar_pie = $request->has('mostrar_grafica_pie') ? 1 : 0;
        if((int) $indicador->mostrar_grafica_pie !== $nuevo_mostrar_pie) {
            $cambios[] = "Mostrar grafica de pie: '" . ($indicador->mostrar_grafica_pie ? 'si' : 'no') . "' -> '" . ($nuevo_mostrar_pie ? 'si' : 'no') . "'";
        }



        $indicador->nombre = $request->nombre_indicador_edit;
        $indicador->meta_esperada = $request->meta_esperada;
        $indicador->meta_minima = $request->meta_minima;
        $indicador->ponderacion = $request->ponderacion_indicador_edit;
        $indicador->tipo_indicador = $request->tipo_indicador;
        $indicador->unidad_medida = $request->unidad_medida;
        $indicador->variacion = $request->indicador_variacion_edit;
        $indicador->planta = $request->planta_indicador;
        $indicador->mostrar_grafica_pie = $nuevo_mostrar_pie;
        $indicador->update();


        //registro del log
        $descripcion = "Se actualizo el indicador: ".$indicador->nombre." (ID: ".$indicador->id.")";
        if(!empty($cambios)) {
            $descripcion .= ". Cambios: ".implode(", ", $cambios);
        }
        
        LogBalanced::create([
            'autor' => $autor,
            'accion' => "update",
            'descripcion' => $descripcion,
            'ip' => request()->ip() 
        ]);
        //registro del log



        return back()->with('success', 'El indicador fue actualizado!');

    }



public function indicador_index(Indicador $indicador){

    //esta linea me ayuda a cargar las relaciones que tiene el Inidcador, por que inyecte el indicador directo en el metodo y no lo consulte con su respectiva query
    $indicador->load('departamento');


    //verificar si ya hay un campo_final en este indicador.
    $campo_final = CampoCalculado::where('id_indicador', $indicador->id)->where('resultado_final', 'on')->get();

    //consultar el campo de referencia.
    $campo_referencia = CampoCalculado::where('id_indicador', $indicador->id)->where('referencia', 'on')->get();




    $campos_vacios = CampoVacio::where('id_indicador', $indicador->id)->get();
    $campos_precargados = CampoPrecargado::where('id_indicador', $indicador->id)->get();
    $campos_calculados = CampoCalculado::where('id_indicador', $indicador->id)->get();
    
    //DEspues de obtener los capos calculados correspondientes a este Indicador
    //Se procedera a obtener los id de los campos involucrados con el campo calculado.
    //se optienen para saber como van a ser las opereaciones, aunque en esta seccion podria
    //no obtenerlos ya que esas operaciones se van a hacer en el lado del usuario 





    // $campos_unidos = $campos_vacios->union($campos_precargados)->orderBy('created_at', 'desc')->get();
    $campos_unidos = $campos_vacios
    ->concat($campos_precargados)
    ->concat($campos_calculados)
    ->sortBy('created_at')
    ->values()
    ->map(function($item, $index){
        $item->id_nuevo = $index + 1; //con esto empezara en 1
        return $item;
    });




    //Llamar a la informacion 
    $informacion_foranea = CampoForaneo::get();

    return view('admin.indicador', compact('indicador', 'campos_vacios','campos_precargados','campos_calculados', 'informacion_foranea', 'campos_unidos', 'campo_final', 'campo_referencia'));
    

}






public function borrar_campo(Request $request, $campo, $tipo_campo){

        $autor_log = 'Id: '.auth()->guard('admin')->user()->id.' - '.auth()->guard('admin')->user()->nombre .' - '. auth()->guard('admin')->user()->puesto;
        
        //vamos a buscar el id_input en la base de datos de los campos involucrados.
        $id_indicador = CampoInvolucrado::where('id_input',$request->id_input)->first();

        if($id_indicador){

            return back()->with('error_input', 'Este campo esta siendo utilizado como parte de otro campo, por lo que no puede ser eliminado');

        }

        $nombre_campo = '';

        if($tipo_campo == "calculado"){
            
            $campo_delete = CampoCalculado::findOrFail($campo);
            $nombre_campo = $campo_delete->nombre;
            $campo_delete->delete();

            LogBalanced::create([
                'autor' => $autor_log,
                'accion' => "deleted",
                'descripcion' => "Se elimino el campo calculado: '{$nombre_campo}' del indicador",
                'ip' => request()->ip()
            ]);

            return back()->with("deleted", "El campo fue eliminado del indicador!.");
        }
        

   
        if($tipo_campo == "vacio"){

           $campo_delete = CampoVacio::findOrFail($campo);
           $nombre_campo = $campo_delete->nombre;
           $campo_delete->delete();

           LogBalanced::create([
               'autor' => $autor_log,
               'accion' => "deleted",
               'descripcion' => "Se elimino el campo vacio: '{$nombre_campo}' del indicador",
               'ip' => request()->ip()
           ]);
           
           return back()->with("deleted", "El campo fue eliminado del indicador!.");
 
        }



        if($tipo_campo == "precargado"){

            $campo_delete = CampoPrecargado::findOrFail($campo);
            $nombre_campo = $campo_delete->nombre;
            $campo_delete->delete();

            LogBalanced::create([
                'autor' => $autor_log,
                'accion' => "deleted",
                'descripcion' => "Se elimino el campo precargado: '{$nombre_campo}' del indicador",
                'ip' => request()->ip()
            ]);
            
            return back()->with("deleted", "El campo fue eliminado del indicador");

        }


        if($request->id_input){
    
            $campo_delete = CampoVacio::where('id_input', $request->id_input)->first();
            $nombre_campo = $campo_delete->nombre;
            $campo_delete->delete();

            LogBalanced::create([
                'autor' => $autor_log,
                'accion' => "deleted",
                'descripcion' => "Se elimino el campo: '{$nombre_campo}' del indicador por id_input",
                'ip' => request()->ip()
            ]);
            
            return back()->with("deleted", "El campo fue eliminado del indicador");         


        }




        return back()->with('Error', 'Ocurrio un error inesperado!');


}



public function editar_campo(Request $request, $campo, $tipo_campo){

    $autor_log = 'Id: '.auth()->guard('admin')->user()->id.' - '.auth()->guard('admin')->user()->nombre .' - '. auth()->guard('admin')->user()->puesto;
    
    if($tipo_campo == "precargado"){

        $precargado = CampoPrecargado::findOrFail($campo);
        $old_unidad = $precargado->unidad_medida;
        $old_nombre = $precargado->nombre;
        $precargado->unidad_medida = $request->unidad_medida;
        if ($request->filled('nombre_campo') && $request->nombre_campo !== $old_nombre) {
            $precargado->nombre = $request->nombre_campo;
        }
        $precargado->update();


        $existe = DB::table('indicadores_llenos')
            ->where('id_indicador', $precargado->id_indicador)
            ->where('nombre_campo', $old_nombre)
            ->exists();

        if ($existe) {
            DB::table('indicadores_llenos')
                ->where('id_indicador', $precargado->id_indicador)
                ->where('nombre_campo', $old_nombre)
                ->update([
                    'nombre_campo' => $precargado->nombre,
                    'unidad_medida' => $request->unidad_medida
            ]);
        }

        $cambio_nombre = $precargado->nombre !== $old_nombre
            ? " - Nombre: '{$old_nombre}' -> '{$precargado->nombre}'"
            : '';

        LogBalanced::create([
            'autor' => $autor_log,
            'accion' => "update",
            'descripcion' => "Se edito el campo precargado: '{$precargado->nombre}' - Unidad: '{$old_unidad}' -> '{$request->unidad_medida}'{$cambio_nombre}",
            'ip' => request()->ip()
        ]);

        return back()->with('editado', 'El campo fue editado');

    }





    if($tipo_campo == "vacio"){

        $vacio = CampoVacio::findOrFail($campo);
        $old_unidad = $vacio->unidad_medida;
        $old_referencia = $vacio->referencia;
        $old_nombre = $vacio->nombre;
        $old_color = $vacio->color;
        $vacio->unidad_medida = $request->unidad_medida;
        $vacio->referencia = $request->referencia === 'on' ? 'on' : null;
        if ($request->filled('nombre_campo') && $request->nombre_campo !== $old_nombre) {
            $vacio->nombre = $request->nombre_campo;
        }
        if ($request->filled('color') && preg_match('/^#[0-9a-fA-F]{6}$/', $request->color)) {
            $vacio->color = strtolower($request->color);
        } elseif ($vacio->referencia !== 'on' && !$request->filled('color')) {
            $vacio->color = null;
        }
        $vacio->update();

        $new_referencia = $vacio->referencia;
        
        $existe = DB::table('indicadores_llenos')
            ->where('id_indicador', $vacio->id_indicador)
            ->where('nombre_campo', $old_nombre)
            ->exists();

        if ($existe) {
            DB::table('indicadores_llenos')
                ->where('id_indicador', $vacio->id_indicador)
                ->where('nombre_campo', $old_nombre)
                ->update([
                    'nombre_campo' => $vacio->nombre,
                    'unidad_medida' => $request->unidad_medida,
                    'referencia' => $new_referencia
            ]);
        }

        $cambio_unidad = " - Unidad: '{$old_unidad}' -> '{$request->unidad_medida}'";
        $cambio_nombre = $vacio->nombre !== $old_nombre
            ? " - Nombre: '{$old_nombre}' -> '{$vacio->nombre}'"
            : '';
        $ref_vieja = $old_referencia ?? 'NULL';
        $ref_nueva = $new_referencia ?? 'NULL';
        $cambio_referencia = (string) $ref_vieja !== (string) $ref_nueva
            ? " - Referencia: '{$ref_vieja}' -> '{$ref_nueva}'"
            : '';
        $color_viejo = $old_color ?? 'NULL';
        $color_nuevo = $vacio->color ?? 'NULL';
        $cambio_color = (string) $color_viejo !== (string) $color_nuevo
            ? " - Color: '{$color_viejo}' -> '{$color_nuevo}'"
            : '';

        LogBalanced::create([
            'autor' => $autor_log,
            'accion' => "update",
            'descripcion' => "Se edito el campo vacio: '{$vacio->nombre}'{$cambio_unidad}{$cambio_referencia}{$cambio_nombre}{$cambio_color}",
            'ip' => request()->ip()
        ]);

        return back()->with('editado', 'El campo fue editado');

    }





    if($tipo_campo == "calculado"){


        $calculado = CampoCalculado::findOrFail($campo);
        $old_unidad = $calculado->unidad_medida;
        $old_referencia = $calculado->referencia;
        $old_nombre = $calculado->nombre;
        $califica_color = $calculado->resultado_final === 'on' || $old_referencia === 'on';
        $old_color = $calculado->color;
        $calculado->unidad_medida = $request->unidad_medida;
        $calculado->referencia = $request->referencia === 'on' ? 'on' : null;
        if ($request->filled('nombre_campo') && $request->nombre_campo !== $old_nombre) {
            $calculado->nombre = $request->nombre_campo;
        }
        if ($request->filled('color') && preg_match('/^#[0-9a-fA-F]{6}$/', $request->color)) {
            $calculado->color = strtolower($request->color);
        } elseif ($califica_color && !$request->filled('color')) {
            $calculado->color = null;
        }
        $calculado->update();

        $new_referencia = $calculado->referencia;

        $existe = DB::table('indicadores_llenos')
            ->where('id_indicador', $calculado->id_indicador)
            ->where('nombre_campo', $old_nombre)
            ->exists();

        if ($existe) {
            DB::table('indicadores_llenos')
                ->where('id_indicador', $calculado->id_indicador)
                ->where('nombre_campo', $old_nombre)
                ->update([
                    'nombre_campo' => $calculado->nombre,
                    'unidad_medida' => $request->unidad_medida,
                    'referencia' => $new_referencia
            ]);
        }

        $cambio_unidad = " - Unidad: '{$old_unidad}' -> '{$request->unidad_medida}'";
        $cambio_nombre = $calculado->nombre !== $old_nombre
            ? " - Nombre: '{$old_nombre}' -> '{$calculado->nombre}'"
            : '';
        $ref_vieja = $old_referencia ?? 'NULL';
        $ref_nueva = $new_referencia ?? 'NULL';
        $cambio_referencia = (string) $ref_vieja !== (string) $ref_nueva
            ? " - Referencia: '{$ref_vieja}' -> '{$ref_nueva}'"
            : '';
        $color_viejo = $old_color ?? 'NULL';
        $color_nuevo = $calculado->color ?? 'NULL';
        $cambio_color = (string) $color_viejo !== (string) $color_nuevo
            ? " - Color: '{$color_viejo}' -> '{$color_nuevo}'"
            : '';

        LogBalanced::create([
            'autor' => $autor_log,
            'accion' => "update",
            'descripcion' => "Se edito el campo calculado: '{$calculado->nombre}'{$cambio_unidad}{$cambio_referencia}{$cambio_nombre}{$cambio_color}",
            'ip' => request()->ip()
        ]);

        return back()->with('editado', 'El campo fue editado');
    
    }




    return back()->with('error', 'Ocurrio un error desconocido');



}











public function show_indicador_robusto_user(Request $request, Indicador $indicador){

    abort_unless($this->puedeVerIndicadorUsuario($indicador->id), 403);

    //este es para mostrar los datos en el select
   $campos_graficar = IndicadorLleno::where('id_indicador', $indicador->id)->distinct()->pluck('nombre_campo');
  

    $inicio = request()->filled('fecha_inicio')
        ? Carbon::parse(request('fecha_inicio'), config('app.timezone'))
            ->startOfDay()
            ->utc()
        : Carbon::now(config('app.timezone'))
            ->startOfYear()
            ->utc();



    $fin = request()->filled('fecha_fin')
        ? Carbon::parse(request('fecha_fin'), config('app.timezone'))
            //->subMonth()    
            ->endOfDay()
            ->utc()

        : Carbon::now(config('app.timezone'))
            ->endOfYear()
            ->utc();



    //datos para graficar...
    $campo_graficar = $request->campos_a_graficar;
    

    $datos_campo_graficar = IndicadorLleno::where('id_indicador', $indicador->id)->where('nombre_campo', $campo_graficar)->first();

    if(!$datos_campo_graficar){
        $datos_campo_graficar = IndicadorLleno::where('id_indicador', $indicador->id)->where('final', 'on')->first();

    }


    $campo_final = IndicadorLleno::where('id_indicador', $indicador->id)->where('final', 'on')->first();
    $campos_referencia = IndicadorLleno::where('id_indicador', $indicador->id)->where('referencia', 'on')->pluck('nombre_campo');



    // De aqui se obtienen los datos del analisis de datos
    $resultado = $this->calcularTendenciaKPI( $indicador->id, $indicador->meta_esperada, $indicador->tipo_indicador, $inicio, $fin); // o 'mayor_mejor'


    



$graficar = IndicadorLleno::where('id_indicador', $indicador->id)
    ->whereBetween('fecha_periodo', [$inicio, $fin])
    ->where(function ($q) use ($campo_graficar, $campo_final, $campos_referencia) {

        //si el usuario hizo un cambio de campo 
        if (!empty($campo_graficar)) {

            //si el usuario seleccion el campo que se grafica por default
            if($campo_graficar === $campo_final->nombre_campo){

                $q->where('final', 'on')
                ->orWhere('referencia', 'on');

            }

            else{

                if(in_array($campo_graficar, $campos_referencia->toArray())){
                    $q->where('nombre_campo', $campo_graficar);
                }
    
                //si el usuario selecciona un campo diferente
                else{
                    $q->where('nombre_campo', $campo_graficar);
                    
                }

            }
            
        }
         
        //si no hay campo seleccionado, es decir,, lo que se muestra desde el inicio.
        else {

            $q->where('final', 'on')
            ->orWhere('referencia', 'on');

        }

    })
->orderBy('fecha_periodo', 'asc')
->get();






//AQUI VA LA CONDICIONAL QUE VA A CAMBIAR TODO LOS DATOS JOJOJOJ

if(!empty($campo_graficar)){

    
    $info_meses = IndicadorLleno::where('id_indicador', $indicador->id)->where('nombre_campo', $campo_graficar)->whereBetween('fecha_periodo', [$inicio, $fin])->orderBy('fecha_periodo', 'desc')->get();


    $promedios = IndicadorLleno::select(
        DB::raw('YEAR(fecha_periodo) as anio'),
        DB::raw('AVG(informacion_campo) as promedio')
    )
    ->where('nombre_campo', $campo_graficar)
    ->where('id_indicador', $indicador->id)
    ->groupBy(DB::raw('YEAR(fecha_periodo)'))
    ->orderBy('anio')
    ->get();




    //Para sacar la estacionalidad
    $registros = IndicadorLleno::where('id_indicador', $indicador->id)
        ->where('nombre_campo', $campo_graficar)
        ->orderBy('fecha_periodo', 'desc')
        ->get();


    $historico = $registros->map(function ($item) {
            return [
                'mes_num' => Carbon::parse($item->fecha_periodo)->format('m'),
                'mes' => Carbon::parse($item->fecha_periodo)->locale('es')->translatedFormat('F'),
                'anio' => (int) Carbon::parse($item->fecha_periodo)->format('Y'),
                'valor' => (float) $item->informacion_campo
            ];
        })
        ->sortBy('mes_num')
        ->sortBy('anio')
        ->values();


        //para sacar el mejor y el peor mes

        $registros_mejor_peor_mes = IndicadorLleno::where('id_indicador', $indicador->id)
            ->where('nombre_campo', $campo_graficar)
            ->orderBy('fecha_periodo', 'desc')
            ->whereBetween('fecha_periodo', [$inicio, $fin])
            ->get();


        $historico_mejor_peor_mes = $registros_mejor_peor_mes->map(function ($item) {
                return [
                    'mes_num' => Carbon::parse($item->fecha_periodo)->format('m'),
                    'mes' => Carbon::parse($item->fecha_periodo)->locale('es')->translatedFormat('F'),
                    'anio' => (int) Carbon::parse($item->fecha_periodo)->format('Y'),
                    'valor' => (float) $item->informacion_campo
                ];
            })
            ->sortBy('mes_num')
            ->sortBy('anio')
            ->values();

        if($indicador->tipo_indicador == "riesgo"){

            $peor_mes = $historico_mejor_peor_mes->sortByDesc('valor')->first();
            $mejor_mes = $historico_mejor_peor_mes->sortBy('valor')->first();  
        }

        if($indicador->tipo_indicador == "normal"){

            $mejor_mes = $historico_mejor_peor_mes->sortByDesc('valor')->first();
            $peor_mes = $historico_mejor_peor_mes->sortBy('valor')->first();  

        }

        
        
        //para sacar el mejor y el peor mes



// Para sacar la estacionalidad
        $historico = $historico->map(function ($item) use ($historico) {

            $prev = $historico->first(function ($i) use ($item) {
                return $i['mes_num'] === $item['mes_num']
                    && $i['anio'] === ($item['anio'] - 1);
            });

            $item['valor_anterior'] = $prev['valor'] ?? null;

            $item['diferencia'] = $prev
                ? round($item['valor'] - $prev['valor'], 2)
                : null;

            return $item;
        });

        $historico = $historico->sortBy([
            ['anio', 'desc'],
            ['mes_num', 'desc']
        ])->values();
//Para sacar la estacionalidad

}



//CARGA TODOS LOS DATOS POR DEFAULT CON EL CAMPO FINAL COMO REFERENCIA
else{

    //Para mostrar los datos del indicador
    $info_meses = IndicadorLleno::where('id_indicador', $indicador->id)->where('final', 'on')->whereBetween('fecha_periodo', [$inicio, $fin])->orderBy('fecha_periodo', 'desc')->get();

    $promedios = IndicadorLleno::select(
        DB::raw('YEAR(fecha_periodo) as anio'),
        DB::raw('AVG(informacion_campo) as promedio')
    )
    ->where('final', 'on')
    ->where('id_indicador', $indicador->id)
    ->groupBy(DB::raw('YEAR(fecha_periodo)'))
    ->orderBy('anio')
    ->get();

    //Para sacar la estacionalidad
    $registros = IndicadorLleno::where('id_indicador', $indicador->id)
        ->where('final', 'on')
        ->orderBy('fecha_periodo', 'desc')
        ->get();


    $historico = $registros->map(function ($item) {
            return [
                'mes_num' => Carbon::parse($item->fecha_periodo)->format('m'),
                'mes' => Carbon::parse($item->fecha_periodo)->locale('es')->translatedFormat('F'),
                'anio' => (int) Carbon::parse($item->fecha_periodo)->format('Y'),
                'valor' => (float) $item->informacion_campo
            ];
        })
        ->sortBy('mes_num')
        ->sortBy('anio')
        ->values();


        //para sacar el mejor y el peor mes

        $registros_mejor_peor_mes = IndicadorLleno::where('id_indicador', $indicador->id)
            ->where('final', 'on')
            ->orderBy('fecha_periodo', 'desc')
            ->whereBetween('fecha_periodo', [$inicio, $fin])
            ->get();


        $historico_mejor_peor_mes = $registros_mejor_peor_mes->map(function ($item) {
                return [
                    'mes_num' => Carbon::parse($item->fecha_periodo)->format('m'),
                    'mes' => Carbon::parse($item->fecha_periodo)->locale('es')->translatedFormat('F'),
                    'anio' => (int) Carbon::parse($item->fecha_periodo)->format('Y'),
                    'valor' => (float) $item->informacion_campo
                ];
            })
            ->sortBy('mes_num')
            ->sortBy('anio')
            ->values();

        if($indicador->tipo_indicador == "riesgo"){

            $peor_mes = $historico_mejor_peor_mes->sortByDesc('valor')->first();
            $mejor_mes = $historico_mejor_peor_mes->sortBy('valor')->first();  
        }

        if($indicador->tipo_indicador == "normal"){

            $mejor_mes = $historico_mejor_peor_mes->sortByDesc('valor')->first();
            $peor_mes = $historico_mejor_peor_mes->sortBy('valor')->first();  

        }

        




// Para sacar la estacionalidad
        $historico = $historico->map(function ($item) use ($historico) {

            $prev = $historico->first(function ($i) use ($item) {
                return $i['mes_num'] === $item['mes_num']
                    && $i['anio'] === ($item['anio'] - 1);
            });

            $item['valor_anterior'] = $prev['valor'] ?? null;

            $item['diferencia'] = $prev
                ? round($item['valor'] - $prev['valor'], 2)
                : null;

            return $item;
        });

        $historico = $historico->sortBy([
            ['anio', 'desc'],
            ['mes_num', 'desc']
        ])->values();
//Para sacar la estacionalidaD

}
//CARGA TODOS LOS DATOS POR DEFAULT CON EL CAMPO FINAL COMO REFERENCIA






//Aqui va a ir el codigo que me permite consultar los datos del ultimo mes
 $fechas_seleccionar = IndicadorLleno::where('id_indicador', $indicador->id)
    ->where('final', 'on')
    ->distinct()
    ->orderBy('fecha_periodo', 'asc')
    ->pluck('fecha_periodo');
 

 if($request->mostrar_mes){
     $ultimo_mes = IndicadorLleno::where('id_indicador', $indicador->id)->where('fecha_periodo', $request->mostrar_mes)->where('final', 'on')->first();   
 }
 else{
     $ultimo_mes = IndicadorLleno::where('id_indicador', $indicador->id)
        ->where('final', 'on')
        ->orderBy('fecha_periodo', 'desc')
        ->orderBy('id', 'desc')
        ->first();
    
 }



if(!empty($ultimo_mes)){
    $campos_llenos = IndicadorLleno::where('id_movimiento', $ultimo_mes->id_movimiento)->get();
    $adjunto = AdjuntoIndicador::where('id_movimiento', $ultimo_mes->id_movimiento)->first();
}
else{
    $campos_llenos = [];
    $adjunto = null;
}


//Aqui va a ir el codigo que me permite consultar los datos del ultimo mes




//parece que no hace nda
   $registros_tendencia = IndicadorLleno::where('id_indicador', $indicador->id)
        ->where('final', 'on')
        ->orderBy('fecha_periodo', 'asc')
        ->whereBetween('fecha_periodo', [$inicio, $fin])
        ->get();
//parece que no hace nda







//variables para el llenado y borrado de los indicadores

    $campos_vacios = CampoVacio::where('id_indicador', $indicador->id)->get();

    $campos_precargados = CampoPrecargado::where('id_indicador', $indicador->id)->get();

    //obtenemos la ultima fecha en la que se cargo el excel
    $ultima_carga_excel = CampoForaneoInformacion::latest()->first();
    $ultima_carga_indicador = IndicadorLleno::where('id_indicador', $indicador->id)->latest()->first();


//variuables para el llenado y borrado de los indicadores
$bloqueo_llenado = Configuracion::valor('bloqueo_llenado_indicadores', '0');

$activo_fecha_periodo = $this->periodoManualActivoParaUsuario();

//el periodo manual esta por encima del bloqueo global de llenado
if ($activo_fecha_periodo === '1') {
    $bloqueo_llenado = '0';
}

    $periodo_llenado = Carbon::now(config('app.timezone'))->subMonth()->format('Y-m');
    $ya_llenado_periodo = IndicadorLleno::where('id_indicador', $indicador->id)
        ->where('final', 'on')
        ->whereRaw("DATE_FORMAT(fecha_periodo, '%Y-%m') = ?", [$periodo_llenado])
        ->exists();

    //datos para la grafica de pie (campos con final on y referencia on dentro del rango de fechas)
    $pie_final_referencia = $this->datosPieFinalReferencia($indicador, $inicio, $fin);




    return view('user.indicador_robusto', compact('indicador', 'info_meses', 'promedios', 'graficar', 'historico', 'resultado', 'mejor_mes', 'peor_mes', 'campos_graficar', 'campo_graficar','datos_campo_graficar', 'ultimo_mes', 'fechas_seleccionar', 'campos_llenos','campos_vacios', 'campos_precargados', 'ultima_carga_excel', 'ultima_carga_indicador', 'bloqueo_llenado', 'activo_fecha_periodo', 'ya_llenado_periodo', 'adjunto', 'pie_final_referencia' ));

}
















    //retornando los indicadores a la 
    
    
public function show_indicador_user(Request $request,  Indicador $indicador){

    abort_unless($this->puedeVerIndicadorUsuario($indicador->id), 403);

    $inicio = request()->filled('fecha_inicio')
        ? Carbon::parse(request('fecha_inicio'), config('app.timezone'))
            ->startOfDay()
            ->utc()
        : Carbon::now(config('app.timezone'))
            //->subMonth()
            ->startOfYear()
            ->utc();

    //$inicio = "2025-01-01T06:00:00.000000Z";

    $fin = request()->filled('fecha_fin')
        ? Carbon::parse(request('fecha_fin'), config('app.timezone'))
            //->subMonth()    
            ->endOfDay()
            ->utc()

        : Carbon::now(config('app.timezone'))
            ->endOfYear()
            ->utc();


    
    //obtenemos la ultima fecha en la que se cargo el excel
    $ultima_carga_excel = CampoForaneoInformacion::latest()->first();
    $ultima_carga_indicador = IndicadorLleno::where('id_indicador', $indicador->id)->latest()->first();


    //le mandamos los admins para que les envie el correo de que ya se lleno el indicador
    //$correos = Admin::pluck('email')->toArray();
    
    //array_push($correos, Auth::user()->email);

    //CONSULTA DE LOS CAMPOS
    //se consultan en la vista para que el usuario los rellene
   $campos_vacios = CampoVacio::where('id_indicador', $indicador->id)->get();

    //se consultan en la vista para que el usuario los vea
   $campos_llenos = CampoPrecargado::with('InformacionInputPrecargado')->where('id_indicador', $indicador->id)->get();

    //esta es la consulta que me va a dar el arreglo para hacer los iclos y realizar las operaciones.
    $campos_calculados = CampoCalculado::with('campo_involucrado')->where('id_indicador', $indicador->id)->where(function ($q) {
            $q->whereNull('resultado_final')
            ->orWhere('resultado_final', '');
        })->orderBy('created_at', 'ASC')->get();

    


    //aqui hay un desmadre, combino todos los campos y les asigno un ID
    $campos_unidos = $campos_vacios->concat($campos_llenos)
                                    ->concat($campos_calculados)
                                    ->sortBy('created_at')
                                    ->values()
                                    ->map(function($item, $index){
                                    $item->id_nuevo = $index + 1; //con esto empezara en 1
                                    return $item;
    });
    //para poder hacer las opreaciones tengo que consultar todo.





   $datos = IndicadorLleno::where('id_indicador', $indicador->id)->whereBetween('fecha_periodo', [$inicio, $fin])->get();

    $grupos = $datos->groupBy('id_movimiento')->sortKeysDesc();

    
    //se consultan las metas directo de la tabla del indicador para tenerlas actualizadas
    $meta_minima_general = $indicador->meta_minima;
    $meta_maxima_general = $indicador->meta_esperada;
    
    
    
    
    //Se consulta el campo de resultado final.
    $campo_resultado_final = CampoCalculado::where('id_indicador', $indicador->id)->whereNotNull('resultado_final')->where('resultado_final', '!=', '')->first();

    //datos para graficar...
    $graficar = IndicadorLleno::where('id_indicador', $indicador->id)
        ->whereBetween('fecha_periodo', [$inicio, $fin])
        ->where(function ($q) {
            $q->where('final', 'on')
            ->orWhere('referencia', 'on');
        })
        ->orderBy('created_at')
        ->get();

    $tipo_indicador = $indicador->tipo_indicador;

    
    $promedios = IndicadorLleno::select(
    DB::raw('YEAR(fecha_periodo) as anio'),
    DB::raw('AVG(informacion_campo) as promedio')
    )
    ->where('final', 'on')
    ->where('id_indicador', $indicador->id)
    ->groupBy(DB::raw('YEAR(fecha_periodo)'))
    ->orderBy('anio')
    ->get();


    //Para mostrar los datos del indicador
    $info_meses = IndicadorLleno::where('id_indicador', $indicador->id)->where('final', 'on')->whereBetween('fecha_periodo', [$inicio, $fin])->orderBy('fecha_periodo', 'desc')->get();

    $bloqueo_llenado = Configuracion::valor('bloqueo_llenado_indicadores', '0');

    //el periodo manual esta por encima del bloqueo global de llenado
    if ($this->periodoManualActivoParaUsuario() === '1') {
        $bloqueo_llenado = '0';
    }

    $periodo_llenado = Carbon::now(config('app.timezone'))->subMonth()->format('Y-m');
    $ya_llenado_periodo = IndicadorLleno::where('id_indicador', $indicador->id)
        ->where('final', 'on')
        ->whereRaw("DATE_FORMAT(fecha_periodo, '%Y-%m') = ?", [$periodo_llenado])
        ->exists();

    return view('user.indicador', compact('indicador', 'campos_calculados', 'campos_llenos', 'campos_unidos', 'campo_resultado_final', 'campos_vacios', 'grupos', 'graficar', 'meta_minima_general', 'meta_maxima_general', 'tipo_indicador', 'ultima_carga_excel', 'ultima_carga_indicador', 'promedios', 'info_meses', 'bloqueo_llenado', 'ya_llenado_periodo'));

    
}//cierra el metodo de show_indicador_user








public function input_porcentaje_guardar(Request $request, Indicador $indicador){

   $autor_log = 'Id: '.auth()->guard('admin')->user()->id.' - '.auth()->guard('admin')->user()->nombre .' - '. $puesto_autor = auth()->guard('admin')->user()->puesto;
   $autor = auth()->guard('admin')->user()->nombre .' - '. $puesto_autor = auth()->guard('admin')->user()->puesto;
    


    if($request->resultado_final){

        $comprobacion = CampoCalculado::where('id_indicador', $indicador->id)
            ->whereNotNull('resultado_final')
            ->where('resultado_final', '!=', '')
            ->get();
            
        
        if(!$comprobacion->isEmpty()){
            return back()->with('error_input', 'Ya extiste un campo de resultado final en este indicador, por lo que no se puede crear otro. Thanks!');
        }

    }






    if(count($request->input_porcentaje) < 2 ) return back()->with("error", "Debe agregregar un par de campos");


    $contador = count($request->input_porcentaje);
    $id_input = Date('ydmHis').rand(0,100);





    $campo_calculado = CampoCalculado::create([

        "nombre" => $request->nombre,
        "id_input" => $id_input,
        "autor" => $autor,
        "tipo" => "number",
        "operacion" => "porcentaje",
        "resultado_final" => $request->resultado_final,
        "referencia" => $request->referencia,
        "id_indicador" => $indicador->id,
        "descripcion" => $request->descripcion,
        "unidad_medida" => 'porcentaje'

    ]);




    for($i=0; $i < $contador; $i++){
        
        CampoInvolucrado::create([
            "id_input" => $request->input_porcentaje[$i],
            "tipo" => "number",
            "posicion" => $i,
            "id_input_calculado" => $campo_calculado->id
        ]);

    }



    LogBalanced::create([
        'autor' => $autor_log,
        'accion' => "add",
        'descripcion' => "Se agrego campo calculado de porcentaje: '{$campo_calculado->nombre}' al indicador (ID: {$indicador->id})",
        'ip' => request()->ip()
    ]);

    return back()->with("success", "El campo de porcentaje ha sido creado");


}



public function input_resta_guardar(Request $request, Indicador $indicador){



    $autor_log = 'Id: '.auth()->guard('admin')->user()->id.' - '.auth()->guard('admin')->user()->nombre .' - '. $puesto_autor = auth()->guard('admin')->user()->puesto;
    $autor = auth()->guard('admin')->user()->nombre .' - '. $puesto_autor = auth()->guard('admin')->user()->puesto;


    if($request->resultado_final){

        $comprobacion = CampoCalculado::where('id_indicador', $indicador->id)
                        ->whereNotNull('resultado_final')
                        ->where('resultado_final', '!=', '')
                        ->get();

        if(!$comprobacion->isEmpty()){

            return back()->with("error_input", "Ya existe un campo final en este indicador!");
        
        }

    }

    if(count($request->input_resta) < 2 ) return back()->with("error", "Se deben agregar dos campos!");


    $id_input = Date('ydmHis').rand(0,100);

    $campo_calculado = CampoCalculado::create([

            "nombre" => $request->nombre_campo_resta,
            "id_input" => $id_input,
            "autor" => $autor,
            "tipo" => "number",
            "operacion" => "resta",
            "resultado_final" => $request->resultado_final,
            "referencia" => $request->referencia,
            "id_indicador" => $indicador->id,
            "unidad_medida" => $request->unidad_medida,
            "descripcion" => $request->descripcion

    ]);


    CampoInvolucrado::create([

        "id_input" => $request->input_resta[0],
        "tipo" => "number",
        "id_input_calculado" => $campo_calculado->id,
        "posicion" => "0"

    ]);


    CampoInvolucrado::create([

        "id_input" => $request->input_resta[1],
        "tipo" => "number",
        "id_input_calculado" => $campo_calculado->id,
        "posicion" => "1"

    ]);

    LogBalanced::create([
        'autor' => $autor_log,
        'accion' => "add",
        'descripcion' => "Se creo el campo calculado (resta): '{$request->nombre_campo_resta}' (ID: {$campo_calculado->id}) en el indicador: {$indicador->nombre}",
        'ip' => request()->ip() 
    ]);

    return back()->with("success", "Se agrego el campo de resta!");






}









public function input_division_guardar(Request $request, Indicador $indicador){



       $autor_log = 'Id: '.auth()->guard('admin')->user()->id.' - '.auth()->guard('admin')->user()->nombre .' - '. $puesto_autor = auth()->guard('admin')->user()->puesto;
       $autor = auth()->guard('admin')->user()->nombre .' - '. $puesto_autor = auth()->guard('admin')->user()->puesto;


    //COMPROBACION DEL CAMPO FINAL, SI YA HAY UN CAMPO FINAL NO SE PODRA AGREGAR OTRO
    if($request->resultado_final){

        $comprobacion = CampoCalculado::where('id_indicador', $indicador->id)
                        ->whereNotNull('resultado_final')
                        ->where('resultado_final', '!=', '')
                        ->get();

        if(!$comprobacion->isEmpty()){

            return back()->with('error_input', 'Ya existe un campo final en este indicador!');

        }

    }


    //COMPROBACION PARA QUE VENGAN DOS CAMPOS POR LO MENOS
    if(count($request->input_division) < 2 ) return back()->with('error', 'Se deben agregar un par de campos');

    $id_input  = Date('ydmHis').rand(0,100);

    
    $campo_calculado = CampoCalculado::create([

        "nombre" => $request->nombre_campo_division,
        "id_input" => $id_input,
        "autor" => $autor,
        "tipo" => "number",
        "operacion" => "division",
        "referencia" => $request->referencia,
        "resultado_final" => $request->resultado_final,
        "id_indicador" => $indicador->id,
        "unidad_medida" => $request->unidad_medida,
        "descripcion" => $request->descripcion

    ]);


    //En lugar del for voy a hacerlo a mano ya que sol son dos campos y necesito diferenciar entre el primero y el segundo

    
    CampoInvolucrado::create([

        "id_input" => $request->input_division[0],
        "tipo" => "number",
        "id_input_calculado" => $campo_calculado->id,
        "posicion" => "0"

    ]);


    CampoInvolucrado::create([

        "id_input" => $request->input_division[1],
        "tipo" => "number",
        "id_input_calculado" => $campo_calculado->id,
        "posicion" => "1"

    ]);

    LogBalanced::create([
        'autor' => $autor_log,
        'accion' => "add",
        'descripcion' => "Se creo el campo calculado (división): '{$request->nombre_campo_division}' (ID: {$campo_calculado->id}) en el indicador: {$indicador->nombre}",
        'ip' => request()->ip() 
    ]);

    return back()->with("success", "Se a creado el nuevo campo de división");

}




public function input_suma_guardar(Request $request, Indicador $indicador){



    $autor_log = 'Id: '.auth()->guard('admin')->user()->id.' - '.auth()->guard('admin')->user()->nombre .' - '. $puesto_autor = auth()->guard('admin')->user()->puesto;
    $autor = auth()->guard('admin')->user()->nombre .' - '. $puesto_autor = auth()->guard('admin')->user()->puesto;



if($request->resultado_final){

    $comprobacion = CampoCalculado::where('id_indicador', $indicador->id)
                    ->whereNotNull('resultado_final')
                    ->where('resultado_final', '!=', '')
                    ->get();

    if(!$comprobacion->isEmpty()){
        
        return back()->with('error_input', 'Ya existe un campo final en este indicador.');
        
    } 
}



if( count($request->input_suma) < 2) return back()->with('error', 'Se debe agregar por lo menos dos campos!');

    $contador = count($request->input_suma);
    $id_input = Date('ydmHis').rand(0,100);



    $campo_calculado = CampoCalculado::create([

        "nombre" => $request->nombre_campo_suma,
        "id_input" => $id_input,
        "tipo" => "number",
        "autor" => $autor,
        "operacion" => "suma",
        "referencia" => $request->referencia,
        "resultado_final" => $request->resultado_final,
        "id_indicador" => $indicador->id,
        "unidad_medida" => $request->unidad_medida,
        "descripcion" => $request->descripcion


    ]);


    for($i=0; $i < $contador; $i++){

        CampoInvolucrado::create([

            "id_input" => $request->input_suma[$i],
            "tipo" => "number",
            "id_input_calculado" => $campo_calculado->id

        ]);

    }

    LogBalanced::create([
        'autor' => $autor_log,
        'accion' => "add",
        'descripcion' => "Se creo el campo calculado (suma): '{$request->nombre_campo_suma}' (ID: {$campo_calculado->id}) en el indicador: {$indicador->nombre}",
        'ip' => request()->ip() 
    ]);


    return back()->with("success", "Se a creado el nuevo campo de suma");



}


public function input_multiplicacion_guardar(Request $request, Indicador $indicador){


       $autor_log = 'Id: '.auth()->guard('admin')->user()->id.' - '.auth()->guard('admin')->user()->nombre .' - '. $puesto_autor = auth()->guard('admin')->user()->puesto;
       $autor = auth()->guard('admin')->user()->nombre .' - '. $puesto_autor = auth()->guard('admin')->user()->puesto;



    if($request->resultado_final){

        $comprobacion = CampoCalculado::where('id_indicador', $indicador->id)
                        ->whereNotNull('resultado_final')
                        ->where('resultado_final', '!=','')
                        ->get();


        if(!$comprobacion->isEmpty()){
    
            return back()->with('error_input', 'Ya existe un campo resultado en este indicador.');
    
        }

    }


    //validando que no venga vacio
    if(count($request->input_multiplicado) < 2) return back()->with("error", 'Se debe poner por lo menos un par de campos');

    $contador = count($request->input_multiplicado);

    $id_input = Date('ydmHis').rand(0,100);


    //se crea el nuevo campo calculado, este campo contendra la informacion de todos los campos que los componen, es decir, despues de crear este campo vamos a  crear los registros de los campos involucrados con este campo calculado.

    
    $campo_calculado = CampoCalculado::create([

        "nombre" => $request->nombre_campo_multiplicacion,
        "id_input" => $id_input,
        "tipo" => "number",
        "autor" => $autor,
        "operacion" => "multiplicacion",
        "referencia" => $request->referencia,
        "resultado_final" => $request->resultado_final,
        "id_indicador" => $indicador->id,
        "unidad_medida" => $request->unidad_medida,
        "descripcion" => $request->descripcion

    ]);

    


    for($i=0; $i<$contador; $i++){

        CampoInvolucrado::create([

            "id_input" => $request->input_multiplicado[$i],
            "tipo" => "number",
            "id_input_calculado" => $campo_calculado->id

        ]);

    }

    LogBalanced::create([
        'autor' => $autor_log,
        'accion' => "add",
        'descripcion' => "Se creo el campo calculado (multiplicación): '{$request->nombre_campo_multiplicacion}' (ID: {$campo_calculado->id}) en el indicador: {$indicador->nombre}",
        'ip' => request()->ip() 
    ]);

    return back()->with("success", "Se a creado el nuevo campo de multiplicación");


}





public function input_promedio_guardar(Request $request, Indicador $indicador){

    $autor_log = 'Id: '.auth()->guard('admin')->user()->id.' - '.auth()->guard('admin')->user()->nombre .' - '. $puesto_autor = auth()->guard('admin')->user()->puesto;
    $autor = auth()->guard('admin')->user()->nombre .' - '. $puesto_autor = auth()->guard('admin')->user()->puesto;

    //aqui se hace la verificación si el campo combinado de promedio qued marcado como campo final
    if($request->resultado_final){

       $comprobacion = CampoCalculado::where('id_indicador', $indicador->id)
            ->whereNotNull('resultado_final')
            ->where('resultado_final', '!=', '')
            ->get();
   

        //Se necesita comprobar que en el indicador no haya mas Campos que sean Resultado Final
        //creo que aqui ya hice esa validación, soy un crack ya habia avanzado algo
        if(!$comprobacion->isEmpty() ){

            return back()->with('error_input', 'Ya existe un campo de resultado final en este indicador, por lo que no se puede crear otro.' );
        
        }

    }


    if(count($request->input_promedio) < 2) return back()->with("error", 'Debe agregar almenos un par de campos');
    //termina el bloque de comprobacion del campo final


    // Tremendo, parece que ya tengo un poco de logic implementada
       //contara los inputs que vienen y creara el ciclo para mandarlos a CamposInvolucrados.
       $contador = count($request->input_promedio);
        

       //Sacando el ID para el campo y se pueda gestionar el el combinados de campos al crear nuevos
       $id_input = Date('ydmHis').rand(0,100);
       //Sacando el ID para el campo y se pueda gestionar el el combinados de campos al crear nuevos
        
        
        $campo_calculado = CampoCalculado::create([
            
            "nombre" => $request->nombre,
            "id_input" => $id_input,
            "tipo" => "number",
            "autor" => $autor,
            "operacion" => "promedio",
            "resultado_final" => $request->resultado_final, 
            "referencia" => $request->referencia,
            "id_indicador" => $indicador->id,
            "unidad_medida" => $request->unidad_medida,
            "descripcion" => $request->descripcion,
        ]);

        
        //Este ciclo manda todos los datos de los campos involucrados.
        for($i=0; $i < $contador; $i++){
            
            CampoInvolucrado::create([
                
                "id_input" => $request->input_promedio[$i],
                "tipo" => "number",
                "id_input_calculado" => $campo_calculado->id,
                "posicion" => $i
            ]);
            
        }

        LogBalanced::create([
            'autor' => $autor_log,
            'accion' => "add",
            'descripcion' => "Se creo el campo calculado (promedio): '{$request->nombre}' (ID: {$campo_calculado->id}) en el indicador: {$indicador->nombre}",
            'ip' => request()->ip() 
        ]);

        return back()->with('success', 'El nuevo campo de promedio a sido creado!');
        
}






public function lista_indicadores_admin(Departamento $departamento){


//manda la fechas a el select que esta en la viues lista_indicadores
$fechas_seleccionar = IndicadorLleno::where('final', 'on')
    ->selectRaw("DATE_FORMAT(fecha_periodo, '%Y-%m') as periodo")
    ->distinct()
    ->orderBy('periodo')
    ->pluck('periodo');


//FINALIZA PRUEBAS  PARA LO DE LAS GRAFICAS
$indicadores = Indicador::with('indicadorLleno')->where('id_departamento', $departamento->id)->get();
//Este codigo es para sacar el cumplimiento normativo

$hoy = Carbon::now(config('app.timezone'));
$finPeriodo = $hoy->copy()->startOfMonth()->subMonthNoOverflow()->endOfMonth();
$inicioPeriodo = $finPeriodo->copy()->startOfYear();
$periodoAnio = $finPeriodo->year;
$mostrarComparativoAnioAnterior = $hoy->month >= 2;
$mesesPeriodo = collect();
$mesesEtiquetas = collect();

for ($fecha = $inicioPeriodo->copy(); $fecha->lte($finPeriodo); $fecha->addMonth()) {
    $claveMes = $fecha->format('m-y');
    $mesesPeriodo->push($claveMes);
    $mesesEtiquetas->put(
        $claveMes,
        rtrim(strtolower($fecha->copy()->locale(app()->getLocale())->translatedFormat('M')), '.')
    );
}

$totalMesesPeriodo = $mesesPeriodo->count();
$etiquetaInicioPeriodo = rtrim(strtolower($inicioPeriodo->copy()->locale(app()->getLocale())->translatedFormat('M')), '.');
$etiquetaFinPeriodo = rtrim(strtolower($finPeriodo->copy()->locale(app()->getLocale())->translatedFormat('M')), '.');
$periodo_etiqueta = $inicioPeriodo->isSameMonth($finPeriodo)
    ? $etiquetaFinPeriodo . ' ' . $finPeriodo->year
    : $etiquetaInicioPeriodo . '–' . $etiquetaFinPeriodo . ' ' . $finPeriodo->year;

$indicadores->each(function ($indicador) use ($inicioPeriodo, $finPeriodo, $totalMesesPeriodo) {
    $registros = $indicador->indicadorLleno
        ->filter(function ($registro) use ($inicioPeriodo, $finPeriodo) {
            if ($registro->final !== 'on' || !$registro->fecha_periodo) {
                return false;
            }

            return $registro->fecha_periodo->betweenIncluded($inicioPeriodo, $finPeriodo);
        })
        ->sortBy(fn ($registro) => $registro->fecha_periodo->timestamp * 100000 + $registro->id);

    $registrosMensuales = $registros
        ->groupBy(fn ($registro) => $registro->fecha_periodo->format('Y-m'))
        ->map(fn ($items) => $items->last())
        ->values();

    $valores = $registrosMensuales->map(fn ($registro) => (float) $registro->informacion_campo);

    $indicador->promedio_periodo_capturado = $totalMesesPeriodo > 0
        ? round($valores->sum() / $totalMesesPeriodo, 2)
        : 0;

    $promedio = (float) $indicador->promedio_periodo_capturado;

    if ($indicador->variacion === 'on') {
        $indicador->estado_promedio = ($promedio >= $indicador->meta_esperada - $indicador->meta_minima
            && $promedio <= $indicador->meta_esperada + $indicador->meta_minima) ? 'ok' : 'mal';
    } elseif ($indicador->tipo_indicador === 'riesgo') {
        $indicador->estado_promedio = $promedio < $indicador->meta_minima ? 'ok' : 'mal';
    } else {
        $indicador->estado_promedio = $promedio > $indicador->meta_minima ? 'ok' : 'mal';
    }
});

$normas = DB::table('apartado_norma as an')
    ->join('norma as n', 'an.id_norma', '=', 'n.id')
    ->join('departamentos as d', 'n.id_departamento', '=', 'd.id')
    ->where('d.id', $departamento->id)
    ->select(
        'n.*',
        DB::raw('COUNT(DISTINCT an.id) as total_apartados')
    )
    ->groupBy(
        'n.id',
        'n.nombre',
        'n.descripcion',
        'n.meta_minima',
        'n.meta_esperada',
        'n.ponderacion',
        'n.planta',
        'n.autor',
        'n.tipo_regulacion',
        'n.ponderacion_norma',
        'n.id_objetivo_perspectiva',
        'n.id_departamento',
        'n.created_at',
        'n.updated_at'
    )
    ->get();

$cumplimientosPorNorma = DB::table('cumplimiento_norma as cn')
    ->join('apartado_norma as an', 'cn.id_apartado_norma', '=', 'an.id')
    ->join('norma as n', 'an.id_norma', '=', 'n.id')
    ->where('n.id_departamento', $departamento->id)
    ->whereIn('cn.mes', $mesesPeriodo->all())
    ->select('an.id_norma', 'cn.mes', DB::raw('COUNT(DISTINCT cn.id_apartado_norma) as cumplidos'))
    ->groupBy('an.id_norma', 'cn.mes')
    ->get()
    ->groupBy('id_norma');

$normas->each(function ($norma) use ($cumplimientosPorNorma, $totalMesesPeriodo) {
    $cumplimientos = $cumplimientosPorNorma->get($norma->id, collect());
    $cumplidos = (int) $cumplimientos->sum('cumplidos');
    $totalApartados = (int) $norma->total_apartados;
    $norma->meses_evaluados = $totalMesesPeriodo;
    $norma->meses_con_datos = $cumplimientos->count();

    $norma->porcentaje_promedio = ($totalApartados > 0 && $totalMesesPeriodo > 0)
        ? round(($cumplidos / ($totalApartados * $totalMesesPeriodo)) * 100, 2)
        : 0;
});

$mesAnterior = $hoy->copy()->subMonthNoOverflow();
$claveMesAnterior = $mesAnterior->format('m-y');
$etiquetaMesAnterior = rtrim(strtolower($mesAnterior->copy()->locale(app()->getLocale())->translatedFormat('F Y')), '.');

$normas->each(function ($norma) use ($cumplimientosPorNorma, $claveMesAnterior) {
    $cumplimientos = $cumplimientosPorNorma->get($norma->id, collect());
    $registro = $cumplimientos->firstWhere('mes', $claveMesAnterior);
    $cumplidos = $registro ? (int) $registro->cumplidos : 0;
    $totalApartados = (int) $norma->total_apartados;

    $norma->mes_anterior_con_datos = (bool) $registro;
    $norma->apartados_cumplidos_mes_anterior = $cumplidos;
    $norma->porcentaje_mes_anterior = $totalApartados > 0
        ? round(($cumplidos / $totalApartados) * 100, 2)
        : 0;
});

$promedioNormasMesAnterior = $normas->isEmpty()
    ? 0
    : round($normas->avg('porcentaje_mes_anterior'), 2);
$hayDatosNormasMesAnterior = $normas->contains(fn ($norma) => $norma->mes_anterior_con_datos);
$normasConDatosMesAnterior = $normas->where('mes_anterior_con_datos', true)->count();

$mesesConDatos = $cumplimientosPorNorma
    ->flatMap(fn ($cumplimientos) => $cumplimientos->pluck('mes'))
    ->unique();

$promediosNormasMes = $mesesPeriodo
    ->map(function ($mes) use ($normas, $cumplimientosPorNorma, $mesesEtiquetas, $mesesConDatos) {
        $tieneRegistros = $mesesConDatos->contains($mes);
        $porcentaje = null;

        if ($tieneRegistros) {
            $valores = $normas->map(function ($norma) use ($cumplimientosPorNorma, $mes) {
                $cumplimientos = $cumplimientosPorNorma->get($norma->id, collect());
                $registro = $cumplimientos->firstWhere('mes', $mes);
                $totalApartados = (int) $norma->total_apartados;

                return ($registro && $totalApartados > 0)
                    ? ((int) $registro->cumplidos / $totalApartados) * 100
                    : 0;
            });

            $porcentaje = $normas->isEmpty() ? 0 : round($valores->avg(), 2);
        }

        return [
            'clave' => $mes,
            'label' => $mesesEtiquetas->get($mes, $mes),
            'porcentaje' => $porcentaje,
            'tiene_registros' => $tieneRegistros,
        ];
    })
    ->values();

$promedioNormasAnio = $normas->isEmpty()
    ? 0
    : round($normas->avg('porcentaje_promedio'), 2);

$hayDatosNormasPeriodo = $mesesConDatos->isNotEmpty();
$anioAnterior = $periodoAnio - 1;
$inicioAnioAnterior = Carbon::create($anioAnterior, 1, 1, 0, 0, 0, config('app.timezone'))->startOfYear();
$finAnioAnterior = $inicioAnioAnterior->copy()->endOfYear();
$mesesAnioAnterior = collect();

for ($fecha = $inicioAnioAnterior->copy(); $fecha->lte($finAnioAnterior); $fecha->addMonth()) {
    $mesesAnioAnterior->push($fecha->format('m-y'));
}

$totalMesesAnioAnterior = $mesesAnioAnterior->count();
$cumplimientosPorNormaAnioAnterior = DB::table('cumplimiento_norma as cn')
    ->join('apartado_norma as an', 'cn.id_apartado_norma', '=', 'an.id')
    ->join('norma as n', 'an.id_norma', '=', 'n.id')
    ->where('n.id_departamento', $departamento->id)
    ->whereIn('cn.mes', $mesesAnioAnterior->all())
    ->select('an.id_norma', 'cn.mes', DB::raw('COUNT(DISTINCT cn.id_apartado_norma) as cumplidos'))
    ->groupBy('an.id_norma', 'cn.mes')
    ->get()
    ->groupBy('id_norma');

$promediosNormasAnioAnterior = $normas->map(function ($norma) use ($cumplimientosPorNormaAnioAnterior, $totalMesesAnioAnterior) {
    $cumplimientos = $cumplimientosPorNormaAnioAnterior->get($norma->id, collect());
    $cumplidos = (int) $cumplimientos->sum('cumplidos');
    $totalApartados = (int) $norma->total_apartados;

    return [
        'porcentaje_promedio' => ($totalApartados > 0 && $totalMesesAnioAnterior > 0)
            ? round(($cumplidos / ($totalApartados * $totalMesesAnioAnterior)) * 100, 2)
            : 0,
        'meses_con_datos' => $cumplimientos->count(),
    ];
});

$hayDatosNormasAnioAnterior = $promediosNormasAnioAnterior
    ->contains(fn ($norma) => $norma['meses_con_datos'] > 0);
$promedioNormasAnioAnterior = $promediosNormasAnioAnterior->isEmpty()
    ? 0
    : round($promediosNormasAnioAnterior->pluck('porcentaje_promedio')->avg(), 2);




//CODIGO QUE ME AYUDA A MOSTRAR EL CUMPLIMIENTO DE LAS ENCUESTAS
 $encuestas = DB::table('encuestas as e')
    ->leftJoin('preguntas as p', function ($join) {
        $join->on('p.id_encuesta', '=', 'e.id')
             ->where('p.cuantificable', 1);
    })
    ->leftJoin('respuestas as r', 'r.id_pregunta', '=', 'p.id')
    ->where('e.id_departamento', $departamento->id)
    ->select(
        'e.id',
        'e.nombre',
        DB::raw('MAX(e.meta_minima) as meta_minima'),
        DB::raw('MAX(e.meta_esperada) as meta_esperada'),
        DB::raw('COALESCE(ROUND((AVG(r.respuesta) / 10) * 100, 2), 0) as porcentaje_cumplimiento')
    )
    ->groupBy('e.id', 'e.nombre')
    ->get();

//CODIGO QUE ME AYUDA A MOSTRAR EL CUMPLIMIENTO DE LAS ENCUESTAS


 return view('admin.lista_indicadores', compact('indicadores', 'departamento', 'encuestas', 'normas', 'fechas_seleccionar', 'periodo_etiqueta', 'promediosNormasMes', 'promedioNormasAnio', 'periodoAnio', 'anioAnterior', 'promedioNormasAnioAnterior', 'hayDatosNormasAnioAnterior', 'hayDatosNormasPeriodo', 'mostrarComparativoAnioAnterior', 'etiquetaMesAnterior', 'promedioNormasMesAnterior', 'hayDatosNormasMesAnterior', 'normasConDatosMesAnterior'));

}









public function indicador_lleno_show_admin(Indicador $indicador){

        
    $tipo_indicador = $indicador->tipo_indicador;

    //fehcas de filtrado, si request->fecha_inicio trae algo lo pone en la variable inicio si no deja aa inicio como el inicio del año.
    //se convirtieron las fechas a UTC para que coincidieran con el registro de busqueda.
    $inicio = request()->filled('fecha_inicio')
        ? Carbon::parse(request('fecha_inicio'), config('app.timezone'))
            ->startOfDay()
            ->utc()
        : Carbon::now(config('app.timezone'))
            //->subMonth()
            ->startOfYear()
            ->utc();

    $fin = request()->filled('fecha_fin')
        ? Carbon::parse(request('fecha_fin'), config('app.timezone'))
            //->subMonth()    
            ->endOfDay()
            ->utc()

        : Carbon::now(config('app.timezone'))
            ->endOfYear()
            ->utc();


    //Para lgraficar los datos del indicador
    IndicadorLleno::where('id_indicador', $indicador->id)->where('final', 'on')->get();




    $graficar = IndicadorLleno::where('id_indicador', $indicador->id)
        ->whereBetween('fecha_periodo', [$inicio, $fin])
        ->where(function ($q) {
            $q->where('final', 'on')
            ->orWhere('referencia', 'on');
        })
        ->orderBy('created_at')
        ->get();





    //para graficar os datos del indicaor


    //Para mostrar los datos del indicador
     $datos = IndicadorLleno::where('id_indicador', $indicador->id)->whereBetween('fecha_periodo', [$inicio, $fin])->get();

     $info_meses = IndicadorLleno::where('id_indicador', $indicador->id)->where('final', 'on')->whereBetween('fecha_periodo', [$inicio, $fin])->orderBy('fecha_periodo', 'asc')->get();



    $promedios = IndicadorLleno::select(
        DB::raw('YEAR(fecha_periodo) as anio'),
        DB::raw('AVG(informacion_campo) as promedio')
    )
    ->where('final', 'on')
    ->where('id_indicador', $indicador->id)
    ->groupBy(DB::raw('YEAR(fecha_periodo)'))
    ->orderBy('anio')
    ->get();
    
    $grupos = $datos->groupBy('id_movimiento')->sortByDesc(function ($items) {
        return $items->first()->fecha_periodo;
    });

 
    //Se consulta el campo de resultado final.

    $campo_resultado_final = CampoCalculado::where('id_indicador', $indicador->id)->whereNotNull('resultado_final')->where('resultado_final', '!=', '')->first();
    //Para mostrar los datos el indicador

    $campos_llenos = CampoPrecargado::where('id_indicador', $indicador->id)->get();


    return view('admin.indicador_lleno_detalle', compact('indicador', 'campos_llenos', 'graficar', 'datos', 'grupos', 'indicador', 'tipo_indicador', 'promedios', 'info_meses'));


}


//aui empieza el codigo para el llenado de indicadores
public function llenado_informacion_indicadores(Indicador $indicador, Request $request){
    
    abort_unless($this->puedeVerIndicadorUsuario($indicador->id), 403);

    //fechas usadas para el llenado de indicadores del año ´pasado:
    $fecha_periodo_manual = $this->periodoManualActivoParaUsuario();

    if ($fecha_periodo_manual === '1' && $request->filled('fecha_periodo')) {
        $fecha_periodo = Carbon::parse($request->fecha_periodo);
    } else {
        $fecha_periodo = Carbon::now()->subMonth();
    }

    $created_at = $fecha_periodo;


    $bloqueo_llenado = Configuracion::valor('bloqueo_llenado_indicadores', '0');

    if ($bloqueo_llenado === '1' && $this->periodoManualActivoParaUsuario() !== '1') {
        return back()->withErrors(['bloqueo_llenado' => 'El llenado de indicadores está bloqueado por el admin.']);
    }


    $mes_capturado = IndicadorLleno::where('id_indicador', $indicador->id)
        ->whereRaw("DATE_FORMAT(fecha_periodo, '%Y-%m') = ?", [$fecha_periodo->format('Y-m')])
        ->exists();

    if ($mes_capturado) {
        return back()->withErrors(['mes_capturado' => 'El periodo ' . $fecha_periodo->translatedFormat('F Y') . ' ya fue capturado para este indicador.']);
    }


    $nombre_usuario = auth()->user()->name;
    $year = $fecha_periodo->year;
    $mes = $fecha_periodo->translatedFormat('F');

    //esta es la fechsa periodo que se debe usar en el llenado original de los indicadores.
    $fecha_periodo_original = $fecha_periodo;

    //$id_movimiento = (string) Str::ulid();

     $id_movimiento = str_replace(':', '',str_replace(' ','',Carbon::now().'-'.random_int(0, 5000000))); //exagere un poquis, pero para que no de error


    //validando la insercion de datos

        $request->validate([

            "informacion_indicador" => "required",
            "id_input" => "required",
            "id_input_vacio" => "required",
            "tipo_input" => "required",
            "fecha_periodo" => "nullable|date",
            "archivo_adjunto" => "nullable|file|mimes:pdf,jpg,bmp,webp,docx,pptx,xlsx|max:25600",

        ]);




//EN ESTA PARTE SE CARGAN LOS CAMPOS VACIOS AL INDICADORE LLENO....
        $campos_vacios_referencia = CampoVacio::where('id_indicador', $indicador->id)->pluck('referencia', 'id');

        for($i=0 ; $i < count($request->informacion_indicador) ; $i++ ){
        
            InformacionInputVacio::create([

                "id_input_vacio" => $request->id_input_vacio[$i],
                "informacion" => $request->informacion_indicador[$i],
                "id_input" => $request->id_input[$i],
                "tipo" => 'number',
                "mes" => $mes,
                "year" => $year

            ]);


            //creo que es aqui, es u for que de acuerdo al numero de campos vacios 
            // 
            IndicadorLleno::create([

                "nombre_campo" => $request->nombre_input_vacio[$i],
                "informacion_campo" => $request->informacion_indicador[$i], 
                "id_indicador" =>$indicador->id,
                "id_movimiento" => $id_movimiento,
                'fecha_periodo' => $fecha_periodo,
                'unidad_medida' => $request->tipo_input[0],
                'referencia' => $campos_vacios_referencia[$request->id_input[$i]] ?? null,
                'created_at' => $created_at 
            ]);


        }

//EN ESTA PARTE SE CARGAN LOS CAMPOS VACIOS AL INDICADORE LLENO....


//SE AGREGAN LOS INPUTS PRECARGADOS AL INDICADOR LLENO

$inputs_precargados = CampoPrecargado::where('id_indicador', $indicador->id)->get();



foreach($inputs_precargados as $index_precargados => $precargado){

     $informacion = InformacionInputPrecargado::where('id_input_precargado', $precargado->id)->latest()->first();

     
        IndicadorLleno::create([
            "nombre_campo" => $precargado->nombre,
            "informacion_campo" => $informacion->informacion,
            "id_indicador" =>$indicador->id,
            "id_movimiento" => $id_movimiento,
            'fecha_periodo' => $fecha_periodo,
            'unidad_medida' => $informacion->unidad_medida,
            'created_at' => $created_at 
        ]);  

}

//SE AGREGAN LOS INPUTS PRECARGADOS AL INDICADOR LLENO



        //Aqui esta la logica nueva 03 de diciembre del 2025
        //Se toman los inputs calculados segun el ID del indicador:

         // $campos_calculados_indicador = CampoCalculado::with('campo_involucrado')->where('id_indicador', $indicador->id)->get();

       $campos_calculados_indicador = CampoCalculado::with(['campo_involucrado' => function ($q) {
                                                            $q->orderBy('posicion', 'asc');
                                                           }])
                                                             ->where('id_indicador', $indicador->id)
                                                            ->get();

        //Aqui es donde se desarrollara la logica, vamos a ver como.
        //se recorren los campos_calculados encontrados en el indicador
        foreach($campos_calculados_indicador as $index_calculado => $campo_calculado) {

            
            $informacion_campos_vacios_encontrados = [];
            $informacion_campos_precargados_encontrados = [];
            $informacion_campos_calculados_encontrados = [];

            $campos_vacios_encontrados = [];
            $campos_precargados_encontrados = [];
            $campos_calculados_encontrados = [];
                    

            //arrays que me ayudan a guardar la info de los campos encontrados
                $datos = [];

                foreach ($campo_calculado->campo_involucrado as $index_involucrado => $campo_involucrado) {

                    $existe_en_vacios = CampoVacio::where('id_input', $campo_involucrado->id_input)->latest()->first();
                    $existe_en_precargados = CampoPrecargado::where('id_input', $campo_involucrado->id_input)->latest()->first();
                    $existe_en_calculados = CampoCalculado::where("id_input", $campo_involucrado->id_input)->latest()->first();


                    // Vacíos
                    if ($existe_en_vacios) {

                        $info = InformacionInputVacio::where('id_input', $existe_en_vacios->id)->latest()->first();
                        if ($info) {
                            $datos[$index_involucrado] = $info->informacion;
                        }

                    } elseif ($existe_en_precargados) {

                        $info = InformacionInputPrecargado::where('id_input_precargado', $existe_en_precargados->id)->latest()->first();
                        if ($info) {
                            $datos[$index_involucrado] = $info->informacion;
                        }

                    } elseif ($existe_en_calculados) {

                        $info = InformacionInputCalculado::where('id_input_calculado', $existe_en_calculados->id)->latest()->first();
                        if ($info) {
                            $datos[$index_involucrado] = $info->informacion;
                        }

                    }
                }

                // if($index_calculado===0){
                //     return $datos;
                // }
                
            
                    //aqui va la insercion de la info en el campo calculado
                    if($campo_calculado->operacion === "suma"){
                        
                        
                        InformacionInputCalculado::create([
                            
                            'id_input_calculado' => $campo_calculado->id,
                            'tipo' => $campo_involucrado->tipo,
                            'informacion' => round(array_sum($datos), 4),
                            'mes' => $mes,
                            'year' => $year
                            
                            ]);
                            
                            
                            
                            //paso la informacion a la tabla de indicadores llenos
                            
                            IndicadorLleno::create([
                                
                            'nombre_campo' => $campo_calculado->nombre,
                            'informacion_campo' => round(array_sum($datos), 4),
                            'id_indicador' => $indicador->id,
                            'id_movimiento' => $id_movimiento,
                            'final' => $campo_calculado->resultado_final,
                            'referencia' => $campo_calculado->referencia,
                            'fecha_periodo' => $fecha_periodo,
                            'unidad_medida' => $campo_calculado->unidad_medida,
                            'created_at' => $created_at 
                            
                            ]);
                            
                            
}


                            

                    if($campo_calculado->operacion === "promedio"){
                                           
    
                        InformacionInputCalculado::create([

                            'id_input_calculado' => $campo_calculado->id,
                            'tipo' => $campo_involucrado->tipo,
                            'informacion' => round(array_sum($datos) / count($datos), 4),
                            'mes' => $mes,
                            'year' => $year

                        ]);



                        IndicadorLleno::create([

                            'nombre_campo' => $campo_calculado->nombre,
                            'informacion_campo' => round(array_sum($datos) / count($datos), 4),
                            'id_indicador' => $indicador->id,
                            'id_movimiento' => $id_movimiento,
                            'final' => $campo_calculado->resultado_final,
                            'referencia' => $campo_calculado->referencia,
                            'fecha_periodo' => $fecha_periodo,
                            'unidad_medida' => $campo_calculado->unidad_medida,
                            'created_at' => $created_at 

                        ]);



                    }

 



                    if($campo_calculado->operacion === "porcentaje"){
                        
                       // return $datos;
                        $porcentaje = ($datos[1] == 0)
                            ? (($datos[0] == 0) ? 100 : 0)
                            : round(($datos[0] / $datos[1]) * 100, 4);


                        InformacionInputCalculado::create([

                            'id_input_calculado' => $campo_calculado->id,
                            'tipo' => $campo_involucrado->tipo,
                            'informacion' => $porcentaje,  
                            'mes' => $mes,
                            'year' => $year

                        ]);



                        IndicadorLleno::create([
                            'nombre_campo' => $campo_calculado->nombre,
                            'informacion_campo' => $porcentaje,
                            'id_indicador' => $indicador->id,
                            'id_movimiento' => $id_movimiento,
                            'final' => $campo_calculado->resultado_final,
                            'referencia' => $campo_calculado->referencia,                            
                            'fecha_periodo' => $fecha_periodo,
                          //  'unidad_medida' => $request->tipo_input[0],
                            'unidad_medida' => $campo_calculado->unidad_medida,
                            'created_at' => $created_at 
                        ]);

                        
                        }

                     
                        // if($index_calculado === 2){

                        //     return $datos;       
                        // }
                        
                        
                    if($campo_calculado->operacion === "division"){
                            
             
                    InformacionInputCalculado::create([

                        'id_input_calculado' => $campo_calculado->id,
                        'tipo' => $campo_involucrado->tipo,
                        'informacion' => round($datos[1] / $datos[0], 4),
                        'mes' => $mes,
                        'year' => $year

                    ]);



                    IndicadorLleno::create([

                        'nombre_campo' => $campo_calculado->nombre,
                        'informacion_campo' => round($datos[1] / $datos[0], 4),
                        'id_indicador' => $indicador->id,
                        'id_movimiento' => $id_movimiento,
                        'final' => $campo_calculado->resultado_final,
                        'referencia' => $campo_calculado->referencia,
                        'fecha_periodo' => $fecha_periodo,
                        //'unidad_medida' => $request->tipo_input[0]
                        'unidad_medida' => $campo_calculado->unidad_medida ,                       
                        'created_at' => $created_at 

                    ]);

                }







                    if($campo_calculado->operacion === "resta"){

                        InformacionInputCalculado::create([
                            'id_input_calculado' => $campo_calculado->id,
                            'tipo' => $campo_involucrado->tipo,
                            'informacion' => round(($datos[0] - $datos[1]), 4),
                            'mes' => $mes,
                            'year' => $year
                        ]);


                        IndicadorLleno::create([

                            'nombre_campo' => $campo_calculado->nombre,
                            'informacion_campo' => round(($datos[0] - $datos[1]), 4),
                            'id_indicador' => $indicador->id,
                            'id_movimiento' => $id_movimiento,
                            'final' => $campo_calculado->resultado_final,
                            'referencia' => $campo_calculado->referencia,
                            'fecha_periodo' => $fecha_periodo,
                            //'unidad_medida' => $request->tipo_input[0]
                            'unidad_medida' => $campo_calculado->unidad_medida,                            
                            'created_at' => $created_at 

                        ]);

                    }





                    if($campo_calculado->operacion === "multiplicacion"){



                        InformacionInputCalculado::create([

                            'id_input_calculado' => $campo_calculado->id,
                            'tipo' => $campo_involucrado->tipo,
                            'informacion' => round(array_product($datos), 4),
                            'mes' => $mes,
                            'year' => $year

                        ]);

            

                        IndicadorLleno::create([

                            'nombre_campo' => $campo_calculado->nombre,
                            'informacion_campo' => round(array_product($datos), 4),
                            'id_indicador' => $indicador->id,
                            'id_movimiento' => $id_movimiento,
                            'final' => $campo_calculado->resultado_final,
                            'referencia' => $campo_calculado->referencia,
                            'fecha_periodo' => $fecha_periodo,
                            //'unidad_medida' => $request->tipo_input[0]
                            'unidad_medida' => $campo_calculado->unidad_medida,
                            'created_at' => $created_at 
                        ]);



                    }


   
        }


                //AQUI ESTA EL CODIGO De la persona que gusrada el indicador

                IndicadorLleno::create([

                        "nombre_campo" => 'Registro',
                        "informacion_campo" => $nombre_usuario,
                        "id_indicador" =>$indicador->id,
                        "id_movimiento" => $id_movimiento,
                        "final" => 'registro',
                        'fecha_periodo' => $fecha_periodo,
                        'created_at' => $created_at 


                ]);
                //AQUI ESTA EL CODIGO De la persona que gusrada el indicador        

        //DEsde aqui se guarda el campo del comenatario
        if($request->info_extra != null){

            IndicadorLleno::create([

                'nombre_campo' => "comentario",
                'informacion_campo' => $request->info_extra,
                'id_indicador' => $indicador->id,
                'id_movimiento' => $id_movimiento,
                'final' => 'comentario',
                'fecha_periodo' => $fecha_periodo,
                'created_at' => $created_at 

            ]);
        }
        //Desde aqui se guarda el campo del comentario


        //Aqui se guarda el archivo adjunto del llenado
        $nombre_adjunto = null;

        if($request->hasFile('archivo_adjunto')){

            $archivo = $request->file('archivo_adjunto');
            $nombre_adjunto = $archivo->getClientOriginalName();
            $ruta = $archivo->store('adjuntos_indicadores', 'public');

            AdjuntoIndicador::create([
                'nombre_archivo' => $nombre_adjunto,
                'evidencia' => $ruta,
                'id_movimiento' => $id_movimiento,
                'id_indicador' => $indicador->id
            ]);
        }
        //Aqui se guarda el archivo adjunto del llenado


        //Se agregan las metas del indicador que se tienen al momento de rellenar este mismo


        MetaIndicador::create([

            'meta_minima' => $indicador->meta_minima,
            'meta_maxima' => $indicador->meta_esperada,
            'id_movimiento_indicador_lleno' => $id_movimiento

        ]);

        $autor = 'Id: '.auth()->user()->id.' - '.auth()->user()->name.' - '.auth()->user()->puesto;

        LogBalanced::create([
            'autor' => $autor,
            'accion' => "add",
            'descripcion' => "Se lleno la informacion del indicador: '{$indicador->nombre}' (ID: {$indicador->id}, Movimiento: {$id_movimiento}) por el usuario: {$nombre_usuario}" . ($nombre_adjunto ? " - Archivo adjunto: '{$nombre_adjunto}'" : ""),
            'ip' => request()->ip()
        ]);

        
        return back()->with('success', 'El indicador fue rellenado ');


}

    public function guardar_cruzados(Request $request, Indicador $indicador)
    {
        $request->validate([
            'indicadores' => 'required|array',
            'indicadores.*' => 'exists:indicadores,id',
        ]);

        $ids_hijos = $request->indicadores;

        $existentes = IndicadorCruzado::where('id_indicador_padre', $indicador->id)
            ->whereIn('id_indicador_hijo', $ids_hijos)
            ->pluck('id_indicador_hijo')
            ->toArray();

        $nuevos = array_diff($ids_hijos, $existentes);

        foreach ($nuevos as $id_hijo) {
            IndicadorCruzado::create([
                'id_indicador_padre' => $indicador->id,
                'id_indicador_hijo' => $id_hijo,
            ]);
        }

        $autor = 'Id: '.auth()->guard('admin')->user()->id.' - '.auth()->guard('admin')->user()->nombre .' - '. auth()->guard('admin')->user()->puesto;
        LogBalanced::create([
            'autor' => $autor,
            'accion' => "add",
            'descripcion' => "Se vincularon ".count($nuevos)." indicadores cruzados al indicador: ".$indicador->nombre." (id: ".$indicador->id.")",
            'ip' => request()->ip()
        ]);

        return redirect()->back()
            ->with('success', 'Indicadores cruzados agregados correctamente.');
    }

    public function quitar_cruzado(Request $request, Indicador $indicador)
    {
        $request->validate([
            'id_cruzado' => 'required|exists:indicador_cruzado,id',
        ]);

        $cruzado = IndicadorCruzado::where('id', $request->id_cruzado)
            ->where('id_indicador_padre', $indicador->id)
            ->first();

        if (!$cruzado) {
            return redirect()->back()
                ->with('error', 'El indicador cruzado no existe.');
        }

        $cruzado->delete();

        $autor = 'Id: '.auth()->guard('admin')->user()->id.' - '.auth()->guard('admin')->user()->nombre .' - '. auth()->guard('admin')->user()->puesto;
        LogBalanced::create([
            'autor' => $autor,
            'accion' => "deleted",
            'descripcion' => "Se desvinculó el indicador cruzado id: ".$request->id_cruzado." del indicador: ".$indicador->nombre." (id: ".$indicador->id.")",
            'ip' => request()->ip()
        ]);

        return redirect()->back()
            ->with('success', 'Indicador desvinculado correctamente.');
    }

    public function analizar_cruzados_vista(Indicador $indicador)
    {
        $indicadores = Indicador::all();
        $cruzados = IndicadorCruzado::with('indicadorHijo')
            ->where('id_indicador_padre', $indicador->id)
            ->get();

        return view('admin.analizando_cruzados', compact('indicador', 'indicadores', 'cruzados'));
    }

    public function analizar_cruzados_ia(Request $request, Indicador $indicador)
    {
        $question = $request->input('question');
        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');
        $usarRango = $fechaInicio && $fechaFin;

        if (!$question) {
            $cruzados = IndicadorCruzado::with('indicadorHijo')
                ->where('id_indicador_padre', $indicador->id)
                ->get();

            if ($cruzados->isEmpty()) {
                return response()->json(['error' => 'No hay indicadores cruzados para analizar.'], 400);
            }

            $datos_para_analisis = [];

            $hijo = $indicador;
            $registros_padre = $this->registrosIA($hijo->id, $hijo->nombre . ' (padre)', $hijo->meta_esperada, $hijo->tipo_indicador ?? 'normal', $fechaInicio, $fechaFin);

            if (!empty($registros_padre['registros'])) {
                $datos_para_analisis[] = $registros_padre;
            }

            foreach ($cruzados as $cruzado) {
                $hijo = $cruzado->indicadorHijo;
                $registros = $this->registrosIA($hijo->id, $hijo->nombre . ' (cruzado)', $hijo->meta_esperada, $hijo->tipo_indicador ?? 'normal', $fechaInicio, $fechaFin);

                if (!empty($registros['registros'])) {
                    $datos_para_analisis[] = $registros;
                }
            }

            if (empty($datos_para_analisis)) {
                return response()->json(['error' => 'No hay datos registrados en los indicadores.'], 400);
            }

            $payload = json_encode($datos_para_analisis, JSON_UNESCAPED_UNICODE);

            $systemMessage = "Eres un analista de KPI experto. Tus respuestas deben ser en markdown con formato limpio. Usa encabezados, listas, tablas y negritas para mejor legibilidad no uses mucho espacio entre parrafos ni mucho interlineado. Incluye tablas markdown (formato | col1 | col2 |) para resúmenes, comparativas por mes/indicador y niveles de cumplimiento. Realiza un análisis EXTENDIDO, profundo y detallado. Para cada indicador recibes todos sus campos por periodo; la fila con 'es_resultado': true (campo marcado final='on') es el RESULTADO OFICIAL del KPI y es la que debes usar para evaluar el cumplimiento contra la 'meta_esperada', según el 'tipo' (normal = mayor es mejor; riesgo = menor es mejor). Los demás campos son contexto. Además de detectar problemas y desviaciones, debes SIEMPRE entregar sugerencias y PLANES DE ACCIÓN concretos para corregirlos, con acciones específicas, responsable sugerido y plazo, priorizados por impacto.";

            $periodoTexto = $usarRango
                ? "Periodo analizado: del {$fechaInicio} al {$fechaFin}."
                : "Periodo analizado: últimos 10 registros por indicador.";
            $userMessage = "Analiza de forma extendida estos datos de múltiples indicadores KPI cruzados. {$periodoTexto}\nDatos:\n{$payload}\n\nDebes dar un análisis profundo que incluya:\n1. Resumen ejecutivo general de los indicadores cruzados.\n2. Tendencias generales y estacionalidad mes a mes de cada indicador.\n3. Problemas identificados detallando indicador, periodo y magnitud del desvío.\n4. Nivel de cumplimiento de cada uno (porcentaje estimado, comparación con su meta si es detectable, y estado: cumplido/en riesgo/incumplido).\n5. Recomendaciones de mejora específicas, accionables y priorizadas por impacto.\n6. Correlación entre los indicadores: como se afectan entre sí, que relaciones causa-efecto se observan.\n7. Conclusiones globales integrando los resultados de cada KPI.\n8. Tabla final comparativa por mes de todos los indicadores.\n9. Plan de acción: por cada problema o desviación detectada, acciones de corrección concretas, responsable sugerido y plazo, priorizadas por impacto.\nUsa formato markdown y sé exhaustivo pero conciso en cada sección.";

            $chatId = (ChatIaMensaje::where('id_indicador', $indicador->id)->max('chat_id') ?? 0) + 1;

            ChatIaMensaje::create([
                'id_indicador' => $indicador->id,
                'chat_id' => $chatId,
                'role' => 'system',
                'content' => $systemMessage,
            ]);
            ChatIaMensaje::create([
                'id_indicador' => $indicador->id,
                'chat_id' => $chatId,
                'role' => 'user',
                'content' => $userMessage,
            ]);

            $messages = [
                ['role' => 'system', 'content' => $systemMessage],
                ['role' => 'user', 'content' => $userMessage],
            ];
        } else {
            $chatId = ChatIaMensaje::where('id_indicador', $indicador->id)->max('chat_id');

            if (!$chatId) {
                return response()->json(['error' => 'La conversación ha expirado. Vuelve a presionar el botón de análisis.'], 400);
            }

            ChatIaMensaje::create([
                'id_indicador' => $indicador->id,
                'chat_id' => $chatId,
                'role' => 'user',
                'content' => $question,
            ]);

            $systemFollowUp = "Eres un analista de KPI experto. El usuario hace una PREGUNTA DE SEGUIMIENTO sobre el análisis que ya entregaste. Responde ÚNICAMENTE a su pregunta, de forma concreta y en markdown. NO vuelvas a generar el análisis completo, ni el resumen ejecutivo, ni el plan de acción general, salvo que la pregunta lo pida explícitamente. Usa negritas, listas y tablas cuando aporten claridad.";

            $messages = [
                ['role' => 'system', 'content' => $systemFollowUp],
            ];

            $previos = ChatIaMensaje::where('id_indicador', $indicador->id)
                ->where('chat_id', $chatId)
                ->where('role', 'assistant')
                ->orderBy('id')
                ->get(['content']);

            foreach ($previos as $p) {
                $messages[] = ['role' => 'assistant', 'content' => $p->content];
            }

            $messages[] = ['role' => 'user', 'content' => $question];
        }

        $messages = array_slice($messages, -40);

        $autor = 'Id: '.auth()->guard('admin')->user()->id.' - '.auth()->guard('admin')->user()->nombre .' - '. auth()->guard('admin')->user()->puesto;
        LogBalanced::create([
            'autor' => $autor,
            'accion' => "ai_analysis",
            'descripcion' => "Se ejecutó un análisis con IA para el indicador: ".$indicador->nombre." (id: ".$indicador->id.") - chat_id: ".$chatId,
            'ip' => request()->ip()
        ]);

        try {
            $response = Http::withOptions(['stream' => true])->timeout(200)->withHeaders([
                'Authorization' => 'Bearer ' . config('services.openrouter.key'),
                'Content-Type' => 'application/json',
                'HTTP-Referer' => config('app.url'),
                'X-Title' => 'Laravel Chat',
            ])
            ->asJson()
            ->post('https://openrouter.ai/api/v1/chat/completions', [
                'model' => config('services.openrouter.model'),
                'messages' => $messages,
                'max_tokens' => 2500,
                'stream' => true,
            ]);

            $status = $response->status();

            if ($status !== 200) {
                $errorMsg = $response->body();
                \Illuminate\Support\Facades\Log::info('OpenRouter error - status: ' . $status . ' body: ' . $errorMsg);

                return response()->json(['error' => 'La IA no pudo generar un análisis: ' . $errorMsg], 500);
            }

            return response()->stream(function () use ($response, $indicador, $chatId) {
                @set_time_limit(0);
                @ini_set('output_buffering', '0');

                $body = $response->getBody();
                $buffer = '';
                $full = '';
                $assistantId = null;

                try {
                    while (!$body->eof()) {
                        $chunk = $body->read(1024);
                        if ($chunk === '') {
                            usleep(10000);
                            continue;
                        }

                        $buffer .= $chunk;

                        while (($pos = strpos($buffer, "\n")) !== false) {
                            $line = trim(substr($buffer, 0, $pos));
                            $buffer = substr($buffer, $pos + 1);

                            if (!str_starts_with($line, 'data:')) {
                                continue;
                            }

                            $data = trim(substr($line, 5));
                            if ($data === '[DONE]') {
                                break 2;
                            }

                            $json = json_decode($data, true);
                            $delta = $json['choices'][0]['delta']['content'] ?? '';

                            if ($delta === '') {
                                continue;
                            }

                            $full .= $delta;
                            echo $delta;
                            if (ob_get_level() > 0) {
                                ob_flush();
                            }
                            flush();

                            if ($assistantId === null) {
                                $assistantId = ChatIaMensaje::create([
                                    'id_indicador' => $indicador->id,
                                    'chat_id' => $chatId,
                                    'role' => 'assistant',
                                    'content' => $full,
                                ])->id;
                            } else {
                                ChatIaMensaje::where('id', $assistantId)->update(['content' => $full]);
                            }
                        }
                    }
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::info('OpenRouter stream cortado - ' . $e->getMessage());
                }

                if ($assistantId !== null) {
                    ChatIaMensaje::where('id', $assistantId)->update(['content' => $full]);
                }
            }, 200, [
                'Content-Type' => 'text/plain; charset=UTF-8',
                'Cache-Control' => 'no-cache',
                'X-Accel-Buffering' => 'no',
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al conectar con la IA: ' . $e->getMessage()], 500);
        }
    }

    public function chats_ia_lista(Indicador $indicador)
    {
        $mensajes = ChatIaMensaje::where('id_indicador', $indicador->id)
            ->orderBy('id', 'asc')
            ->get(['chat_id', 'role', 'content', 'created_at'])
            ->groupBy('chat_id');

        $chats = $mensajes->map(function ($msgs, $chatId) {
            $fecha = $msgs->first()->created_at;

            $preview = 'Análisis';
            $usuarios = $msgs->filter(fn($m) => $m->role === 'user')->values();
            if ($usuarios->count() > 1) {
                $preview = mb_strimwidth($usuarios->get(1)->content, 0, 80, '...');
            } else {
                $asistente = $msgs->first(fn($m) => $m->role === 'assistant');
                if ($asistente) {
                    $preview = mb_strimwidth($asistente->content, 0, 80, '...');
                }
            }

            return [
                'chat_id' => (int) $chatId,
                'fecha' => $fecha ? $fecha->format('d M Y H:i') : null,
                'total_mensajes' => $msgs->count(),
                'preview' => $preview,
            ];
        })->values();

        return response()->json(['chats' => $chats]);
    }

    public function chat_ia_mensajes(Indicador $indicador, $chatId)
    {
        $mensajes = ChatIaMensaje::where('id_indicador', $indicador->id)
            ->where('chat_id', $chatId)
            ->orderBy('id', 'asc')
            ->get(['role', 'content']);

        return response()->json(['mensajes' => $mensajes]);
    }

    public function eliminar_chat_ia(Indicador $indicador, $chatId)
    {
        ChatIaMensaje::where('id_indicador', $indicador->id)
            ->where('chat_id', $chatId)
            ->delete();

        $autor = 'Id: '.auth()->guard('admin')->user()->id.' - '.auth()->guard('admin')->user()->nombre .' - '. auth()->guard('admin')->user()->puesto;
        LogBalanced::create([
            'autor' => $autor,
            'accion' => "deleted",
            'descripcion' => "Se eliminó el chat de IA (id: ".$chatId.") del indicador: ".$indicador->nombre." (id: ".$indicador->id.")",
            'ip' => request()->ip()
        ]);

        return response()->json(['ok' => true]);
    }

    // ============================================================
    // CHAT IA LADO USUARIO (restringido a propios + foráneos del depto)
    // ============================================================

    public function analizar_cruzados_vista_usuario(Indicador $indicador)
    {
        abort_unless($this->puedeVerIndicadorUsuario($indicador->id), 403);

        $userDepto = Auth::user()->id_departamento;

        $asociados = Indicador::with('departamento')
            ->where('id', '!=', $indicador->id)
            ->where(function ($q) use ($userDepto) {
                $q->where('indicadores.id_departamento', $userDepto)
                  ->orWhereHas('departamentosForaneos', function ($q2) use ($userDepto) {
                      $q2->where('id_departamento', $userDepto);
                  });
            })
            ->orderBy('nombre')
            ->get();

        return view('user.analizando_cruzados', compact('indicador', 'asociados'));
    }

    public function analizar_cruzados_ia_usuario(Request $request, Indicador $indicador)
    {
        abort_unless($this->puedeVerIndicadorUsuario($indicador->id), 403);

        $question = $request->input('question');
        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');
        $usarRango = $fechaInicio && $fechaFin;

        $userId = Auth::id();

        if (!$question) {
            $userDepto = Auth::user()->id_departamento;

            $asociados = Indicador::with('departamento')
                ->where('id', '!=', $indicador->id)
                ->where(function ($q) use ($userDepto) {
                    $q->where('indicadores.id_departamento', $userDepto)
                      ->orWhereHas('departamentosForaneos', function ($q2) use ($userDepto) {
                          $q2->where('id_departamento', $userDepto);
                      });
                })
                ->orderBy('nombre')
                ->get();

            if ($asociados->isEmpty()) {
                return response()->json(['error' => 'No hay indicadores asociados a tu departamento para analizar.'], 400);
            }

            $permitidos = $asociados->pluck('id')->all();

            $seleccion = $request->input('indicadores', $permitidos);
            $seleccion = array_intersect((array) $seleccion, $permitidos);

            if (empty($seleccion)) {
                return response()->json(['error' => 'Selecciona al menos un indicador asociado para analizar.'], 400);
            }

            $seleccionados = Indicador::whereIn('id', $seleccion)->orderBy('nombre')->get();

            $datos_para_analisis = [];

            $hijo = $indicador;
            $registros_padre = $this->registrosIA($hijo->id, $hijo->nombre . ' (principal)', $hijo->meta_esperada, $hijo->tipo_indicador ?? 'normal', $fechaInicio, $fechaFin);

            if (!empty($registros_padre['registros'])) {
                $datos_para_analisis[] = $registros_padre;
            }

            foreach ($seleccionados as $hijo) {
                $registros = $this->registrosIA($hijo->id, $hijo->nombre . ' (asociado)', $hijo->meta_esperada, $hijo->tipo_indicador ?? 'normal', $fechaInicio, $fechaFin);

                if (!empty($registros['registros'])) {
                    $datos_para_analisis[] = $registros;
                }
            }

            if (empty($datos_para_analisis)) {
                return response()->json(['error' => 'No hay datos registrados en los indicadores seleccionados.'], 400);
            }

            $payload = json_encode($datos_para_analisis, JSON_UNESCAPED_UNICODE);

            $systemMessage = "Eres un analista de KPI experto. Tus respuestas deben ser en markdown con formato limpio. Usa encabezados, listas, tablas y negritas para mejor legibilidad no uses mucho espacio entre parrafos ni mucho interlineado. Incluye tablas markdown (formato | col1 | col2 |) para resúmenes, comparativas por mes/indicador y niveles de cumplimiento. Realiza un análisis EXTENDIDO, profundo y detallado. Para cada indicador recibes todos sus campos por periodo; la fila con 'es_resultado': true (campo marcado final='on') es el RESULTADO OFICIAL del KPI y es la que debes usar para evaluar el cumplimiento contra la 'meta_esperada', según el 'tipo' (normal = mayor es mejor; riesgo = menor es mejor). Los demás campos son contexto. Además de detectar problemas y desviaciones, debes SIEMPRE entregar sugerencias y PLANES DE ACCIÓN concretos para corregirlos, con acciones específicas, responsable sugerido y plazo, priorizados por impacto.";

            $periodoTexto = $usarRango
                ? "Periodo analizado: del {$fechaInicio} al {$fechaFin}."
                : "Periodo analizado: últimos 10 registros por indicador.";
            $userMessage = "Analiza de forma extendida estos datos de múltiples indicadores KPI asociados. {$periodoTexto}\nDatos:\n{$payload}\n\nDebes dar un análisis profundo que incluya:\n1. Resumen ejecutivo general de los indicadores asociados.\n2. Tendencias generales y estacionalidad mes a mes de cada indicador.\n3. Problemas identificados detallando indicador, periodo y magnitud del desvío.\n4. Nivel de cumplimiento de cada uno (porcentaje estimado, comparación con su meta si es detectable, y estado: cumplido/en riesgo/incumplido).\n5. Recomendaciones de mejora específicas, accionables y priorizadas por impacto.\n6. Correlación entre los indicadores: como se afectan entre sí, que relaciones causa-efecto se observan.\n7. Conclusiones globales integrando los resultados de cada KPI.\n8. Tabla final comparativa por mes de todos los indicadores.\n9. Plan de acción: por cada problema o desviación detectada, acciones de corrección concretas, responsable sugerido y plazo, priorizadas por impacto.\nUsa formato markdown y sé exhaustivo pero conciso en cada sección.";

            $chatId = (ChatIaMensaje::where('id_indicador', $indicador->id)
                ->where('id_user', $userId)
                ->max('chat_id') ?? 0) + 1;

            ChatIaMensaje::create([
                'id_indicador' => $indicador->id,
                'id_user' => $userId,
                'chat_id' => $chatId,
                'role' => 'system',
                'content' => $systemMessage,
            ]);
            ChatIaMensaje::create([
                'id_indicador' => $indicador->id,
                'id_user' => $userId,
                'chat_id' => $chatId,
                'role' => 'user',
                'content' => $userMessage,
            ]);

            $messages = [
                ['role' => 'system', 'content' => $systemMessage],
                ['role' => 'user', 'content' => $userMessage],
            ];
        } else {
            $chatId = ChatIaMensaje::where('id_indicador', $indicador->id)
                ->where('id_user', $userId)
                ->max('chat_id');

            if (!$chatId) {
                return response()->json(['error' => 'La conversación ha expirado. Vuelve a presionar el botón de análisis.'], 400);
            }

            ChatIaMensaje::create([
                'id_indicador' => $indicador->id,
                'id_user' => $userId,
                'chat_id' => $chatId,
                'role' => 'user',
                'content' => $question,
            ]);

            $systemFollowUp = "Eres un analista de KPI experto. El usuario hace una PREGUNTA DE SEGUIMIENTO sobre el análisis que ya entregaste. Responde ÚNICAMENTE a su pregunta, de forma concreta y en markdown. NO vuelvas a generar el análisis completo, ni el resumen ejecutivo, ni el plan de acción general, salvo que la pregunta lo pida explícitamente. Usa negritas, listas y tablas cuando aporten claridad.";

            $messages = [
                ['role' => 'system', 'content' => $systemFollowUp],
            ];

            $previos = ChatIaMensaje::where('id_indicador', $indicador->id)
                ->where('id_user', $userId)
                ->where('chat_id', $chatId)
                ->where('role', 'assistant')
                ->orderBy('id')
                ->get(['content']);

            foreach ($previos as $p) {
                $messages[] = ['role' => 'assistant', 'content' => $p->content];
            }

            $messages[] = ['role' => 'user', 'content' => $question];
        }

        $messages = array_slice($messages, -40);

        $autor = 'Id: '.Auth::id().' - '.Auth::user()->name.' - '.Auth::user()->puesto;
        LogBalanced::create([
            'autor' => $autor,
            'accion' => "ai_analysis",
            'descripcion' => "El usuario ejecutó un análisis con IA para el indicador: ".$indicador->nombre." (id: ".$indicador->id.") - chat_id: ".$chatId,
            'ip' => request()->ip()
        ]);

        try {
            $response = Http::withOptions(['stream' => true])->timeout(200)->withHeaders([
                'Authorization' => 'Bearer ' . config('services.openrouter.key'),
                'Content-Type' => 'application/json',
                'HTTP-Referer' => config('app.url'),
                'X-Title' => 'Laravel Chat',
            ])
            ->asJson()
            ->post('https://openrouter.ai/api/v1/chat/completions', [
                'model' => config('services.openrouter.model'),
                'messages' => $messages,
                'max_tokens' => 2500,
                'stream' => true,
            ]);

            $status = $response->status();

            if ($status !== 200) {
                $errorMsg = $response->body();
                \Illuminate\Support\Facades\Log::info('OpenRouter error - status: ' . $status . ' body: ' . $errorMsg);

                return response()->json(['error' => 'La IA no pudo generar un análisis: ' . $errorMsg], 500);
            }

            return response()->stream(function () use ($response, $indicador, $chatId, $userId) {
                @set_time_limit(0);
                @ini_set('output_buffering', '0');

                $body = $response->getBody();
                $buffer = '';
                $full = '';
                $assistantId = null;

                try {
                    while (!$body->eof()) {
                        $chunk = $body->read(1024);
                        if ($chunk === '') {
                            usleep(10000);
                            continue;
                        }

                        $buffer .= $chunk;

                        while (($pos = strpos($buffer, "\n")) !== false) {
                            $line = trim(substr($buffer, 0, $pos));
                            $buffer = substr($buffer, $pos + 1);

                            if (!str_starts_with($line, 'data:')) {
                                continue;
                            }

                            $data = trim(substr($line, 5));
                            if ($data === '[DONE]') {
                                break 2;
                            }

                            $json = json_decode($data, true);
                            $delta = $json['choices'][0]['delta']['content'] ?? '';

                            if ($delta === '') {
                                continue;
                            }

                            $full .= $delta;
                            echo $delta;
                            if (ob_get_level() > 0) {
                                ob_flush();
                            }
                            flush();

                            if ($assistantId === null) {
                                $assistantId = ChatIaMensaje::create([
                                    'id_indicador' => $indicador->id,
                                    'id_user' => $userId,
                                    'chat_id' => $chatId,
                                    'role' => 'assistant',
                                    'content' => $full,
                                ])->id;
                            } else {
                                ChatIaMensaje::where('id', $assistantId)->update(['content' => $full]);
                            }
                        }
                    }
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::info('OpenRouter stream cortado - ' . $e->getMessage());
                }

                if ($assistantId !== null) {
                    ChatIaMensaje::where('id', $assistantId)->update(['content' => $full]);
                }
            }, 200, [
                'Content-Type' => 'text/plain; charset=UTF-8',
                'Cache-Control' => 'no-cache',
                'X-Accel-Buffering' => 'no',
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al conectar con la IA: ' . $e->getMessage()], 500);
        }
    }

    public function chats_ia_lista_usuario(Indicador $indicador)
    {
        abort_unless($this->puedeVerIndicadorUsuario($indicador->id), 403);

        $mensajes = ChatIaMensaje::where('id_indicador', $indicador->id)
            ->where('id_user', Auth::id())
            ->orderBy('id', 'asc')
            ->get(['chat_id', 'role', 'content', 'created_at'])
            ->groupBy('chat_id');

        $chats = $mensajes->map(function ($msgs, $chatId) {
            $fecha = $msgs->first()->created_at;

            $preview = 'Análisis';
            $usuarios = $msgs->filter(fn($m) => $m->role === 'user')->values();
            if ($usuarios->count() > 1) {
                $preview = mb_strimwidth($usuarios->get(1)->content, 0, 80, '...');
            } else {
                $asistente = $msgs->first(fn($m) => $m->role === 'assistant');
                if ($asistente) {
                    $preview = mb_strimwidth($asistente->content, 0, 80, '...');
                }
            }

            return [
                'chat_id' => (int) $chatId,
                'fecha' => $fecha ? $fecha->format('d M Y H:i') : null,
                'total_mensajes' => $msgs->count(),
                'preview' => $preview,
            ];
        })->values();

        return response()->json(['chats' => $chats]);
    }

    public function chat_ia_mensajes_usuario(Indicador $indicador, $chatId)
    {
        abort_unless($this->puedeVerIndicadorUsuario($indicador->id), 403);

        $mensajes = ChatIaMensaje::where('id_indicador', $indicador->id)
            ->where('id_user', Auth::id())
            ->where('chat_id', $chatId)
            ->orderBy('id', 'asc')
            ->get(['role', 'content']);

        return response()->json(['mensajes' => $mensajes]);
    }

    public function eliminar_chat_ia_usuario(Indicador $indicador, $chatId)
    {
        abort_unless($this->puedeVerIndicadorUsuario($indicador->id), 403);

        ChatIaMensaje::where('id_indicador', $indicador->id)
            ->where('id_user', Auth::id())
            ->where('chat_id', $chatId)
            ->delete();

        $autor = 'Id: '.Auth::id().' - '.Auth::user()->name.' - '.Auth::user()->puesto;
        LogBalanced::create([
            'autor' => $autor,
            'accion' => "deleted",
            'descripcion' => "El usuario eliminó el chat de IA (id: ".$chatId.") del indicador: ".$indicador->nombre." (id: ".$indicador->id.")",
            'ip' => request()->ip()
        ]);

        return response()->json(['ok' => true]);
    }

    private function registrosIA(int $idIndicador, string $nombre, $meta = null, $tipo = 'normal', $desde = null, $hasta = null)
    {
        $query = IndicadorLleno::where('id_indicador', $idIndicador);

        $usarRango = $desde && $hasta;
        if ($usarRango) {
            $query->whereBetween('fecha_periodo', [$desde, $hasta . ' 23:59:59']);
        }

        $registros = $query->orderBy('fecha_periodo', 'desc')
            ->take($usarRango ? 60 : 10)
            ->get();

        return [
            'indicador' => $nombre,
            'meta_esperada' => $meta,
            'tipo' => $tipo,
            'registros' => $registros->map(fn($r) => [
                'mes' => Carbon::parse($r->fecha_periodo)->translatedFormat('F Y'),
                'campo' => $r->nombre_campo,
                'valor' => $r->informacion_campo,
                'unidad' => $r->unidad_medida,
                'es_resultado' => $r->final === 'on',
            ])->values()->toArray(),
        ];
    }



public function borrar_info_indicador($id){

    $autor = 'Id: '.auth()->user()->id.' - '.auth()->user()->name.' - '.auth()->user()->puesto;

    $indicador_lleno = IndicadorLleno::where('id_movimiento', $id)->first();
    abort_unless($indicador_lleno && $this->puedeVerIndicadorUsuario($indicador_lleno->id_indicador), 403);
    $nombre_indicador = $indicador_lleno ? $indicador_lleno->nombre_campo : 'N/A';

    IndicadorLleno::where('id_movimiento', $id)->delete();

    LogBalanced::create([
        'autor' => $autor,
        'accion' => "deleted",
        'descripcion' => "Se elimino informacion del indicador (Movimiento: {$id}, Campo: {$nombre_indicador})",
        'ip' => request()->ip()
    ]);

    return back()->with('deleted', 'La información fue removida.');

}





public function borrar_info_indicador_admin(Request $request, $id){

    $indicador_lleno = IndicadorLleno::where('id_movimiento', $id)->first();
    abort_unless($indicador_lleno && $this->puedeVerIndicadorUsuario($indicador_lleno->id_indicador), 403);
    $esMesVigente = $indicador_lleno && Carbon::parse($indicador_lleno->fecha_periodo)->isSameMonth(Carbon::now()->subMonth());

    if($esMesVigente){

        $autor = 'Id: '.auth()->user()->id.' - '.auth()->user()->name.' - '.auth()->user()->puesto;

        $nombre_indicador = $indicador_lleno ? $indicador_lleno->nombre_campo : 'N/A';

        IndicadorLleno::where('id_movimiento', $id)->delete();

        LogBalanced::create([
            'autor' => $autor,
            'accion' => "deleted",
            'descripcion' => "Se eliminó información del indicador (Movimiento: {$id}, Campo: {$nombre_indicador}). Periodo actual de llenado",
            'ip' => request()->ip()
        ]);

        return back()->with('eliminado', 'La información fue removida.');
    }

    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    $credenciales = $request->only('email', 'password');

    if(Auth::guard('admin')->validate($credenciales)){

        $autor = 'Id: '.auth()->user()->id.' - '.auth()->user()->name.' - '.auth()->user()->puesto;

        $nombre_indicador = $indicador_lleno ? $indicador_lleno->nombre_campo : 'N/A';

        IndicadorLleno::where('id_movimiento', $id)->delete();

        LogBalanced::create([
            'autor' => $autor,
            'accion' => "deleted",
            'descripcion' => "Se eliminó información del indicador (Movimiento: {$id}, Campo: {$nombre_indicador}). Autorizado por el admin: {$request->email}",
            'ip' => request()->ip()
        ]);

        return back()->with('eliminado', 'La información fue removida.');
    }

    LogBalanced::create([
        'autor' => 'Id: '.auth()->user()->id.' - '.auth()->user()->name,
        'accion' => "failed_delete",
        'descripcion' => "Intento de eliminación de indicador (Movimiento: {$id}) con credenciales de admin inválidas",
        'ip' => request()->ip()
    ]);

    return back()->withErrors(['admin' => 'Credenciales de administrador incorrectas.']);

}




public function indicador_foraneo_store(Departamento $departamento, Request $request){

    $autor_log = 'Id: '.auth()->guard('admin')->user()->id.' - '.auth()->guard('admin')->user()->nombre .' - '. auth()->guard('admin')->user()->puesto;

    $nombres = [];
    foreach($request->indicador_foraneo as $indicador_foraneo){

        AuxIndicadorForaneo::create([
            "id_departamento" => $departamento->id,
            "id_indicador" => $indicador_foraneo
        ]);

        $ind = Indicador::find($indicador_foraneo);
        if($ind) $nombres[] = $ind->nombre;
    }

    LogBalanced::create([
        'autor' => $autor_log,
        'accion' => "add",
        'descripcion' => "Se agregaron indicadores foraneos al departamento '{$departamento->nombre}': ".implode(", ", $nombres),
        'ip' => request()->ip()
    ]);

    return back()->with('success', 'Se agrego el indicador foraneo correctamen!');


}


public function eliminar_indicador_foraneo(Departamento $departamento, Indicador $indicador){

    $autor_log = 'Id: '.auth()->guard('admin')->user()->id.' - '.auth()->guard('admin')->user()->nombre .' - '. auth()->guard('admin')->user()->puesto;

    AuxIndicadorForaneo::where('id_departamento', $departamento->id)->where('id_indicador', $indicador->id)->delete();

    LogBalanced::create([
        'autor' => $autor_log,
        'accion' => "deleted",
        'descripcion' => "Se elimino el indicador foraneo: '{$indicador->nombre}' (ID: {$indicador->id}) del departamento: {$departamento->nombre}",
        'ip' => request()->ip()
    ]);

    return back()->with('success', 'Indicador de solo lectura fue eliminado!');


}


public function indicadores_foraneos_user(){

    $id_departamento = Auth::user()->departamento->id;

    $indicadores_foraneos_agregados = Indicador::whereHas('departamentosForaneos', function ($query) use ($id_departamento) {
        $query->where('departamentos.id', $id_departamento);
    })->get();


    return view('user.indicadores_foraneos', compact('indicadores_foraneos_agregados'));
}


public function indicador_lleno_show_user_foraneo(Indicador $indicador){

    abort_unless($this->puedeVerIndicadorUsuario($indicador->id), 403);

    $tipo_indicador = $indicador->tipo_indicador;

    //fehcas de filtrado, si request->fecha_inicio trae algo lo pone en la variable inicio si no deja aa inicio como el inicio del año.
    //se convirtieron las fechas a UTC para que coincidieran con el registro de busqueda.
    $inicio = request()->filled('fecha_inicio')
        ? Carbon::parse(request('fecha_inicio'), config('app.timezone'))
            ->startOfDay()
            ->utc()
        : Carbon::now(config('app.timezone'))
            //->subMonth()
            ->startOfYear()
            ->utc();

    $fin = request()->filled('fecha_fin')
        ? Carbon::parse(request('fecha_fin'), config('app.timezone'))
            //->subMonth()    
            ->endOfDay()
            ->utc()

        : Carbon::now(config('app.timezone'))
            ->endOfYear()
            ->utc();


    //Para lgraficar los datos del indicador
    IndicadorLleno::where('id_indicador', $indicador->id)->where('final', 'on')->get();

    $promedios = IndicadorLleno::select(
    DB::raw('YEAR(fecha_periodo) as anio'),
    DB::raw('AVG(informacion_campo) as promedio')
    )
    ->where('final', 'on')
    ->where('id_indicador', $indicador->id)
    ->groupBy(DB::raw('YEAR(fecha_periodo)'))
    ->orderBy('anio')
    ->get();


    //Para mostrar los datos del indicador
    $info_meses = IndicadorLleno::where('id_indicador', $indicador->id)->where('final', 'on')->whereBetween('fecha_periodo', [$inicio, $fin])->orderBy('fecha_periodo', 'desc')->get();
        



    $graficar = IndicadorLleno::where('id_indicador', $indicador->id)
        ->whereBetween('fecha_periodo', [$inicio, $fin])
        ->where(function ($q) {
            $q->where('final', 'on')
            ->orWhere('referencia', 'on');
        })
        ->orderBy('created_at')
        ->get();



    //para graficar os datos del indicaor


    //Para mostrar los datos del indicador
     $datos = IndicadorLleno::where('id_indicador', $indicador->id)->whereBetween('fecha_periodo', [$inicio, $fin])->get();
    
    $grupos = $datos->groupBy('id_movimiento')->sortKeysDesc();

 
    //Se consulta el campo de resultado final.

    $campo_resultado_final = CampoCalculado::where('id_indicador', $indicador->id)->whereNotNull('resultado_final')->where('resultado_final', '!=', '')->first();
    //Para mostrar los datos el indicador

    $campos_llenos = CampoPrecargado::where('id_indicador', $indicador->id)->get();


    return view('user.indicador_foraneo_lleno_detalle', compact('indicador', 'campos_llenos', 'graficar', 'datos', 'grupos', 'indicador', 'tipo_indicador', 'promedios', 'info_meses'));


}











public function analizar_indicador_usuario(Request $request, Indicador $indicador){

    abort_unless($this->puedeVerIndicadorUsuario($indicador->id), 403);

    //este es para mostrar los datos en el select
   $campos_graficar = IndicadorLleno::where('id_indicador', $indicador->id)->distinct()->pluck('nombre_campo');
  

   $inicio = request()->filled('fecha_inicio')
        ? Carbon::parse(request('fecha_inicio'), config('app.timezone'))
            ->startOfDay()
            ->utc()
        : "2026-01-01T06:00:00.000000Z";



    $fin = request()->filled('fecha_fin')
        ? Carbon::parse(request('fecha_fin'), config('app.timezone'))
            //->subMonth()    
            ->endOfDay()
            ->utc()

        : Carbon::now(config('app.timezone'))
            ->endOfYear()
            ->utc();



    //datos para graficar...
    $campo_graficar = $request->campos_a_graficar;
    

    $datos_campo_graficar = IndicadorLleno::where('id_indicador', $indicador->id)->where('nombre_campo', $campo_graficar)->first();

    if(!$datos_campo_graficar){
        $datos_campo_graficar = IndicadorLleno::where('id_indicador', $indicador->id)->where('final', 'on')->first();

    }


    $campo_final = IndicadorLleno::where('id_indicador', $indicador->id)->where('final', 'on')->first();
    $campos_referencia = IndicadorLleno::where('id_indicador', $indicador->id)->where('referencia', 'on')->pluck('nombre_campo');



    // De aqui se obtienen los datos del analisis de datos
    $resultado = $this->calcularTendenciaKPI( $indicador->id, $indicador->meta_esperada, $indicador->tipo_indicador, $inicio, $fin); // o 'mayor_mejor'


    



$graficar = IndicadorLleno::where('id_indicador', $indicador->id)
    ->whereBetween('fecha_periodo', [$inicio, $fin])
    ->where(function ($q) use ($campo_graficar, $campo_final, $campos_referencia) {

        //si el usuario hizo un cambio de campo 
        if (!empty($campo_graficar)) {

            //si el usuario seleccion el campo que se grafica por default
            if($campo_graficar === $campo_final->nombre_campo){

                $q->where('final', 'on')
                ->orWhere('referencia', 'on');

            }

            else{

                if(in_array($campo_graficar, $campos_referencia->toArray())){
                    $q->where('nombre_campo', $campo_graficar);
                }
    
                //si el usuario selecciona un campo diferente
                else{
                    $q->where('nombre_campo', $campo_graficar);
                    
                }

            }
            
        }
         
        //si no hay campo seleccionado, es decir,, lo que se muestra desde el inicio.
        else {

            $q->where('final', 'on')
            ->orWhere('referencia', 'on');

        }

    })
->orderBy('fecha_periodo', 'asc')
->get();






//AQUI VA LA CONDICIONAL QUE VA A CAMBIAR TODO LOS DATOS JOJOJOJ

if(!empty($campo_graficar)){

    
    $info_meses = IndicadorLleno::where('id_indicador', $indicador->id)->where('nombre_campo', $campo_graficar)->whereBetween('fecha_periodo', [$inicio, $fin])->orderBy('fecha_periodo', 'desc')->get();


    $promedios = IndicadorLleno::select(
        DB::raw('YEAR(fecha_periodo) as anio'),
        DB::raw('AVG(informacion_campo) as promedio')
    )
    ->where('nombre_campo', $campo_graficar)
    ->where('id_indicador', $indicador->id)
    ->groupBy(DB::raw('YEAR(fecha_periodo)'))
    ->orderBy('anio')
    ->get();




    //Para sacar la estacionalidad
    $registros = IndicadorLleno::where('id_indicador', $indicador->id)
        ->where('nombre_campo', $campo_graficar)
        ->orderBy('fecha_periodo', 'desc')
        ->get();


    $historico = $registros->map(function ($item) {
            return [
                'mes_num' => Carbon::parse($item->fecha_periodo)->format('m'),
                'mes' => Carbon::parse($item->fecha_periodo)->locale('es')->translatedFormat('F'),
                'anio' => (int) Carbon::parse($item->fecha_periodo)->format('Y'),
                'valor' => (float) $item->informacion_campo
            ];
        })
        ->sortBy('mes_num')
        ->sortBy('anio')
        ->values();


        //para sacar el mejor y el peor mes

        $registros_mejor_peor_mes = IndicadorLleno::where('id_indicador', $indicador->id)
            ->where('nombre_campo', $campo_graficar)
            ->orderBy('fecha_periodo', 'desc')
            ->whereBetween('fecha_periodo', [$inicio, $fin])
            ->get();


        $historico_mejor_peor_mes = $registros_mejor_peor_mes->map(function ($item) {
                return [
                    'mes_num' => Carbon::parse($item->fecha_periodo)->format('m'),
                    'mes' => Carbon::parse($item->fecha_periodo)->locale('es')->translatedFormat('F'),
                    'anio' => (int) Carbon::parse($item->fecha_periodo)->format('Y'),
                    'valor' => (float) $item->informacion_campo
                ];
            })
            ->sortBy('mes_num')
            ->sortBy('anio')
            ->values();

        if($indicador->tipo_indicador == "riesgo"){

            $peor_mes = $historico_mejor_peor_mes->sortByDesc('valor')->first();
            $mejor_mes = $historico_mejor_peor_mes->sortBy('valor')->first();  
        }

        if($indicador->tipo_indicador == "normal"){

            $mejor_mes = $historico_mejor_peor_mes->sortByDesc('valor')->first();
            $peor_mes = $historico_mejor_peor_mes->sortBy('valor')->first();  

        }

        
        
        //para sacar el mejor y el peor mes



// Para sacar la estacionalidad
        $historico = $historico->map(function ($item) use ($historico) {

            $prev = $historico->first(function ($i) use ($item) {
                return $i['mes_num'] === $item['mes_num']
                    && $i['anio'] === ($item['anio'] - 1);
            });

            $item['valor_anterior'] = $prev['valor'] ?? null;

            $item['diferencia'] = $prev
                ? round($item['valor'] - $prev['valor'], 2)
                : null;

            return $item;
        });

        $historico = $historico->sortBy([
            ['anio', 'desc'],
            ['mes_num', 'desc']
        ])->values();
//Para sacar la estacionalidad

}



//CARGA TODOS LOS DATOS POR DEFAULT CON EL CAMPO FINAL COMO REFERENCIA
else{

    //Para mostrar los datos del indicador
    $info_meses = IndicadorLleno::where('id_indicador', $indicador->id)->where('final', 'on')->whereBetween('fecha_periodo', [$inicio, $fin])->orderBy('fecha_periodo', 'desc')->get();

    $promedios = IndicadorLleno::select(
        DB::raw('YEAR(fecha_periodo) as anio'),
        DB::raw('AVG(informacion_campo) as promedio')
    )
    ->where('final', 'on')
    ->where('id_indicador', $indicador->id)
    ->groupBy(DB::raw('YEAR(fecha_periodo)'))
    ->orderBy('anio')
    ->get();

    //Para sacar la estacionalidad
    $registros = IndicadorLleno::where('id_indicador', $indicador->id)
        ->where('final', 'on')
        ->orderBy('fecha_periodo', 'desc')
        ->get();


    $historico = $registros->map(function ($item) {
            return [
                'mes_num' => Carbon::parse($item->fecha_periodo)->format('m'),
                'mes' => Carbon::parse($item->fecha_periodo)->locale('es')->translatedFormat('F'),
                'anio' => (int) Carbon::parse($item->fecha_periodo)->format('Y'),
                'valor' => (float) $item->informacion_campo
            ];
        })
        ->sortBy('mes_num')
        ->sortBy('anio')
        ->values();


        //para sacar el mejor y el peor mes

        $registros_mejor_peor_mes = IndicadorLleno::where('id_indicador', $indicador->id)
            ->where('final', 'on')
            ->orderBy('fecha_periodo', 'desc')
            ->whereBetween('fecha_periodo', [$inicio, $fin])
            ->get();


        $historico_mejor_peor_mes = $registros_mejor_peor_mes->map(function ($item) {
                return [
                    'mes_num' => Carbon::parse($item->fecha_periodo)->format('m'),
                    'mes' => Carbon::parse($item->fecha_periodo)->locale('es')->translatedFormat('F'),
                    'anio' => (int) Carbon::parse($item->fecha_periodo)->format('Y'),
                    'valor' => (float) $item->informacion_campo
                ];
            })
            ->sortBy('mes_num')
            ->sortBy('anio')
            ->values();

        if($indicador->tipo_indicador == "riesgo"){

            $peor_mes = $historico_mejor_peor_mes->sortByDesc('valor')->first();
            $mejor_mes = $historico_mejor_peor_mes->sortBy('valor')->first();  
        }

        if($indicador->tipo_indicador == "normal"){

            $mejor_mes = $historico_mejor_peor_mes->sortByDesc('valor')->first();
            $peor_mes = $historico_mejor_peor_mes->sortBy('valor')->first();  

        }

        




// Para sacar la estacionalidad
        $historico = $historico->map(function ($item) use ($historico) {

            $prev = $historico->first(function ($i) use ($item) {
                return $i['mes_num'] === $item['mes_num']
                    && $i['anio'] === ($item['anio'] - 1);
            });

            $item['valor_anterior'] = $prev['valor'] ?? null;

            $item['diferencia'] = $prev
                ? round($item['valor'] - $prev['valor'], 2)
                : null;

            return $item;
        });

        $historico = $historico->sortBy([
            ['anio', 'desc'],
            ['mes_num', 'desc']
        ])->values();
//Para sacar la estacionalidaD

}
//CARGA TODOS LOS DATOS POR DEFAULT CON EL CAMPO FINAL COMO REFERENCIA






//Aqui va a ir el codigo que me permite consultar los datos del ultimo mes
 $fechas_seleccionar = IndicadorLleno::where('id_indicador', $indicador->id)
    ->where('final', 'on')
    ->distinct()
    ->orderBy('fecha_periodo', 'asc')
    ->pluck('fecha_periodo');
 

 if($request->mostrar_mes){
     $ultimo_mes = IndicadorLleno::where('id_indicador', $indicador->id)->where('fecha_periodo', $request->mostrar_mes)->where('final', 'on')->first();   
 }
 else{
     $ultimo_mes = IndicadorLleno::where('id_indicador', $indicador->id)->where('final', 'on')->latest('fecha_periodo')->first();    
 }

 
 if(!$ultimo_mes)
{
    return back()->with('error', 'No hay información  para mostrar');
}

 $campos_llenos = IndicadorLleno::where('id_movimiento', $ultimo_mes->id_movimiento)->get();

 $adjunto = AdjuntoIndicador::where('id_movimiento', $ultimo_mes->id_movimiento)->first();

//Aqui va a ir el codigo que me permite consultar los datos del ultimo mes








    return view('user.analizando_indicador_user', compact('indicador', 'info_meses', 'promedios', 'graficar', 'historico', 'resultado', 'mejor_mes', 'peor_mes', 'campos_graficar', 'campo_graficar','datos_campo_graficar', 'ultimo_mes', 'fechas_seleccionar', 'campos_llenos', 'adjunto')); 

}







public function ver_indicador_desde_perspectiva(Request $request, Indicador $indicador, $inicio, $fin){

  //este es para mostrar los datos en el select
   $campos_graficar = IndicadorLleno::where('id_indicador', $indicador->id)->distinct()->pluck('nombre_campo');
  

//    $inicio = request()->filled('fecha_inicio')
//         ? Carbon::parse(request('fecha_inicio'), config('app.timezone'))
//             ->startOfDay()
//             ->utc()
//         : "2025-01-01T06:00:00.000000Z";



//     $fin = request()->filled('fecha_fin')
//         ? Carbon::parse(request('fecha_fin'), config('app.timezone'))
//             //->subMonth()    
//             ->endOfDay()
//             ->utc()

//         : Carbon::now(config('app.timezone'))
//             ->endOfYear()
//             ->utc();



    //datos para graficar...
    $campo_graficar = $request->campos_a_graficar;
    

    $datos_campo_graficar = IndicadorLleno::where('id_indicador', $indicador->id)->where('nombre_campo', $campo_graficar)->first();

    if(!$datos_campo_graficar){
        $datos_campo_graficar = IndicadorLleno::where('id_indicador', $indicador->id)->where('final', 'on')->first();

    }


    $campo_final = IndicadorLleno::where('id_indicador', $indicador->id)->where('final', 'on')->first();
    $campos_referencia = IndicadorLleno::where('id_indicador', $indicador->id)->where('referencia', 'on')->pluck('nombre_campo');



    // De aqui se obtienen los datos del analisis de datos
    $resultado = $this->calcularTendenciaKPI( $indicador->id, $indicador->meta_esperada, $indicador->tipo_indicador, $inicio, $fin); // o 'mayor_mejor'


    



$graficar = IndicadorLleno::where('id_indicador', $indicador->id)
    ->whereBetween('fecha_periodo', [$inicio, $fin])
    ->where(function ($q) use ($campo_graficar, $campo_final, $campos_referencia) {

        //si el usuario hizo un cambio de campo 
        if (!empty($campo_graficar)) {

            //si el usuario seleccion el campo que se grafica por default
            if($campo_graficar === $campo_final->nombre_campo){

                $q->where('final', 'on')
                ->orWhere('referencia', 'on');

            }

            else{

                if(in_array($campo_graficar, $campos_referencia->toArray())){
                    $q->where('nombre_campo', $campo_graficar);
                }
    
                //si el usuario selecciona un campo diferente
                else{
                    $q->where('nombre_campo', $campo_graficar);
                    
                }

            }
            
        }
         
        //si no hay campo seleccionado, es decir,, lo que se muestra desde el inicio.
        else {

            $q->where('final', 'on')
            ->orWhere('referencia', 'on');

        }

    })
->orderBy('fecha_periodo', 'asc')
->get();






//AQUI VA LA CONDICIONAL QUE VA A CAMBIAR TODO LOS DATOS JOJOJOJ

if(!empty($campo_graficar)){

    
    $info_meses = IndicadorLleno::where('id_indicador', $indicador->id)->where('nombre_campo', $campo_graficar)->whereBetween('fecha_periodo', [$inicio, $fin])->orderBy('fecha_periodo', 'desc')->get();


    $promedios = IndicadorLleno::select(
        DB::raw('YEAR(fecha_periodo) as anio'),
        DB::raw('AVG(informacion_campo) as promedio')
    )
    ->where('nombre_campo', $campo_graficar)
    ->where('id_indicador', $indicador->id)
    ->groupBy(DB::raw('YEAR(fecha_periodo)'))
    ->orderBy('anio')
    ->get();




    //Para sacar la estacionalidad
    $registros = IndicadorLleno::where('id_indicador', $indicador->id)
        ->where('nombre_campo', $campo_graficar)
        ->orderBy('fecha_periodo', 'desc')
        ->get();


    $historico = $registros->map(function ($item) {
            return [
                'mes_num' => Carbon::parse($item->fecha_periodo)->format('m'),
                'mes' => Carbon::parse($item->fecha_periodo)->locale('es')->translatedFormat('F'),
                'anio' => (int) Carbon::parse($item->fecha_periodo)->format('Y'),
                'valor' => (float) $item->informacion_campo
            ];
        })
        ->sortBy('mes_num')
        ->sortBy('anio')
        ->values();


        //para sacar el mejor y el peor mes

        $registros_mejor_peor_mes = IndicadorLleno::where('id_indicador', $indicador->id)
            ->where('nombre_campo', $campo_graficar)
            ->orderBy('fecha_periodo', 'desc')
            ->whereBetween('fecha_periodo', [$inicio, $fin])
            ->get();


        $historico_mejor_peor_mes = $registros_mejor_peor_mes->map(function ($item) {
                return [
                    'mes_num' => Carbon::parse($item->fecha_periodo)->format('m'),
                    'mes' => Carbon::parse($item->fecha_periodo)->locale('es')->translatedFormat('F'),
                    'anio' => (int) Carbon::parse($item->fecha_periodo)->format('Y'),
                    'valor' => (float) $item->informacion_campo
                ];
            })
            ->sortBy('mes_num')
            ->sortBy('anio')
            ->values();

        if($indicador->tipo_indicador == "riesgo"){

            $peor_mes = $historico_mejor_peor_mes->sortByDesc('valor')->first();
            $mejor_mes = $historico_mejor_peor_mes->sortBy('valor')->first();  
        }

        if($indicador->tipo_indicador == "normal"){

            $mejor_mes = $historico_mejor_peor_mes->sortByDesc('valor')->first();
            $peor_mes = $historico_mejor_peor_mes->sortBy('valor')->first();  

        }

        
        
        //para sacar el mejor y el peor mes



// Para sacar la estacionalidad
        $historico = $historico->map(function ($item) use ($historico) {

            $prev = $historico->first(function ($i) use ($item) {
                return $i['mes_num'] === $item['mes_num']
                    && $i['anio'] === ($item['anio'] - 1);
            });

            $item['valor_anterior'] = $prev['valor'] ?? null;

            $item['diferencia'] = $prev
                ? round($item['valor'] - $prev['valor'], 2)
                : null;

            return $item;
        });

        $historico = $historico->sortBy([
            ['anio', 'desc'],
            ['mes_num', 'desc']
        ])->values();
//Para sacar la estacionalidad



        if($request->mostrar_mes){
            $ultimo_mes = IndicadorLleno::where('nombre_campo', $campo_graficar)->where('fecha_periodo', $request->mostrar_mes)->first();   
        }
        else{
            $ultimo_mes = IndicadorLleno::where('nombre_campo', $campo_graficar)->latest('fecha_periodo')->first();
            
        }

        $campos_llenos = 'personalizado';
        //Aqui va a ir el codigo que me permite consultar los datos del ultimo mes



}



//CARGA TODOS LOS DATOS POR DEFAULT CON EL CAMPO FINAL COMO REFERENCIA
else{

    //Para mostrar los datos del indicador
    $info_meses = IndicadorLleno::where('id_indicador', $indicador->id)->where('final', 'on')->whereBetween('fecha_periodo', [$inicio, $fin])->orderBy('fecha_periodo', 'desc')->get();

    $promedios = IndicadorLleno::select(
        DB::raw('YEAR(fecha_periodo) as anio'),
        DB::raw('AVG(informacion_campo) as promedio')
    )
    ->where('final', 'on')
    ->where('id_indicador', $indicador->id)
    ->groupBy(DB::raw('YEAR(fecha_periodo)'))
    ->orderBy('anio')
    ->get();

    //Para sacar la estacionalidad
    $registros = IndicadorLleno::where('id_indicador', $indicador->id)
        ->where('final', 'on')
        ->orderBy('fecha_periodo', 'desc')
        ->get();


    $historico = $registros->map(function ($item) {
            return [
                'mes_num' => Carbon::parse($item->fecha_periodo)->format('m'),
                'mes' => Carbon::parse($item->fecha_periodo)->locale('es')->translatedFormat('F'),
                'anio' => (int) Carbon::parse($item->fecha_periodo)->format('Y'),
                'valor' => (float) $item->informacion_campo
            ];
        })
        ->sortBy('mes_num')
        ->sortBy('anio')
        ->values();


        //para sacar el mejor y el peor mes

        $registros_mejor_peor_mes = IndicadorLleno::where('id_indicador', $indicador->id)
            ->where('final', 'on')
            ->orderBy('fecha_periodo', 'desc')
            ->whereBetween('fecha_periodo', [$inicio, $fin])
            ->get();


        $historico_mejor_peor_mes = $registros_mejor_peor_mes->map(function ($item) {
                return [
                    'mes_num' => Carbon::parse($item->fecha_periodo)->format('m'),
                    'mes' => Carbon::parse($item->fecha_periodo)->locale('es')->translatedFormat('F'),
                    'anio' => (int) Carbon::parse($item->fecha_periodo)->format('Y'),
                    'valor' => (float) $item->informacion_campo
                ];
            })
            ->sortBy('mes_num')
            ->sortBy('anio')
            ->values();

        if($indicador->tipo_indicador == "riesgo"){

            $peor_mes = $historico_mejor_peor_mes->sortByDesc('valor')->first();
            $mejor_mes = $historico_mejor_peor_mes->sortBy('valor')->first();  
        }

        if($indicador->tipo_indicador == "normal"){

            $mejor_mes = $historico_mejor_peor_mes->sortByDesc('valor')->first();
            $peor_mes = $historico_mejor_peor_mes->sortBy('valor')->first();  

        }

        




// Para sacar la estacionalidad
        $historico = $historico->map(function ($item) use ($historico) {

            $prev = $historico->first(function ($i) use ($item) {
                return $i['mes_num'] === $item['mes_num']
                    && $i['anio'] === ($item['anio'] - 1);
            });

            $item['valor_anterior'] = $prev['valor'] ?? null;

            $item['diferencia'] = $prev
                ? round($item['valor'] - $prev['valor'], 2)
                : null;

            return $item;
        });

        $historico = $historico->sortBy([
            ['anio', 'desc'],
            ['mes_num', 'desc']
        ])->values();
//Para sacar la estacionalidaD






    
        if($request->mostrar_mes){
            $ultimo_mes = IndicadorLleno::where('id_indicador', $indicador->id)->where('fecha_periodo', $request->mostrar_mes)->where('final', 'on')->first();   
        }
        else{
            $ultimo_mes = IndicadorLleno::where('id_indicador', $indicador->id)->where('final', 'on')->latest()->first();
            
        }

        $campos_llenos = IndicadorLleno::where('id_movimiento', $ultimo_mes->id_movimiento)->get();
        //Aqui va a ir el codigo que me permite consultar los datos del ultimo mes




}
//CARGA TODOS LOS DATOS POR DEFAULT CON EL CAMPO FINAL COMO REFERENCIA







    //Aqui va a ir el codigo que me permite consultar los datos del ultimo mes
    $fechas_seleccionar = IndicadorLleno::where('id_indicador', $indicador->id)
    ->where('final', 'on')
    ->distinct()
    ->orderBy('fecha_periodo', 'asc')
    ->pluck('fecha_periodo');







//parece que no hace nda
   $registros_tendencia = IndicadorLleno::where('id_indicador', $indicador->id)
        ->where('final', 'on')
        ->orderBy('fecha_periodo', 'asc')
        ->whereBetween('fecha_periodo', [$inicio, $fin])
        ->get();
//parece que no hace nda


    $pie_final_referencia = $this->datosPieFinalReferencia($indicador, $inicio, $fin);

    return view('admin.analizando_indicador', compact('indicador', 'info_meses', 'promedios', 'graficar', 'historico', 'resultado', 'mejor_mes', 'peor_mes', 'campos_graficar', 'campo_graficar','datos_campo_graficar', 'ultimo_mes', 'fechas_seleccionar', 'campos_llenos', 'inicio', 'fin', 'pie_final_referencia')); 

}






public function analizar_indicador(Request $request, Indicador $indicador){


    //este es para mostrar los datos en el select
   $campos_graficar = IndicadorLleno::where('id_indicador', $indicador->id)->distinct()->pluck('nombre_campo');
  

   $inicio = request()->filled('fecha_inicio')
        ? Carbon::parse(request('fecha_inicio'), config('app.timezone'))
            ->startOfDay()
            ->utc()
        : "2026-01-01T06:00:00.000000Z";



    $fin = request()->filled('fecha_fin')
        ? Carbon::parse(request('fecha_fin'), config('app.timezone'))
            //->subMonth()    
            ->endOfDay()
            ->utc()

        : Carbon::now(config('app.timezone'))
            ->endOfYear()
            ->utc();



    //datos para graficar...
    $campo_graficar = $request->campos_a_graficar;
    

    $datos_campo_graficar = IndicadorLleno::where('id_indicador', $indicador->id)->where('nombre_campo', $campo_graficar)->first();

    if(!$datos_campo_graficar){
        $datos_campo_graficar = IndicadorLleno::where('id_indicador', $indicador->id)->where('final', 'on')->first();

    }


    $campo_final = IndicadorLleno::where('id_indicador', $indicador->id)->where('final', 'on')->first();
    $campos_referencia = IndicadorLleno::where('id_indicador', $indicador->id)->where('referencia', 'on')->pluck('nombre_campo');



    // De aqui se obtienen los datos del analisis de datos
    $resultado = $this->calcularTendenciaKPI( $indicador->id, $indicador->meta_esperada, $indicador->tipo_indicador, $inicio, $fin); // o 'mayor_mejor'


    



$graficar = IndicadorLleno::where('id_indicador', $indicador->id)
    ->whereBetween('fecha_periodo', [$inicio, $fin])
    ->where(function ($q) use ($campo_graficar, $campo_final, $campos_referencia) {

        //si el usuario hizo un cambio de campo 
        if (!empty($campo_graficar)) {

            //si el usuario seleccion el campo que se grafica por default
            if($campo_graficar === $campo_final->nombre_campo){

                $q->where('final', 'on')
                ->orWhere('referencia', 'on');

            }

            else{

                if(in_array($campo_graficar, $campos_referencia->toArray())){
                    $q->where('nombre_campo', $campo_graficar);
                }
    
                //si el usuario selecciona un campo diferente
                else{
                    $q->where('nombre_campo', $campo_graficar);
                    
                }

            }
            
        }
         
        //si no hay campo seleccionado, es decir,, lo que se muestra desde el inicio.
        else {

            $q->where('final', 'on')
            ->orWhere('referencia', 'on');

        }

    })
->orderBy('fecha_periodo', 'asc')
->get();






//AQUI VA LA CONDICIONAL QUE VA A CAMBIAR TODO LOS DATOS JOJOJOJ

if(!empty($campo_graficar)){

    
    $info_meses = IndicadorLleno::where('id_indicador', $indicador->id)->where('nombre_campo', $campo_graficar)->whereBetween('fecha_periodo', [$inicio, $fin])->orderBy('fecha_periodo', 'desc')->get();


    $promedios = IndicadorLleno::select(
        DB::raw('YEAR(fecha_periodo) as anio'),
        DB::raw('AVG(informacion_campo) as promedio')
    )
    ->where('nombre_campo', $campo_graficar)
    ->where('id_indicador', $indicador->id)
    ->groupBy(DB::raw('YEAR(fecha_periodo)'))
    ->orderBy('anio')
    ->get();




    //Para sacar la estacionalidad
    $registros = IndicadorLleno::where('id_indicador', $indicador->id)
        ->where('nombre_campo', $campo_graficar)
        ->orderBy('fecha_periodo', 'desc')
        ->get();


    $historico = $registros->map(function ($item) {
            return [
                'mes_num' => Carbon::parse($item->fecha_periodo)->format('m'),
                'mes' => Carbon::parse($item->fecha_periodo)->locale('es')->translatedFormat('F'),
                'anio' => (int) Carbon::parse($item->fecha_periodo)->format('Y'),
                'valor' => (float) $item->informacion_campo
            ];
        })
        ->sortBy('mes_num')
        ->sortBy('anio')
        ->values();


        //para sacar el mejor y el peor mes

        $registros_mejor_peor_mes = IndicadorLleno::where('id_indicador', $indicador->id)
            ->where('nombre_campo', $campo_graficar)
            ->orderBy('fecha_periodo', 'desc')
            ->whereBetween('fecha_periodo', [$inicio, $fin])
            ->get();


        $historico_mejor_peor_mes = $registros_mejor_peor_mes->map(function ($item) {
                return [
                    'mes_num' => Carbon::parse($item->fecha_periodo)->format('m'),
                    'mes' => Carbon::parse($item->fecha_periodo)->locale('es')->translatedFormat('F'),
                    'anio' => (int) Carbon::parse($item->fecha_periodo)->format('Y'),
                    'valor' => (float) $item->informacion_campo
                ];
            })
            ->sortBy('mes_num')
            ->sortBy('anio')
            ->values();

        if($indicador->tipo_indicador == "riesgo"){

            $peor_mes = $historico_mejor_peor_mes->sortByDesc('valor')->first();
            $mejor_mes = $historico_mejor_peor_mes->sortBy('valor')->first();  
        }

        if($indicador->tipo_indicador == "normal"){

            $mejor_mes = $historico_mejor_peor_mes->sortByDesc('valor')->first();
            $peor_mes = $historico_mejor_peor_mes->sortBy('valor')->first();  

        }

        
        
        //para sacar el mejor y el peor mes



// Para sacar la estacionalidad
        $historico = $historico->map(function ($item) use ($historico) {

            $prev = $historico->first(function ($i) use ($item) {
                return $i['mes_num'] === $item['mes_num']
                    && $i['anio'] === ($item['anio'] - 1);
            });

            $item['valor_anterior'] = $prev['valor'] ?? null;

            $item['diferencia'] = $prev
                ? round($item['valor'] - $prev['valor'], 2)
                : null;

            return $item;
        });

        $historico = $historico->sortBy([
            ['anio', 'desc'],
            ['mes_num', 'desc']
        ])->values();
//Para sacar la estacionalidad



        if($request->mostrar_mes){
            $ultimo_mes = IndicadorLleno::where('id_indicador', $indicador->id)
                ->where('nombre_campo', $campo_graficar)
                ->where('fecha_periodo', $request->mostrar_mes)
                ->first();
            if(!$ultimo_mes){
                //El mostrar_mes viene de otro campo (stale en la URL), usamos el ultimo registro del campo actual
                $ultimo_mes = IndicadorLleno::where('id_indicador', $indicador->id)
                    ->where('nombre_campo', $campo_graficar)
                    ->whereBetween('fecha_periodo', [$inicio, $fin])
                    ->orderBy('fecha_periodo', 'desc')
                    ->first();
                if(!$ultimo_mes){
                    $ultimo_mes = IndicadorLleno::where('id_indicador', $indicador->id)
                        ->where('nombre_campo', $campo_graficar)
                        ->orderBy('fecha_periodo', 'desc')
                        ->first();
                }
            }
        }
        else{
            $ultimo_mes = IndicadorLleno::where('id_indicador', $indicador->id)
                ->where('nombre_campo', $campo_graficar)
                ->whereBetween('fecha_periodo', [$inicio, $fin])
                ->orderBy('fecha_periodo', 'desc')
                ->first();
            if(!$ultimo_mes){
                $ultimo_mes = IndicadorLleno::where('id_indicador', $indicador->id)
                    ->where('nombre_campo', $campo_graficar)
                    ->orderBy('fecha_periodo', 'desc')
                    ->first();
            }

        }

        $campos_llenos = 'personalizado';
        //Aqui va a ir el codigo que me permite consultar los datos del ultimo mes



}



//CARGA TODOS LOS DATOS POR DEFAULT CON EL CAMPO FINAL COMO REFERENCIA
else{

    //Para mostrar los datos del indicador
    $info_meses = IndicadorLleno::where('id_indicador', $indicador->id)->where('final', 'on')->whereBetween('fecha_periodo', [$inicio, $fin])->orderBy('fecha_periodo', 'desc')->get();

    $promedios = IndicadorLleno::select(
        DB::raw('YEAR(fecha_periodo) as anio'),
        DB::raw('AVG(informacion_campo) as promedio')
    )
    ->where('final', 'on')
    ->where('id_indicador', $indicador->id)
    ->groupBy(DB::raw('YEAR(fecha_periodo)'))
    ->orderBy('anio')
    ->get();

    //Para sacar la estacionalidad
    $registros = IndicadorLleno::where('id_indicador', $indicador->id)
        ->where('final', 'on')
        ->orderBy('fecha_periodo', 'desc')
        ->get();


        

    $historico = $registros->map(function ($item) {
            return [
                'mes_num' => Carbon::parse($item->fecha_periodo)->format('m'),
                'mes' => Carbon::parse($item->fecha_periodo)->locale('es')->translatedFormat('F'),
                'anio' => (int) Carbon::parse($item->fecha_periodo)->format('Y'),
                'valor' => (float) $item->informacion_campo
            ];
        })
        ->sortBy('mes_num')
        ->sortBy('anio')
        ->values();


        //para sacar el mejor y el peor mes

        $registros_mejor_peor_mes = IndicadorLleno::where('id_indicador', $indicador->id)
            ->where('final', 'on')
            ->orderBy('fecha_periodo', 'desc')
            ->whereBetween('fecha_periodo', [$inicio, $fin])
            ->get();


        $historico_mejor_peor_mes = $registros_mejor_peor_mes->map(function ($item) {
                return [
                    'mes_num' => Carbon::parse($item->fecha_periodo)->format('m'),
                    'mes' => Carbon::parse($item->fecha_periodo)->locale('es')->translatedFormat('F'),
                    'anio' => (int) Carbon::parse($item->fecha_periodo)->format('Y'),
                    'valor' => (float) $item->informacion_campo
                ];
            })
            ->sortBy('mes_num')
            ->sortBy('anio')
            ->values();

        if($indicador->tipo_indicador == "riesgo"){

            $peor_mes = $historico_mejor_peor_mes->sortByDesc('valor')->first();
            $mejor_mes = $historico_mejor_peor_mes->sortBy('valor')->first();  
        }

        if($indicador->tipo_indicador == "normal"){

            $mejor_mes = $historico_mejor_peor_mes->sortByDesc('valor')->first();
            $peor_mes = $historico_mejor_peor_mes->sortBy('valor')->first();  

        }

        




// Para sacar la estacionalidad
        $historico = $historico->map(function ($item) use ($historico) {

            $prev = $historico->first(function ($i) use ($item) {
                return $i['mes_num'] === $item['mes_num']
                    && $i['anio'] === ($item['anio'] - 1);
            });

            $item['valor_anterior'] = $prev['valor'] ?? null;

            $item['diferencia'] = $prev
                ? round($item['valor'] - $prev['valor'], 2)
                : null;

            return $item;
        });

        $historico = $historico->sortBy([
            ['anio', 'desc'],
            ['mes_num', 'desc']
        ])->values();
//Para sacar la estacionalidaD






    
        if($request->mostrar_mes){
            $ultimo_mes = IndicadorLleno::where('id_indicador', $indicador->id)->where('fecha_periodo', $request->mostrar_mes)->where('final', 'on')->first();
        }
        else{
            $ultimo_mes = IndicadorLleno::where('id_indicador', $indicador->id)->where('final', 'on')->orderBy('fecha_periodo', 'desc')->first();
            
        }

        if(isset($ultimo_mes->id_movimiento)){
            $campos_llenos = IndicadorLleno::where('id_movimiento', $ultimo_mes->id_movimiento)->get();
            //Aqui va a ir el codigo que me permite consultar los datos del ultimo mes

        }
        else{
            return back()->with("error", "No hya información del indicador para mostrar");
        }





}
//CARGA TODOS LOS DATOS POR DEFAULT CON EL CAMPO FINAL COMO REFERENCIA







    //Aqui va a ir el codigo que me permite consultar los datos del ultimo mes
    $fechas_seleccionar = IndicadorLleno::where('id_indicador', $indicador->id)
    ->where('final', 'on')
    ->distinct()
    ->orderBy('fecha_periodo', 'asc')
    ->pluck('fecha_periodo');







//parece que no hace nda
   $registros_tendencia = IndicadorLleno::where('id_indicador', $indicador->id)
        ->where('final', 'on')
        ->orderBy('fecha_periodo', 'asc')
        ->whereBetween('fecha_periodo', [$inicio, $fin])
        ->get();
//parece que no hace nda


//parece que no hace nda
  $registros = IndicadorLleno::where('id_indicador', $indicador->id)
        ->whereBetween('fecha_periodo', [$inicio, $fin])
        ->get();
//parece que no hace nda

    //return view('user.analizando_indicador_user', compact('indicador', 'info_meses', 'promedios', 'graficar', 'historico', 'resultado', 'mejor_mes', 'peor_mes'));



    //cruzados
    $indicadores = Indicador::all();
    $cruzados = IndicadorCruzado::with('indicadorHijo')->where('id_indicador_padre', $indicador->id)->get();

    $pie_final_referencia = $this->datosPieFinalReferencia($indicador, $inicio, $fin);

    return view('admin.analizando_indicador', compact('indicador', 'info_meses', 'promedios', 'graficar', 'historico', 'resultado', 'mejor_mes', 'peor_mes', 'campos_graficar', 'campo_graficar', 'datos_campo_graficar', 'ultimo_mes', 'fechas_seleccionar', 'campos_llenos', 'indicadores', 'cruzados', 'pie_final_referencia')); 

}




public function comparar_indicador(Request $request, Indicador $indicador)
{
    $indicadores = Indicador::with('departamento')
        ->where('id', '!=', $indicador->id)
        ->orderBy('nombre')
        ->get();

    $inicio = $request->filled('fecha_inicio')
        ? Carbon::parse($request->input('fecha_inicio'), config('app.timezone'))
            ->startOfDay()
            ->utc()
        : Carbon::now(config('app.timezone'))
            ->startOfYear()
            ->utc();

    $fin = $request->filled('fecha_fin')
        ? Carbon::parse($request->input('fecha_fin'), config('app.timezone'))
            ->endOfDay()
            ->utc()
        : Carbon::now(config('app.timezone'))
            ->endOfYear()
            ->utc();

    $actual = $this->datosComparacion($indicador, $inicio, $fin);

    $comparado = null;
    if ($request->filled('con') && $request->input('con') != $indicador->id) {
        $otro = Indicador::find($request->input('con'));

        if ($otro) {
            $comparado = $this->datosComparacion($otro, $inicio, $fin);
        }
    }

    $tipo = in_array($request->input('tipo'), ['line', 'bar', 'doughnut'], true)
        ? $request->input('tipo')
        : 'line';

    return view('admin.comparar_indicador', compact('indicador', 'indicadores', 'actual', 'comparado', 'inicio', 'fin', 'tipo'));
}

private function datosComparacion(Indicador $indicador, $inicio, $fin)
{
    $registros = IndicadorLleno::where('id_indicador', $indicador->id)
        ->where('final', 'on')
        ->whereBetween('fecha_periodo', [$inicio, $fin])
        ->orderBy('fecha_periodo', 'asc')
        ->get();

    $datos_por_mes = $registros->mapWithKeys(function ($item) {
        return [Carbon::parse($item->fecha_periodo)->format('Y-m') => (float) $item->informacion_campo];
    });

    $meses = array_keys($datos_por_mes->toArray());

    $promedio = $registros->count() > 0
        ? $registros->avg('informacion_campo')
        : null;

    $resultado = $this->calcularTendenciaKPI($indicador->id, $indicador->meta_esperada, $indicador->tipo_indicador, $inicio, $fin);

    $mejor_mes = null;
    $peor_mes = null;

    $registros_best = $registros->map(function ($item) {
        return [
            'mes' => Carbon::parse($item->fecha_periodo)->locale('es')->translatedFormat('F'),
            'anio' => (int) Carbon::parse($item->fecha_periodo)->format('Y'),
            'valor' => (float) $item->informacion_campo,
        ];
    });

    if ($registros_best->count() > 0) {
        if ($indicador->tipo_indicador == 'riesgo') {
            $peor_mes = $registros_best->sortByDesc('valor')->first();
            $mejor_mes = $registros_best->sortBy('valor')->first();
        } else {
            $mejor_mes = $registros_best->sortByDesc('valor')->first();
            $peor_mes = $registros_best->sortBy('valor')->first();
        }
    }

    return [
        'indicador'        => $indicador,
        'registros'        => $registros,
        'datos_por_mes'    => $datos_por_mes,
        'meses'            => $meses,
        'promedio'         => $promedio,
        'resultado'        => $resultado,
        'mejor_mes'        => $mejor_mes,
        'peor_mes'         => $peor_mes,
    ];
}

public function comparar_indicador_usuario(Request $request, Indicador $indicador)
{
    abort_unless($this->puedeVerIndicadorUsuario($indicador->id), 403);

    $userDepto = Auth::user()->id_departamento;

    $indicadores = Indicador::with('departamento')
        ->where('id', '!=', $indicador->id)
        ->where(function ($q) use ($userDepto) {
            $q->where('indicadores.id_departamento', $userDepto)
              ->orWhereHas('departamentosForaneos', function ($q2) use ($userDepto) {
                  $q2->where('id_departamento', $userDepto);
              });
        })
        ->orderBy('nombre')
        ->get();

    $inicio = $request->filled('fecha_inicio')
        ? Carbon::parse($request->input('fecha_inicio'), config('app.timezone'))
            ->startOfDay()
            ->utc()
        : Carbon::now(config('app.timezone'))
            ->startOfYear()
            ->utc();

    $fin = $request->filled('fecha_fin')
        ? Carbon::parse($request->input('fecha_fin'), config('app.timezone'))
            ->endOfDay()
            ->utc()
        : Carbon::now(config('app.timezone'))
            ->endOfYear()
            ->utc();

    $actual = $this->datosComparacion($indicador, $inicio, $fin);

    $comparado = null;
    if ($request->filled('con') && $request->input('con') != $indicador->id) {
        $otro = Indicador::find($request->input('con'));

        if ($otro) {
            $comparado = $this->datosComparacion($otro, $inicio, $fin);
        }
    }

    $tipo = in_array($request->input('tipo'), ['line', 'bar', 'doughnut'], true)
        ? $request->input('tipo')
        : 'line';

    return view('user.comparar_indicador', compact('indicador', 'indicadores', 'actual', 'comparado', 'inicio', 'fin', 'tipo'));
}



function calcularTendenciaKPI($indicadorId, $meta, $tipo, $inicio, $fin)
{
    // =========================
    // 1. OBTENER DATOS
    // =========================

    $registros = IndicadorLleno::where('id_indicador', $indicadorId)
        ->where('final', 'on')
        ->whereBetween('fecha_periodo', [$inicio, $fin])
        ->orderBy('fecha_periodo', 'asc')
        ->get();






    $valores = $registros->pluck('informacion_campo')
        ->map(fn($v) => (float) $v)
        ->toArray();

    $n = count($valores);

    if ($n < 2) {
        return ['mensaje' => 'Sin suficiente información'];
    }

    // =========================
    // 2. EJE X
    // =========================
    $x = range(1, $n);

    $sumX = array_sum($x);
    $sumY = array_sum($valores);

    $sumXY = 0;
    $sumX2 = 0;

    for ($i = 0; $i < $n; $i++) {
        $sumXY += $x[$i] * $valores[$i];
        $sumX2 += $x[$i] * $x[$i];
    }

    // =========================
    // 3. PENDIENTE
    // =========================
    $m = ($n * $sumXY - $sumX * $sumY) / ($n * $sumX2 - pow($sumX, 2));

    // =========================
    // 4. PROMEDIO
    // =========================
    $promedio = $sumY / $n;

    // =========================
    // 5. DESVIACIÓN
    // =========================
    $suma = 0;
    foreach ($valores as $v) {
        $suma += pow($v - $promedio, 2);
    }

    $varianza = $suma / $n;
    $desviacion = sqrt($varianza);

    // =========================
    // 6. UMBRAL
    // =========================
    $umbral = $desviacion * 0.5;

    // =========================
    // 7. TENDENCIA
    // =========================
    if ($tipo == 'normal') {
        if ($m > $umbral) $tendencia = 'mejora';
        elseif ($m < -$umbral) $tendencia = 'deterioro';
        else $tendencia = 'estable';
    } else {
        if ($m < -$umbral) $tendencia = 'mejora';
        elseif ($m > $umbral) $tendencia = 'deterioro';
        else $tendencia = 'estable';
    }

    // =========================
    // 8. CAMBIO
    // =========================
    $inicioVal = $valores[0];
    $ultimo = end($valores);

    $cambio = $ultimo - $inicioVal;

    $cambioPorcentual = ($inicioVal != 0)
        ? (($cambio / $inicioVal) * 100)
        : 0;

    // =========================
    // 9. ESTABILIDAD
    // =========================
    if ($desviacion < ($promedio * 0.05)) {
        $estabilidad = 'muy estable';
    } elseif ($desviacion < ($promedio * 0.15)) {
        $estabilidad = 'moderado';
    } else {
        $estabilidad = 'volatil';
    }

    // =========================
    // 10. CUMPLIMIENTO ACTUAL
    // =========================
    if ($tipo === 'normal') {
        $cumplimiento = ($ultimo >= $meta) ? 'en meta' : 'fuera de meta';
    } else {
        $cumplimiento = ($ultimo <= $meta) ? 'en meta' : 'fuera de meta';
    }

    // =========================
    // 10.1 CUMPLIMIENTO HISTÓRICO
    // =========================
    $cumplen = 0;

    foreach ($valores as $v) {
        if ($tipo === 'normal') {
            if ($v >= $meta) $cumplen++;
        } else {
            if ($v <= $meta) $cumplen++;
        }
    }

    $porcentajeCumplimiento = ($cumplen / $n) * 100;

    if ($porcentajeCumplimiento >= 80) {
        $estadoHistorico = 'historicamente en meta';
    } elseif ($porcentajeCumplimiento >= 50) {
        $estadoHistorico = 'cumplimiento irregular';
    } else {
        $estadoHistorico = 'mayormente fuera de meta';
    }

    // =========================
    // 10.2 Cambio brusco
    // =========================
        $caidaBrusca = false;
        $subidaBrusca = false;

        if ($n >= 2) {
            $ultimoCambio = $valores[$n - 1] - $valores[$n - 2];

            if ($ultimoCambio < 0 && abs($ultimoCambio) > (2 * $desviacion)) {
                $caidaBrusca = true;
            }

            if ($ultimoCambio > 0 && abs($ultimoCambio) > (2 * $desviacion)) {
                $subidaBrusca = true;
            }
        }

    // =========================
    // 11. R²
    // =========================
    $mediaX = $sumX / $n;
    $mediaY = $promedio;

    $ssTot = 0;
    $ssRes = 0;

    for ($i = 0; $i < $n; $i++) {
        $yPred = $m * $x[$i] + ($mediaY - $m * $mediaX);

        $ssTot += pow($valores[$i] - $mediaY, 2);
        $ssRes += pow($valores[$i] - $yPred, 2);
    }

    $r2 = ($ssTot != 0) ? (1 - ($ssRes / $ssTot)) : 0;

    if ($r2 > 0.8) $fuerza = 'fuerte';
    elseif ($r2 > 0.5) $fuerza = 'media';
    else $fuerza = 'debil';

    // =========================
    // 12. ANOMALÍAS
    // =========================
    $anomalias = [];

    foreach ($valores as $i => $v) {
        if (abs($v - $promedio) > (2 * $desviacion)) {
            $anomalias[] = ['indice' => $i, 'valor' => $v];
        }
    }

    // =========================
    // 13. VELOCIDAD
    // =========================
    $velocidades = [];

    for ($i = 1; $i < $n; $i++) {
        $velocidades[] = $valores[$i] - $valores[$i - 1];
    }

    $velocidadPromedio = count($velocidades) > 0
        ? array_sum($velocidades) / count($velocidades)
        : 0;

    // =========================
    // 14. DISTANCIA META
    // =========================
    $meta = (float) $meta;

    $distanciaMeta = $ultimo - $meta;

    $distanciaPorcentual = ($meta != 0)
        ? (($distanciaMeta / $meta) * 100)
        : 0;

    // =========================
    // 15. PROYECCIÓN
    // =========================
    $siguiente = $m * ($n + 1) + ($mediaY - $m * $mediaX);

    // =========================
    // 16. MENSAJE INTELIGENTE
    // =========================
    $mensajes = [];

    if ($tendencia == 'mejora') $mensajes[] = 'Tendencia positiva';
    if ($tendencia == 'deterioro') $mensajes[] = 'Tendencia negativa';
    if ($fuerza == 'debil') $mensajes[] = 'Comportamiento inestable';
    if ($cumplimiento == 'fuera de meta') $mensajes[] = 'No cumple meta';

    if ($cumplimiento == 'fuera de meta' && $porcentajeCumplimiento > 70) {
        $mensajes[] = 'Históricamente cumplía, pero cayó recientemente';
    }

    
    if ($caidaBrusca) {
        $mensajes[] = 'Caída brusca detectada';
    }


    if (count($anomalias) > 0) $mensajes[] = 'Hay anomalías';

    $mensaje = implode(' | ', $mensajes);

    // =========================
    // RETURN FINAL
    // =========================
    return [

        'tendencia' => $tendencia,
        'pendiente' => $m,
        'umbral' => $umbral,
        'desviacion' => $desviacion,
        'promedio' => $promedio,
        'valores' => $valores,
        'cambio' => $cambio,
        'cambio_porcentual' => $cambioPorcentual,
        'estabilidad' => $estabilidad,
        'cumplimiento' => $cumplimiento,
        'mensaje' => $mensaje,
        'ultimo_valor' => $ultimo,
        'subida_brusca' => $subidaBrusca,

        'fuerza_tendencia' => $fuerza,
        'r2' => $r2,
        'anomalias' => $anomalias,
        'velocidad_promedio' => $velocidadPromedio,
        'distancia_meta' => $distanciaMeta,
        'distancia_meta_porcentual' => $distanciaPorcentual,
        'proyeccion_siguiente' => $siguiente,

        'estado_historico' => $estadoHistorico,
        'porcentaje_cumplimiento' => $porcentajeCumplimiento,
        'caida_brusca' => $caidaBrusca,

    
    ];
}







public function indicadores_revision(){


    $inicio = now()->subMonth()->startOfMonth();
    $fin = now()->startOfMonth();

    $indicadores = Indicador::with(['indicadorLleno' => function ($query) use ($inicio, $fin) {
        $query->select('id', 'id_indicador', 'final', 'informacion_campo')
            ->whereBetween('fecha_periodo', [$inicio, $fin])
            ->where('final', 'on');
    }])->get();


    return view('admin.revision_mes_indicadores', compact('indicadores'));

}


//Datos para la grafica de pie: campos con final on y referencia on,
 //tomando el ultimo valor dentro del rango de fechas
 private function datosPieFinalReferencia(Indicador $indicador, $inicio, $fin)
 {
     $colores = [];
     foreach (CampoCalculado::where('id_indicador', $indicador->id)->whereNotNull('color')->pluck('color', 'nombre') as $nombre => $color) {
         $colores[$nombre] = $color;
     }
     foreach (CampoVacio::where('id_indicador', $indicador->id)->whereNotNull('color')->pluck('color', 'nombre') as $nombre => $color) {
         $colores[$nombre] = $color;
     }

     return IndicadorLleno::where('id_indicador', $indicador->id)
         ->where(function ($q) {
             $q->where('final', 'on')->orWhere('referencia', 'on');
         })
         ->whereBetween('fecha_periodo', [$inicio, $fin])
         ->orderBy('fecha_periodo', 'asc')
         ->get()
         ->groupBy('nombre_campo')
         ->map(function ($items) use ($colores) {
             $ultimo = $items->last();
             return [
                 'nombre_campo' => $ultimo->nombre_campo,
                 'valor' => (float) $ultimo->informacion_campo,
                 'color' => $colores[$ultimo->nombre_campo] ?? null,
             ];
         })
         ->values();
 }


 //El periodo manual de llenado aplica solo si el switch global esta encendido
 //y el departamento del usuario esta en la lista permitida
 private function periodoManualActivoParaUsuario(): string
 {
     if (Configuracion::valor('fecha_periodo_manual', '0') !== '1') {
         return '0';
     }

     $lista = json_decode(Configuracion::valor('fecha_periodo_manual_departamentos', '[]'), true) ?? [];
     $lista = array_map('intval', $lista);

     return in_array((int) Auth::user()->id_departamento, $lista) ? '1' : '0';
 }


 private function puedeVerIndicadorUsuario(int $id_indicador): bool
{
    $userDepto = (int) Auth::user()->id_departamento;

    return Indicador::where('id', $id_indicador)
        ->where(function ($q) use ($userDepto) {
            $q->where('id_departamento', $userDepto)
              ->orWhereHas('departamentosForaneos', function ($q2) use ($userDepto) {
                  $q2->where('departamentos.id', $userDepto);
              });
        })
        ->exists();
}













}
