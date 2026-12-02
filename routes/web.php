<?php
use App\Http\Controllers\apartadoNormaController;
use App\Http\Controllers\perspectivaController;
use App\Http\Controllers\quejasController;
use App\Http\Controllers\normaController;
use App\Http\Controllers\proveedorController;
use App\Http\Controllers\clienteController;
use App\Http\Controllers\adminController;
use App\Http\Controllers\campoPrecargadoController;
use App\Http\Controllers\encuestaController;
use App\Http\Controllers\campoVacioController;
use App\Http\Controllers\cuestionarioController;
use App\Http\Controllers\departamentoController;
use App\Http\Controllers\indicadorController;
use App\Http\Controllers\indicadoresLlenosController;
use App\Http\Controllers\informacionForaneaController;
use App\Http\Controllers\evaluacionProveedorController;
use App\Http\Controllers\CamposForaneosImportController;
use App\Http\Controllers\publicacionController;
use App\Http\Controllers\userController;
use App\Http\Controllers\recordatorioController;
use App\Http\Controllers\OrdenDiaController;
use App\Http\Controllers\PublicacionReaccionController;
use App\Http\Controllers\ReevaluacionProveedorController;
use App\Models\CampoPrecargado;
use App\Models\Indicador;
use Illuminate\Support\Facades\Route;




//Usuarios
Route::get('/', [userController::class, 'index'])->name('login');
Route::post('/login_user', [userController::class, 'login_user'])->name('login.user');
Route::get('/perfil_usuario', [userController::class, 'perfil_user'])->name('perfil.usuario')->middleware('auth');
Route::get('/perfil_usuario/publicaciones/feed', [userController::class, 'publicaciones_feed'])->name('perfil.usuario.publicaciones.feed')->middleware('auth');
Route::post('/perfil_usuario/publicaciones/{publicacion}/reaccion', [PublicacionReaccionController::class, 'toggle'])->name('perfil.usuario.publicaciones.reaccion')->middleware('auth');
Route::get('/perfil_usuario/notificaciones', [App\Http\Controllers\notificacionController::class, 'index'])->name('user.notificaciones.index')->middleware('auth');
Route::get('/perfil_usuario/notificaciones/{notification}/abrir', [App\Http\Controllers\notificacionController::class, 'abrir'])->name('user.notificaciones.abrir')->middleware('auth');
Route::post('/perfil_usuario/notificaciones/leer-todas', [App\Http\Controllers\notificacionController::class, 'leerTodas'])->name('user.notificaciones.leer.todas')->middleware('auth');
Route::get('/perfil_usuario/publicaciones/archivo/{archivo}/ver', [publicacionController::class, 'verArchivo'])->name('publicaciones.archivo.ver')->middleware('auth');
Route::get('/perfil_usuario/publicaciones/archivo/{archivo}/descargar', [publicacionController::class, 'descargarArchivo'])->name('publicaciones.archivo.descargar')->middleware('auth');

//Rutas del llenado de los indicadores
Route::get('/perfil_usuario/indicador/{indicador}', [indicadorController::class, 'show_indicador_user'])->name('show.indicador.user')->middleware('auth');
Route::get('/perfil_usuario/indicador_robusto/{indicador}', [indicadorController::class, 'show_indicador_robusto_user'])->name('show.indicador.robusto.user')->middleware('auth');



Route::get('/perfil_usuario/cumplimiento_normativo/', [normaController::class, 'cumplimiento_normativo_user'])->name('cumplimiento.normativo.user')->middleware('auth');


Route::get('/perfil_usuario/cumplimiento_normativo/registro_cumplimiento_normativo/{norma}', [apartadoNormaController::class, 'registro_cumplimiento_normativa_index'])->name('registro.cumplimiento.normativa.index')->middleware('auth');



Route::post('/perfil_usuario/cumplimiento_normativo/registro_cumplimiento_normativo/resgistro_actividad/', [apartadoNormaController::class, 'registro_actividad_cumplimiento_norma'])->name('registro.actividad.cumplimiento.norma')->middleware('auth');

Route::get('/perfil_usuario/cumplimiento_normativo/registro_cumplimiento_normativo/registro_actividad/evidencias/{apartado}', [apartadoNormaController::class, 'ver_evidencia_cumplimiento_normativo'])->name('ver.evidencia.cumplimiento.normativo')->middleware('auth');


// esta es la ruta del las evaluaciondes de los clientes
Route::get('/perfil_usuario/encuestas_clientes/', [userController::class, 'encuesta_clientes_user'])->name('encuesta.clientes.user')->middleware('auth');

Route::get('/perfil_usuario/encuestas_clientes/encuesta/{encuesta}', [userController::class, 'encuesta_index_user'])->name('encuesta.index.user')->middleware('auth');

// Route::get('/perfil_usuario/cuencuestas_clientes/respuestas/{encuesta}', [userController::class, 'show_respuestas_usuario'])->name('show.respuestas.usuario');

Route::get('/perfil_usuario/encuestas/respuestas_clientes/{cliente}/{encuesta}/{contestacion?}', [userController::class, 'show_respuestas_usuario'])->name('show.respuestas.usuario')->middleware('auth');


// aqui van a estar las rutas para el fucking llenado de indicadores
Route::post('/perfil_usuario/indicador/llenado_de_informacion/{indicador}', [indicadorController::class, 'llenado_informacion_indicadores'])->name('llenado.informacion.indicadores')->middleware('auth');




Route::post('/perfil_usuario/agregar_evauacion/{user}', [userController::class, 'evaluacion_servicio_store'])->name('evaluacion.servicio.store')->middleware('auth');

