<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recordatorio;
use App\Models\LogBalanced;

class recordatorioController extends Controller
{

    public function index(){

        $recordatorios = Recordatorio::orderBy('fecha', 'asc')->get();

        return view('admin.gestionar_recordatorios', compact('recordatorios'));

    }


    public function store(Request $request){

        $autor = 'Id: '.auth()->guard('admin')->user()->id.' - '.auth()->guard('admin')->user()->nombre .' - '. auth()->guard('admin')->user()->puesto;

        $request->validate([

            'titulo_recordatorio' => 'required',
            'descripcion_recordatorio' => 'required',
            'fecha_recordatorio' => 'required|date'

        ]);


        $recordatorio = Recordatorio::create([
            'titulo' => $request->titulo_recordatorio,
            'descripcion' => $request->descripcion_recordatorio,
            'fecha' => $request->fecha_recordatorio
        ]);

        LogBalanced::create([
            'autor' => $autor,
            'accion' => "add",
            'descripcion' => "Se agrego el recordatorio: {$recordatorio->titulo} (ID: {$recordatorio->id})",
            'ip' => request()->ip()
        ]);

        return back()->with('success', 'El recordatorio fue agregado!');

    }


    public function update(Request $request, Recordatorio $recordatorio){

        $autor = 'Id: '.auth()->guard('admin')->user()->id.' - '.auth()->guard('admin')->user()->nombre .' - '. auth()->guard('admin')->user()->puesto;

        $request->validate([

            'titulo_recordatorio' => 'required',
            'descripcion_recordatorio' => 'required',
            'fecha_recordatorio' => 'required|date'

        ]);

        $recordatorio->update([
            'titulo' => $request->titulo_recordatorio,
            'descripcion' => $request->descripcion_recordatorio,
            'fecha' => $request->fecha_recordatorio
        ]);

        LogBalanced::create([
            'autor' => $autor,
            'accion' => "update",
            'descripcion' => "Se actualizo el recordatorio: {$recordatorio->titulo} (ID: {$recordatorio->id})",
            'ip' => request()->ip()
        ]);

        return back()->with('editado', 'El recordatorio fue actualizado!');

    }


    public function delete(Recordatorio $recordatorio){

        $autor = 'Id: '.auth()->guard('admin')->user()->id.' - '.auth()->guard('admin')->user()->nombre .' - '. auth()->guard('admin')->user()->puesto;

        $titulo_recordatorio = $recordatorio->titulo;
        $id_recordatorio = $recordatorio->id;

        $recordatorio->delete();

        LogBalanced::create([
            'autor' => $autor,
            'accion' => "deleted",
            'descripcion' => "Se elimino el recordatorio: {$titulo_recordatorio} (ID: {$id_recordatorio})",
            'ip' => request()->ip()
        ]);

        return back()->with('eliminado', 'El recordatorio '.$titulo_recordatorio.' fue eliminado');

    }

}