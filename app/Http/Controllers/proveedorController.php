<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proveedor;
use App\Models\ProveedorCategoria;
use App\Models\EvaluacionProveedor;
use App\Models\LogBalanced;
use Illuminate\Support\Facades\DB;

class proveedorController extends Controller
{
    
    public function proveedores_show_admin(){

        $proveedores = Proveedor::with('evaluacion_proveedores','categoria')->get();

        $categorias = ProveedorCategoria::withCount('proveedores')->orderBy('nombre')->get();

        return view('admin.gestionar_proveedores', compact('proveedores', 'categorias'));

    }


    public function proveedor_store(Request $request){

        $autor = 'Id: '.auth()->guard('admin')->user()->id.' - '.auth()->guard('admin')->user()->nombre .' - '. $puesto_autor = auth()->guard('admin')->user()->puesto;

        $request->validate([

            'nombre_proveedor' => 'required|unique:proveedores,nombre',
            'descripcion_proveedor' => 'required',
            'categoria_proveedor' => 'required|integer|exists:proveedor_categorias,id'

        ]);


        $proveedor = Proveedor::create([
            'nombre' => $request->nombre_proveedor,
            'descripcion' => $request->descripcion_proveedor,
            'id_categoria' => $request->categoria_proveedor
        ]);

        $categoria = ProveedorCategoria::find($request->categoria_proveedor);

        LogBalanced::create([
            'autor' => $autor,
            'accion' => "add",
            'descripcion' => "Se agrego el proveedor: {$proveedor->nombre} (ID: {$proveedor->id}) con categoría: ".($categoria->nombre ?? 'Sin categoría'),
            'ip' => request()->ip() 
        ]);

        return back()->with('success', 'El proveedor fue agregado!');


    }


    public function proveedor_update(Request $request, Proveedor $proveedor){

        $autor = 'Id: '.auth()->guard('admin')->user()->id.' - '.auth()->guard('admin')->user()->nombre .' - '. auth()->guard('admin')->user()->puesto;

        $request->validate([

            'nombre_proveedor' => 'required|unique:proveedores,nombre,'.$proveedor->id,
            'descripcion_proveedor' => 'required',
            'categoria_proveedor' => 'required|integer|exists:proveedor_categorias,id'

        ]);

        $antes = "{$proveedor->nombre} | {$proveedor->descripcion} | ".($proveedor->categoria->nombre ?? 'Sin categoría');

        $proveedor->update([
            'nombre' => $request->nombre_proveedor,
            'descripcion' => $request->descripcion_proveedor,
            'id_categoria' => $request->categoria_proveedor
        ]);

        $categoria = ProveedorCategoria::find($request->categoria_proveedor);

        $despues = "{$proveedor->nombre} | {$proveedor->descripcion} | ".($categoria->nombre ?? 'Sin categoría');

        LogBalanced::create([
            'autor' => $autor,
            'accion' => "edit",
            'descripcion' => "Se actualizó el proveedor (ID: {$proveedor->id}). Antes: [{$antes}] -> Ahora: [{$despues}]",
            'ip' => request()->ip()
        ]);

        return back()->with('actualizado', 'El proveedor fue actualizado!');

    }



    public function proveedor_delete(Proveedor $proveedor){

        $autor = 'Id: '.auth()->guard('admin')->user()->id.' - '.auth()->guard('admin')->user()->nombre .' - '. $puesto_autor = auth()->guard('admin')->user()->puesto;

        try{

            $nombre_proveedor = $proveedor->nombre;
            $id_proveedor = $proveedor->id;
            
            $proveedor->delete();
            
            LogBalanced::create([
                'autor' => $autor,
                'accion' => "deleted",
                'descripcion' => "Se elimino el proveedor: {$nombre_proveedor} (ID: {$id_proveedor})",
                'ip' => request()->ip() 
            ]);
            
             return back()->with('eliminado', 'El proveedor '.$nombre_proveedor.' fue eliminado');
        
        } catch (\Illuminate\Database\QueryException $e) {
            
            if ($e->getCode() == '23000') {
                return redirect()->back()->with('error', 'No se puede eliminar este proveedor porque está siendo utilizado en una evaluación de proveedores.');
        
        }

        return redirect()->back()->with('error', 'Ocurrió un error inesperado al intentar eliminar el proveedor.');
        }
    }

    public function proveedor_delete_all(){

        $autor = 'Id: '.auth()->guard('admin')->user()->id.' - '.auth()->guard('admin')->user()->nombre .' - '. auth()->guard('admin')->user()->puesto;

        $total = Proveedor::count();

        if ($total > 0) {
            DB::statement('SET FOREIGN_KEY_CHECKS=0');
            EvaluacionProveedor::truncate();
            Proveedor::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1');

            LogBalanced::create([
                'autor' => $autor,
                'accion' => "deleted",
                'descripcion' => "Se eliminaron todos los proveedores ({$total} registros)",
                'ip' => request()->ip()
            ]);
        }

        return back()->with("eliminado", "Todos los proveedores fueron eliminados!");

    }

    public function categoria_store(Request $request){

        $autor = 'Id: '.auth()->guard('admin')->user()->id.' - '.auth()->guard('admin')->user()->nombre .' - '. auth()->guard('admin')->user()->puesto;

        $request->validate([
            'nombre_categoria' => 'required|string|max:255|unique:proveedor_categorias,nombre'
        ]);

        $categoria = ProveedorCategoria::create([
            'nombre' => $request->nombre_categoria
        ]);

        LogBalanced::create([
            'autor' => $autor,
            'accion' => "add",
            'descripcion' => "Se agregó la categoría de proveedor: {$categoria->nombre} (ID: {$categoria->id})",
            'ip' => request()->ip()
        ]);

        return back()->with('success', 'La categoría fue agregada!');
    }

    public function categoria_update(Request $request, ProveedorCategoria $categoria){

        $autor = 'Id: '.auth()->guard('admin')->user()->id.' - '.auth()->guard('admin')->user()->nombre .' - '. auth()->guard('admin')->user()->puesto;

        $request->validate([
            'nombre_categoria' => 'required|string|max:255|unique:proveedor_categorias,nombre,'.$categoria->id
        ]);

        $antes = $categoria->nombre;
        $categoria->update(['nombre' => $request->nombre_categoria]);

        LogBalanced::create([
            'autor' => $autor,
            'accion' => "edit",
            'descripcion' => "Se actualizó la categoría de proveedor (ID: {$categoria->id}). Antes: [{$antes}] -> Ahora: [{$categoria->nombre}]",
            'ip' => request()->ip()
        ]);

        return back()->with('actualizado', 'La categoría fue actualizada!');
    }

    public function categoria_destroy(ProveedorCategoria $categoria){

        $autor = 'Id: '.auth()->guard('admin')->user()->id.' - '.auth()->guard('admin')->user()->nombre .' - '. auth()->guard('admin')->user()->puesto;

        if ($categoria->proveedores()->exists()) {
            return back()->with('error', 'No se puede eliminar la categoría "'.$categoria->nombre.'" porque tiene proveedores asignados.');
        }

        $nombre = $categoria->nombre;
        $id = $categoria->id;
        $categoria->delete();

        LogBalanced::create([
            'autor' => $autor,
            'accion' => "deleted",
            'descripcion' => "Se eliminó la categoría de proveedor: {$nombre} (ID: {$id})",
            'ip' => request()->ip()
        ]);

        return back()->with('eliminado', 'La categoría '.$nombre.' fue eliminada');
    }

}