Route::get('/perfil_usuario/evaluaciones_proveedores', [evaluacionProveedorController::class, 'evaluaciones_show_user'])->name('evaluaciones.show.user')->middleware('auth');
// aqui van a estar las rutas para el fucking llenado de indicadores

//Reevaluación de proveedores por formatos (usuario)
Route::middleware(['auth', 'modulo:reevaluaciones'])->group(function () {
    Route::get('/perfil_usuario/mis_formatos_reevaluacion', [ReevaluacionProveedorController::class, 'mis_formatos'])->name('reevaluaciones.mis.formatos');
    Route::get('/perfil_usuario/mis_formatos_reevaluacion/llenar/{formato}', [ReevaluacionProveedorController::class, 'llenar_formato'])->name('reevaluaciones.llenar.formato');
    Route::post('/perfil_usuario/mis_formatos_reevaluacion/guardar/{formato}', [ReevaluacionProveedorController::class, 'guardar_reevaluacion'])->name('reevaluaciones.guardar');
    Route::get('/perfil_usuario/mis_formatos_reevaluacion/historial', [ReevaluacionProveedorController::class, 'historial_user'])->name('reevaluaciones.historial.user');
    Route::get('/perfil_usuario/mis_formatos_reevaluacion/detalle/{reevaluacion}', [ReevaluacionProveedorController::class, 'detalle_reevaluacion_user'])->name('reevaluaciones.detalle.user');
    Route::get('/perfil_usuario/mis_formatos_reevaluacion/area/{formato}/nueva', [ReevaluacionProveedorController::class, 'nueva_reevaluacion_area'])->name('reevaluaciones.area.nueva');
    Route::post('/perfil_usuario/mis_formatos_reevaluacion/area/{formato}/nueva', [ReevaluacionProveedorController::class, 'crear_folio_area'])->name('reevaluaciones.area.crear');
    Route::get('/perfil_usuario/mis_formatos_reevaluacion/area/{formato}/folio/{reevaluacion}', [ReevaluacionProveedorController::class, 'llenar_aporte_area'])->name('reevaluaciones.area.llenar');
    Route::post('/perfil_usuario/mis_formatos_reevaluacion/area/{formato}/folio/{reevaluacion}', [ReevaluacionProveedorController::class, 'guardar_aporte_area'])->name('reevaluaciones.area.guardar');
    Route::get('/perfil_usuario/mis_formatos_reevaluacion/estadisticas', [ReevaluacionProveedorController::class, 'estadisticas_reevaluaciones_user'])->name('reevaluaciones.estadisticas.user');

    //Estadísticas generales de reevaluación (usuario con acceso por departamento)
    Route::get('/perfil_usuario/estadisticas_reevaluacion/todas', [ReevaluacionProveedorController::class, 'estadisticas_reevaluaciones_todas'])->name('reevaluaciones.estadisticas.todas');
    Route::get('/perfil_usuario/estadisticas_reevaluacion/exportar/excel', [ReevaluacionProveedorController::class, 'export_excel_user'])->name('reevaluaciones.exportar.excel.user');
    Route::get('/perfil_usuario/estadisticas_reevaluacion/exportar/pdf', [ReevaluacionProveedorController::class, 'export_pdf_user'])->name('reevaluaciones.exportar.pdf.user');
    Route::get('/perfil_usuario/estadisticas_reevaluacion/detalle/{reevaluacion}', [ReevaluacionProveedorController::class, 'detalle_reevaluacion_todas'])->name('reevaluaciones.detalle.todas');
});

//Alta de usuarios (módulo usuario)
Route::middleware(['auth', 'modulo:agregar_usuarios'])->group(function () {
    Route::get('/perfil_usuario/agregar_usuario', [userController::class, 'agregar_usuario_index'])->name('perfil.usuario.agregar.index');
    Route::post('/perfil_usuario/agregar_usuario', [userController::class, 'agregar_usuario_store'])->name('perfil.usuario.agregar.store');
});

//Asignación de formatos de reevaluación (módulo usuario)
Route::middleware(['auth', 'modulo:asignar_reevaluaciones'])->group(function () {
    Route::get('/perfil_usuario/asignacion_formatos_reevaluacion', [ReevaluacionProveedorController::class, 'asignacion_formatos_index'])->name('reevaluaciones.usuario.asignacion.formatos');
    Route::get('/perfil_usuario/asignacion_formatos_reevaluacion/datos', [ReevaluacionProveedorController::class, 'asignacion_formatos_datos'])->name('reevaluaciones.usuario.asignacion.datos');
    Route::post('/perfil_usuario/asignacion_formatos_reevaluacion/guardar', [ReevaluacionProveedorController::class, 'asignacion_formatos_sync'])->name('reevaluaciones.usuario.sync.asignacion');
    Route::delete('/perfil_usuario/asignacion_formatos_reevaluacion/{asignacion}', [ReevaluacionProveedorController::class, 'asignacion_formato_destroy'])->name('reevaluaciones.usuario.destroy.asignacion');
});





//Administradores
Route::get('/admin_login', [adminController::class, 'login'])->name('admin.login.index');

Route::post('/admin_login/ingreso_perfil_admin', [adminController::class, 'ingreso_admin'])->name('admin.login.entrar');


Route::get('/perfil_admin', [adminController::class, 'perfil_admin'])->name('perfil.admin')->middleware('auth:admin');

//Orden del día mensual del administrador
Route::get('/perfil_admin/orden_dia', [OrdenDiaController::class, 'index'])->name('orden.dia.index')->middleware('auth:admin');
Route::post('/perfil_admin/orden_dia', [OrdenDiaController::class, 'guardar'])->name('orden.dia.guardar')->middleware('auth:admin');
Route::delete('/perfil_admin/orden_dia/{ordenDia}', [OrdenDiaController::class, 'destroy'])->name('orden.dia.destroy')->middleware('auth:admin');


Route::post('/perfil_admin/agregar_cliente', [adminController::class, 'agregar_cliente'])->name('agregar.cliente');


Route::delete('/perfil_admin/eliminar_cliente/{cliente}', [adminController::class, 'eliminar_cliente'])->name('eliminar.cliente')->middleware('auth:admin');
Route::delete('/perfil_admin/eliminar_todos_clientes', [adminController::class, 'eliminar_todos_clientes'])->name('eliminar.todos.clientes')->middleware('auth:admin');


Route::patch('/perfil_admin/editar_cliente/{cliente}', [adminController::class, 'editar_cliente'])->name('editar.cliente')->middleware('auth:admin');


Route::post('/perfil_admin/agregar_usuario', [adminController::class, 'agregar_usuario'])->name('agregar.usuario')->middleware('auth:admin');

Route::post('/perfil_admin/agregar_departamento', [adminController::class, 'agregar_departamento'])->name('agregar.departamento')->middleware('auth:admin');


//Rutas para ver el panel y agregar indicadores
Route::get('/perfil_admin/agregar_indicadores/{departamento}', [indicadorController::class, 'agregar_indicadores_index'])->name('agregar.indicadores.index')->middleware('auth:admin');



Route::post('/perfil_admin/agregar_indicadores/agregar_indicador/{departamento}', [indicadorController::class, 'agregar_indicadores_store'])->name('agregar.indicadores.store')->middleware('auth:admin');





Route::patch('/perfil_admin/agregar_indicadores/editar_usuario/{usuario}', [userController::class, 'editar_usuario'])->name('editar.usuario')->middleware('auth:admin');




//RUTA QUE ELIMINA EL DEPARTAMENTO
Route::delete('/perfil_admin/eliminar_departamento/{departamento}', [departamentoController::class, 'eliminar_departamento'])->name('eliminar.departamento')->middleware('auth:admin');

Route::patch('/perfil_admin/actualiza_departamento/{departamento}', [departamentoController::class, 'actuliza_departamento'])->name('actualizar.departamento')->middleware('auth:admin');

Route::delete('/perfil_admin/elimina_usuario/{usuario}', [userController::class, 'eliminar_usuario'])->name('eliminar.usuario')->middleware('auth:admin');



//Rutas de los indicadores
Route::get('/perfil_admin/agregar_indicadores/indicador/{indicador}', [indicadorController::class, 'indicador_index'])->name('indicador.index')->middleware('auth:admin');

Route::delete('/perfil_admin/agregar_indicadores/{indicador}', [indicadorController::class, 'borrar_indicador'])->name('borrar.indicador')->middleware('auth:admin');

Route::patch('/perfil_admin/agregar_indicadores/editando_indicador/{indicador}', [indicadorController::class, 'indicador_edit'])->name('indicador.edit')->middleware('auth:admin');

//Rutas de las configuraciones del admin
Route::get('/perfil_admin/configuraciones_llenado', [adminController::class, 'configuraciones_llenado'])->name('configuraciones.llenado')->middleware('auth:admin');

Route::post('/perfil_admin/configuraciones_llenado', [adminController::class, 'configuraciones_llenado_update'])->name('configuraciones.llenado.update')->middleware('auth:admin');



//Rutas que agregan los campos de los indicadores
Route::post('/perfil_admin/agregar_indicadores/indicador/agregar_campo_vacio/{indicador}', [campoVacioController::class, 'agregar_campo_vacio'])->name('agregar.campo.vacio')->middleware('auth:admin');

//Agregando campos precargados
Route::post('/perfil_admin/agregar_indicadores/indicador/agregar_campo_precargado/{indicador}', [campoPrecargadoController::class, 'agregar_campo_precargado'])->name('agregar.campo.precargado')->middleware('auth:admin');


//Agregando la informacion foranea
Route::post('/perfil_admin/agregar_info_foranea', [informacionForaneaController::class, 'agregar_informacion_foranea'])->name('agregar.info.foranea')->middleware('auth:admin');



//CREAR INPUT_PRECARGADO que sera llenado con la informacion mes a mes...
Route::post('/perfil_admin/informaion_foranea/agregar_campo_precargado', [campoPrecargadoController::class, 'crear_campo_precargado'])->name('crear_campo_precargado')->middleware('auth:admin');



//try
Route::post('/perfil_amin/informacion/add', [campoVacioController::class, 'leer_campo_vacio'])->name('leer_campo_vacio');
//try


///PRUEBAS CON EL ARCHIVO DE EXCEL

Route::post('/perfil_admin/informacion_foranea/cargando_excel', [CamposForaneosImportController::class, 'importar'])->name('importar_excel')->middleware('auth:admin');

//PRUEBAS CON EL ARCHIVO DE EXCEL

//Eliminando campos la ctm
Route::delete('/perfil_admin/agregar_indicadores/indicador/campo_borrado/{campo}/{tipo_campo}', [indicadorController::class, 'borrar_campo'])->name('eliminar.campo')->middleware('auth:admin');

Route::put('/perfil_admin/agregar_indicadores/indicador/campo_editado/{campo}/{tipo_campo}', [indicadorController::class, 'editar_campo'])->name('editar.campo')->middleware('auth:admin');

//Creando el campo promedio
Route::post("/perfil_admin/agregar_indicadores/indicador/crear_campo_promedio/{indicador}", [indicadorController::class, "input_promedio_guardar"])->name("input.promedio.guardar")->middleware('auth:admin');


//Creando el campo de multiplicacion
Route::post("/perfil_admin/agregar_indicadores/indicador/crear_campo_multiplicacion/{indicador}", [indicadorController::class, "input_multiplicacion_guardar"])->name('input.multiplicacion.guardar')->middleware('auth:admin');

//Creando el campo de la suam
Route::post('/perfil_admin/agregar_indicadores/indicador/crear_campo_suma/{indicador}', [indicadorController::class, "input_suma_guardar"])->name('input.suma.guardar')->middleware('auth:admin');

Route::post('/perfil_admin/agregar_indicadores/indicador/crear_campo_division/{indicador}', [indicadorController::class, 'input_division_guardar'])->name('input.division.guardar')->middleware('auth:admin');


Route::post('/perfil_admin/agregar_indicadores/indicador/crear_campo_resta/{indicador}', [indicadorController::class, 'input_resta_guardar'])->name('input.resta.guardar')->middleware('auth:admin');

Route::post('/perfil_admin/agregar_indicadores/indicador/crear_campo_porcentaje/{indicador}', [indicadorController::class, 'input_porcentaje_guardar'])->name('input.porcentaje.guardar')->middleware('auth:admin');

Route::post('/perfil_admin', [userController::class, 'cerrar_session'])->name('cerrar.session')->middleware('auth:admin');

//Aui van las rutas de las encuestas para los clientes
Route::post('/perfil_admin/agregar_indicadores/agregar_encuesta/{departamento}', [encuestaController::class, 'encuesta_store'])->name('encuesta.store')->middleware('auth:admin');

Route::post('/perfil_admin/encuestas/', [encuestaController::class, 'encuesta_store_two'])->name('encuesta.store.two')->middleware('auth:admin');

Route::delete('/perfil_admin/agregar_indicadores/eliminar_encuesta/{encuesta}', [encuestaController::class, 'encuesta_delete'])->name('encuesta.delete')->middleware('auth:admin');

Route::patch('/perfil_admin/agregar_indicadores/editar_encuesta/{encuesta}', [encuestaController::class, 'encuesta_edit'])->name('encuesta.edit')->middleware('auth:admin');

Route::post('/perfil_admin/agregar_indicadores/encuesta/agregar_pregunta/{encuesta}', [encuestaController::class, 'pregunta_store'])->name('pregunta.store')->middleware('auth:admin');

Route::delete('/perfil_admin/agregar_indicadores/encuesta/eliminar_pregunta/{pregunta}', [encuestaController::class, 'pregunta_delete'])->name('pregunta.delete')->middleware('auth:admin');

//Reacomodando los HTML
Route::get('/perfil_admin/departamentos', [departamentoController::class, "departamentos_show_admin"])->name('departamentos.show.admin')->middleware('auth:admin');

Route::get('/perfil_admin/clientes', [clienteController::class, 'clientes_show_admin'])->name('clientes.show.admin')->middleware('auth:admin');

Route::get('/perfil_admin/usuarios', [userController::class, 'usuarios_show_admin'])->name("usuarios.show.admin")->middleware('auth:admin');

Route::get('/perfil_admin/encuestas', [encuestaController::class, 'encuestas_show_admin'])->name('encuestas.show.admin')->middleware('auth:admin');

Route::get('/perfil_admin/encuestas/preguntas/{encuesta}', [encuestaController::class, 'encuesta_index'])->name('encuesta.index')->middleware('auth:admin');

Route::get('/perfil_admin/reclamaciones', [quejasController::class, 'index_quejas'])->name('lista.quejas.cliente')->middleware('auth:admin');

Route::get('/perfil_admin/proveedores', [proveedorController::class, 'proveedores_show_admin'])->name('proveedores.show.admin')->middleware('auth:admin');


Route::delete('/perfil_admin/proveedores/eliminar/{proveedor}', [proveedorController::class, 'proveedor_delete']  )->name('proveedor.delete')->middleware('auth:admin');
Route::delete('/perfil_admin/proveedores/eliminar_todos', [proveedorController::class, 'proveedor_delete_all'])->name('proveedor.delete.all')->middleware('auth:admin');

Route::patch('/perfil_admin/proveedores/{proveedor}', [proveedorController::class, 'proveedor_update'])->name('proveedor.update')->middleware('auth:admin');
Route::post('/perfil_admin/proveedores/categorias', [proveedorController::class, 'categoria_store'])->name('categoria.store')->middleware('auth:admin');
Route::patch('/perfil_admin/proveedores/categorias/{categoria}', [proveedorController::class, 'categoria_update'])->name('categoria.update')->middleware('auth:admin');
Route::delete('/perfil_admin/proveedores/categorias/{categoria}', [proveedorController::class, 'categoria_destroy'])->name('categoria.delete')->middleware('auth:admin');


Route::get('/perfil_admin/proveedores/detalle_evaluacion/{proveedor}', [evaluacionProveedorController::class, 'detalle_evaluacion_proveedor'])->name('detalle.evaluacion.proveedor')->middleware('auth:admin');

Route::get('/perfil_admin/informacion_foranea', [informacionForaneaController::class, 'informacion_foranea_show_admin'])->name('informacion.foranea.show.admin')->middleware('auth:admin');
Route::delete('/perfil_admin/informacion_foranea/borrar/{campoForaneo}', [informacionForaneaController::class, 'destroy'])->name('informacion.foranea.delete')->middleware('auth:admin');
Route::delete('/perfil_admin/informacion_foranea/borrar_todo', [informacionForaneaController::class, 'destroyAll'])->name('informacion.foranea.delete.all')->middleware('auth:admin');

Route::get('/perfil_admin/encuestas/respuestas_clientes/{cliente}/{encuesta}/{contestacion?}', [clienteController::class, 'show_respuestas'])->name('show.respuestas')->middleware('auth:admin');

Route::get('perfil_admin/lista_indicadores/encuesta/{encuesta}', [encuestaController::class, 'encuesta_llena_show_admin'] )->name('encuesta.llena.show.admin')->middleware('auth:admin');

Route::get('/perfil_admin/normas/', [normaController::class, 'cumplimiento_norma_show_admin'])->name('cumplimiento.norma.show.admin')->middleware('auth:admin');

Route::post('/perfil_admin/normas/agregar/{departamento}', [normaController::class, 'norma_store'])->name('norma.store')->middleware('auth:admin');

Route::delete('/perfil_admin/normas/borrar/{norma}', [normaController::class, 'norma_delete'])->name('norma.delete')->middleware('auth:admin');

Route::patch('/perfil_admin/normas/editar/{norma}', [normaController::class, 'norma_update'])->name('norma.update')->middleware('auth:admin');

Route::get('/perfil_admin/normas/apartado/{norma}', [normaController::class, 'apartado_norma'])->name('apartado.norma')->middleware('auth:admin');

Route::post('/perfil_admin/normas/apartado/agregar_apartado/{norma}', [apartadoNormaController::class, 'apartado_norma_store'])->name('apartado.norma.store')->middleware('auth:admin');

Route::delete('/perfil_admin/normas/apartado/eliminar_apartado/{apartado}', [apartadoNormaController::class, 'delete_apartado_norma'])->name('delete.apartado.norma')->middleware('auth:admin');

Route::patch('/perfil_admin/normas/apartado/editar_apartado/{apartado}', [apartadoNormaController::class, 'edit_apartado_norma'])->name('edit.apartado.norma')->middleware('auth:admin');

Route::get('/perfil_admin/normas/apartado_admin/{apartado}', [apartadoNormaController::class, 'ver_evidencia_cumplimiento_normativo_admin'])->name('ver.evidencia.cumplimiento.normativo.admin')->middleware('auth:admin');


//rutas que muestran los indicadores de cada departamento
Route::get('/perfil_admin/lista_indicadores/{departamento}', [indicadorController::class, 'lista_indicadores_admin'])->name('lista.indicadores.admin')->middleware('auth:admin');


Route::get('/perfil_admin/lista_indicadores/detalle_indicador/{indicador}', [indicadorController::class, 'indicador_lleno_show_admin'])->name('indicador.lleno.show.admin')->middleware('auth:admin');

//Rutas del seguimiento de las quejas desde el perifl del admin
Route::get('/perfil_admin/quejas/seguimiento_quejas/{queja}',[quejasController::class, 'seguimiento_quejas_admin'])->name('seguimiento_quejas.admin')->middleware('auth:admin');

//rutas de las evaluaciones de los proveedores
Route::post('/perfil_admin/proveedores/', [proveedorController::class, 'proveedor_store'])->name('proveedor.store')->middleware('auth:admin');


Route::get('/perfil_admin/logs', [adminController::class, 'logs'])->name('logs.show.admin')->middleware("auth:admin");
Route::delete('/perfil_admin/logs/borrar', [adminController::class, 'logs_delete_all'])->name('logs.delete.all')->middleware("auth:admin");
Route::delete('/perfil_admin/logs/borrar/{log}', [adminController::class, 'logs_delete_one'])->name('logs.delete.one')->middleware("auth:admin");


//rutas de los recordatorios
Route::get('/perfil_admin/recordatorios', [recordatorioController::class, 'index'])->name('recordatorios.show.admin')->middleware('auth:admin');
Route::post('/perfil_admin/recordatorios/agregar', [recordatorioController::class, 'store'])->name('recordatorio.store')->middleware('auth:admin');
Route::patch('/perfil_admin/recordatorios/editar/{recordatorio}', [recordatorioController::class, 'update'])->name('recordatorio.update')->middleware('auth:admin');
Route::delete('/perfil_admin/recordatorios/eliminar/{recordatorio}', [recordatorioController::class, 'delete'])->name('recordatorio.delete')->middleware('auth:admin');


//Reevaluación de proveedores por formatos (admin)
Route::get('/perfil_admin/formatos_reevaluacion', [ReevaluacionProveedorController::class, 'gestion_formatos_index'])->name('reevaluaciones.gestion.formatos')->middleware('auth:admin');
Route::get('/perfil_admin/formatos_reevaluacion/editar/{formato}', [ReevaluacionProveedorController::class, 'gestion_formato_editar'])->name('reevaluaciones.editar.formato')->middleware('auth:admin');
Route::patch('/perfil_admin/formatos_reevaluacion/editar/{formato}', [ReevaluacionProveedorController::class, 'gestion_formato_update'])->name('reevaluaciones.update.formato')->middleware('auth:admin');
Route::patch('/perfil_admin/formatos_reevaluacion/editar/{formato}/criterios', [ReevaluacionProveedorController::class, 'criterios_bulk_update'])->name('reevaluaciones.criterios.bulk')->middleware('auth:admin');
Route::post('/perfil_admin/formatos_reevaluacion/editar/{formato}/criterios', [ReevaluacionProveedorController::class, 'criterio_store'])->name('reevaluaciones.criterio.store')->middleware('auth:admin');
Route::patch('/perfil_admin/formatos_reevaluacion/editar/{formato}/criterios/{criterio}', [ReevaluacionProveedorController::class, 'criterio_update'])->name('reevaluaciones.criterio.update')->middleware('auth:admin');
Route::delete('/perfil_admin/formatos_reevaluacion/editar/{formato}/criterios/{criterio}', [ReevaluacionProveedorController::class, 'criterio_destroy'])->name('reevaluaciones.criterio.destroy')->middleware('auth:admin');
Route::post('/perfil_admin/formatos_reevaluacion/editar/{formato}/criterios/{criterio}/opciones', [ReevaluacionProveedorController::class, 'opcion_store'])->name('reevaluaciones.opcion.store')->middleware('auth:admin');
Route::patch('/perfil_admin/formatos_reevaluacion/editar/{formato}/criterios/{criterio}/opciones/{opcion}', [ReevaluacionProveedorController::class, 'opcion_update'])->name('reevaluaciones.opcion.update')->middleware('auth:admin');
Route::delete('/perfil_admin/formatos_reevaluacion/editar/{formato}/criterios/{criterio}/opciones/{opcion}', [ReevaluacionProveedorController::class, 'opcion_destroy'])->name('reevaluaciones.opcion.destroy')->middleware('auth:admin');
Route::get('/perfil_admin/formatos_reevaluacion/asignacion', [ReevaluacionProveedorController::class, 'asignacion_formatos_index'])->name('reevaluaciones.asignacion.formatos')->middleware('auth:admin');
Route::get('/perfil_admin/formatos_reevaluacion/asignacion/datos', [ReevaluacionProveedorController::class, 'asignacion_formatos_datos'])->name('reevaluaciones.asignacion.datos')->middleware('auth:admin');
Route::post('/perfil_admin/formatos_reevaluacion/asignacion/guardar', [ReevaluacionProveedorController::class, 'asignacion_formatos_sync'])->name('reevaluaciones.sync.asignacion')->middleware('auth:admin');
Route::delete('/perfil_admin/formatos_reevaluacion/asignacion/{asignacion}', [ReevaluacionProveedorController::class, 'asignacion_formato_destroy'])->name('reevaluaciones.destroy.asignacion')->middleware('auth:admin');
Route::get('/perfil_admin/formatos_reevaluacion/asignacion_por_formato', [ReevaluacionProveedorController::class, 'asignacion_formatos_por_formato_index'])->name('reevaluaciones.asignacion.por.formato')->middleware('auth:admin');
Route::get('/perfil_admin/formatos_reevaluacion/asignacion_por_formato/datos', [ReevaluacionProveedorController::class, 'asignacion_formatos_por_formato_datos'])->name('reevaluaciones.asignacion.por.formato.datos')->middleware('auth:admin');
Route::post('/perfil_admin/formatos_reevaluacion/asignacion_por_formato/guardar', [ReevaluacionProveedorController::class, 'asignacion_formatos_por_formato_sync'])->name('reevaluaciones.sync.asignacion.por.formato')->middleware('auth:admin');
Route::get('/perfil_admin/formatos_reevaluacion/estadisticas', [ReevaluacionProveedorController::class, 'estadisticas_reevaluaciones'])->name('reevaluaciones.estadisticas')->middleware('auth:admin');
Route::get('/perfil_admin/formatos_reevaluacion/detalle/{reevaluacion}', [ReevaluacionProveedorController::class, 'detalle_reevaluacion_admin'])->name('reevaluaciones.detalle.admin')->middleware('auth:admin');
Route::get('/perfil_admin/formatos_reevaluacion/exportar/excel', [ReevaluacionProveedorController::class, 'export_excel'])->name('reevaluaciones.exportar.excel')->middleware('auth:admin');
Route::get('/perfil_admin/formatos_reevaluacion/exportar/pdf', [ReevaluacionProveedorController::class, 'export_pdf'])->name('reevaluaciones.exportar.pdf')->middleware('auth:admin');
Route::get('/perfil_admin/formatos_reevaluacion/vista_previa/{formato}', [ReevaluacionProveedorController::class, 'vista_previa_formato'])->name('reevaluaciones.vista.previa')->middleware('auth:admin');






//aqui van a ir las rutas para eso de las perspectivas
Route::get('/perfil_admin/perspectivas', [perspectivaController::class, 'perspectivas_show'])->name('perspectivas.show')->middleware('auth:admin');
Route::post('/perfil_admin/perspectiva/store', [perspectivaController::class, 'perspectiva_store'])->name('perspectiva.store');
Route::delete('/perfil_admin/perspectiva/delete/{perspectiva}', [perspectivaController::class, 'perspectiva_delete'])->name('eliminar.perspectiva');
Route::patch('/perfil_admin/perspectiva/edit/{perspectiva}', [perspectivaController::class, 'edit_perspectiva'])->name('edit.perspectiva');
Route::get('/perfil_admin/perspectiva/objetivo/{perspectiva}', [perspectivaController::class, 'detalle_perspectiva'])->name('detalle.perspectiva')->middleware('auth:admin');


Route::post('/perfil_admin/perspectiva/objetivo/post/{perspectiva}', [perspectivaController::class, 'objetivo_store'])->name('objetivo.store');

Route::delete('/perfil_admin/perspectiva/objetivo/delete_objetivo/{objetivo}', [perspectivaController::class, 'objetivo_delete'])->name('objetivo.delete');


Route::put('/perfil_admin/perspectiva/objetivo/delete_indicador_objetivo/{objetivo}/{indicador}', [perspectivaController::class, 'indicador_objetivo_delete'])->name('indicador.objetivo.delete');

Route::put('/perfil_admin/perspectiva/objetivo/delete_encuesta_objetivo/{objetivo}/{encuesta}', [perspectivaController::class, 'encuesta_objetivo_delete'])->name('encuesta.objetivo.delete');


Route::put('/perfil_admin/perspectiva/objetivo/delete_norma_objetivo/{objetivo}/{norma}', [perspectivaController::class, 'norma_objetivo_delete'])->name('norma.objetivo.delete');


Route::patch('/perfil_admin/perspectiva/objetivo/update/{objetivo}', [perspectivaController::class, 'objetivo_update'])->name('objetivo.update');
Route::post('/perfil_admin/perspectiva/objetivo/agregar_indicador_a_objetivo/{objetivo}', [perspectivaController::class, 'add_indicador_objetivo'])->name('add.indicador.objetivo');

Route::post('/perfil_admin/perspectiva/objetivo/agregar_ponderacion_indicador/{indicador}', [perspectivaController::class, 'agregar_ponderacion_indicador_objetivo'])->name('agregar.ponderacion.indicador.objetivo');

Route::post('/perfil_admin/perspectiva/objetivo/agregar_ponderacion_encuesta/{encuesta}', [perspectivaController::class, 'agregar_ponderacion_encuesta_objetivo'])->name('agregar.ponderacion.encuesta.objetivo');

Route::post('/perfil_admin/perspectiva_objetivo/agregar_ponderacion_norma/{norma}', [perspectivaController::class, 'agregar_ponderacion_norma_objetivo'])->name('agregar.ponderacion.norma.objetivo');


//aqui van a ir las rutas para eso de las perspectivas





//agregando indicadores solo para lectura a otros departamentos
Route::post('/perfil_admin/agregar_indicadores_forneos/{departamento}', [indicadorController::class, 'indicador_foraneo_store'])->name('indicador.foraneo.store')->middleware('auth:admin');
Route::delete('/perfil_admin/eliminar_indicador_foraneo/{departamento}/{indicador}', [indicadorController::class, 'eliminar_indicador_foraneo'])->name('eliminar.indicador.foraneo')->middleware('auth:admin');

//ruta del perifl del usuario para poder ver los indicadores foraneos que se le agregaron
Route::get('/perfil_usuario/indicadores_foraneos', [indicadorController::class, 'indicadores_foraneos_user'])->name('indicadores.foraneos.user')->middleware('auth');

Route::get('/perfil_usuario_indicadores_foraneos/indicador_foraneo/{indicador}', [indicadorController::class, 'indicador_lleno_show_user_foraneo'])->name('indicador.lleno.show.user.foraneo')->middleware('auth');







Route::get('/login_cliente',[clienteController::class, 'login'])->name('login.cliente');

Route::post('/ingreso_cliente', [clienteController::class, 'index_cliente'])->name('index.cliente');

Route::get('/perfil_cliente', [clienteController::class, 'perfil_cliente'])->name('perfil.cliente')->middleware('auth:cliente');

//Para contestar los cuestionarios
Route::get('/perfil_cliente/cuestionario/{encuesta}', [clienteController::class, 'index_encuesta'])->name("index.encuesta")->middleware('auth:cliente');

Route::post('/perfil_cliente/cuestionario/contestando/{encuesta}', [clienteController::class, 'contestar_encuesta'])->name("contestar.encuesta")->middleware('auth:cliente');

Route::get('/perfil_cliente/cuestionario/contestado/{encuesta}', [clienteController::class, 'index_encuesta_contestada'])->name('index.encuesta.contestada')->middleware('auth:cliente');

Route::post('/perfil_cliente/queja', [clienteController::class, 'queja_cliente'])->name('queja.cliente')->middleware('auth:cliente');

Route::get('/perfil_cliente/lista_quejas', [clienteController::class, 'lista_quejas_clientes'])->name('lista.quejas.clientes.clientes')->middleware('auth:cliente');

Route::get('/perfil_cliente/seguimientos/{queja}', [clienteController::class, 'seguimiento_quejas_cliente'])->name('seguimiento.quejas.cliente')->middleware('auth:cliente');

Route::post('/perfil_cliente/seguimientos/comentando/{queja}', [clienteController::class, 'comentario_user_reclamo'])->name('comentario.user.reclamo');



Route::post('/perfil_cliente', [userController::class, 'cerrar_session_cliente'])->name('cerrar.session.cliente');





//Ruta para el eliminado de la info del indicador
Route::delete('perfil_usuario/indicador/eliminar_info/{id}', [indicadorController::class, 'borrar_info_indicador'])->name('borrar.info.indicador')->middleware('auth');
//Ruta para el eliminado de la info del indicador (vista robusta, requiere credenciales de admin)
Route::delete('perfil_usuario/indicador_robusto/eliminar_info_admin/{id}', [indicadorController::class, 'borrar_info_indicador_admin'])->name('borrar.info.indicador.admin')->middleware('auth');

//Publicaciones
Route::get('/perfil_admin/publicaciones', [publicacionController::class, 'index'])->name('publicaciones.index')->middleware('auth:admin');
Route::get('/perfil_admin/publicaciones/crear', [publicacionController::class, 'create'])->name('publicaciones.create')->middleware('auth:admin');
Route::post('/perfil_admin/publicaciones', [publicacionController::class, 'store'])->name('publicaciones.store')->middleware('auth:admin');
Route::get('/perfil_admin/publicaciones/{publicacion}/editar', [publicacionController::class, 'edit'])->name('publicaciones.edit')->middleware('auth:admin');
Route::put('/perfil_admin/publicaciones/{publicacion}', [publicacionController::class, 'update'])->name('publicaciones.update')->middleware('auth:admin');
Route::delete('/perfil_admin/publicaciones/{publicacion}', [publicacionController::class, 'destroy'])->name('publicaciones.destroy')->middleware('auth:admin');
Route::delete('/perfil_admin/publicaciones/archivo/{archivo}', [publicacionController::class, 'destroyArchivo'])->name('publicaciones.archivo.destroy')->middleware('auth:admin');



//Ruta para mostrar la visualizacion de las encuestas
Route::get('perfil_usuario/encuestas_clientes_user', [encuestaController::class, 'ver_encuestas_user'])->name('ver.encuestas.user')->middleware('auth');
Route::get('perfil_usuario/encuestas_clientes_user/contestar_encuesta/{encuesta}', [encuestaController::class, 'encuesta_contestar_user'])->name('encuesta.contestar.user')->middleware('auth');
Route::post('perfil_usuario/encuestas_clientes_user/contestando/{encuesta}', [clienteController::class, 'contestando_encuesta_user'] )->name('contestando.encuesta.user')->middleware('auth');
Route::post('perfil_usuario/encuestas_clientes_user/agregar_cliente', [clienteController::class, 'agregar_cliente_user'])->name('agregar.cliente.user')->middleware('auth');








//escudriñando la informacion que se da en el indicador
Route::get('perfil_admin/lista_indicadores/escudriñando_indicador/{indicador}', [indicadorController::class, 'analizar_indicador'])->name('analizar.indicador')->middleware("auth:admin");

Route::get('perfil_admin/lista_indicadores/escudriñando_indicador/{indicador}/cruzados-vista', [indicadorController::class, 'analizar_cruzados_vista'])->name('analizar.cruzados.vista')->middleware("auth:admin");
Route::post('perfil_admin/lista_indicadores/escudriñando_indicador/{indicador}/cruzados', [indicadorController::class, 'guardar_cruzados'])        ->name('guardar.cruzados')->middleware("auth:admin");

Route::delete('perfil_admin/lista_indicadores/escudriñando_indicador/{indicador}/quitar-cruzado', [indicadorController::class, 'quitar_cruzado'])->name('quitar.cruzado')->middleware("auth:admin");
Route::match(['GET', 'POST'], 'perfil_admin/lista_indicadores/escudriñando_indicador/{indicador}/analizar-cruzados', [indicadorController::class, 'analizar_cruzados_ia'])->name('analizar.cruzados.ia')->middleware("auth:admin");

Route::get('perfil_admin/lista_indicadores/escudriñando_indicador/{indicador}/cruzados-chats', [indicadorController::class, 'chats_ia_lista'])->name('chats.ia.lista')->middleware("auth:admin");
Route::get('perfil_admin/lista_indicadores/escudriñando_indicador/{indicador}/cruzados-chat/{chatId}', [indicadorController::class, 'chat_ia_mensajes'])->name('chat.ia.mensajes')->middleware("auth:admin");
Route::delete('perfil_admin/lista_indicadores/escudriñando_indicador/{indicador}/cruzados-chat/{chatId}', [indicadorController::class, 'eliminar_chat_ia'])->name('chat.ia.eliminar')->middleware("auth:admin");

Route::get('perfil_admin/lista_indicadores/estacionalidad_indicador/{indicador}', [indicadorController::class, 'estacionalidad_show'])->name('estacionalidad.show');

Route::get('perfil_admin/lista_indicadores/escudriñando_indicador/{indicador}/comparar', [indicadorController::class, 'comparar_indicador'])->name('comparar.indicador')->middleware("auth:admin");



//Rutas de el escudriño de datos pero ahora desde la vista de los usuarios
Route::get('perfil_usuario/analizando_datos/{indicador}', [indicadorController::class, 'analizar_indicador_usuario'])->name('analizar.indicador.usuario')->middleware('auth');

Route::get('perfil_usuario/analizando_datos/{indicador}/comparar', [indicadorController::class, 'comparar_indicador_usuario'])->name('comparar.indicador.usuario')->middleware('auth');

//Rutas del chat con IA para los usuarios (restringido a indicadores del departamento + foráneos)
Route::get('perfil_usuario/analizando_datos/{indicador}/ia', [indicadorController::class, 'analizar_cruzados_vista_usuario'])->name('analizar.cruzados.vista.usuario')->middleware('auth');
Route::match(['GET', 'POST'], 'perfil_usuario/analizando_datos/{indicador}/ia/analizar', [indicadorController::class, 'analizar_cruzados_ia_usuario'])->name('analizar.cruzados.ia.usuario')->middleware('auth');
Route::get('perfil_usuario/analizando_datos/{indicador}/ia/chats', [indicadorController::class, 'chats_ia_lista_usuario'])->name('chats.ia.lista.usuario')->middleware('auth');
Route::get('perfil_usuario/analizando_datos/{indicador}/ia/chats/{chatId}', [indicadorController::class, 'chat_ia_mensajes_usuario'])->name('chat.ia.mensajes.usuario')->middleware('auth');
Route::delete('perfil_usuario/analizando_datos/{indicador}/ia/chats/{chatId}', [indicadorController::class, 'eliminar_chat_ia_usuario'])->name('chat.ia.eliminar.usuario')->middleware('auth');


//Rutas que me llevan a los KPI con las fechas que se dan en el panle de las perspectivas







//filtrado de indicadores general

Route::get('perfil_usuario/indicadores_revision/', [indicadorController::class, 'indicadores_revision'])->name('revision.indicadores');