<?php

use App\Http\Controllers\AlmacenController;
use App\Http\Controllers\ClaseController;
use App\Http\Controllers\HistoricoController;
use App\Http\Controllers\InventarioAccionController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\InventarioInformeController;
use App\Http\Controllers\InventarioMovimientoController;
use App\Http\Controllers\PersonalController;
use App\Http\Controllers\PuestoTrabajoController; 
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DepartamentoController;
use App\Http\Controllers\QrController;

// ==========================================
// 1. INVENTARIO: ACCIONES, STOCK Y MOVIMIENTOS
// ==========================================
Route::get('inventario/acciones', [InventarioAccionController::class, 'index'])
    ->name('inventario.acciones.index')
    ->middleware('permission:inventario.view');
Route::get('inventario/acciones/{tipo}/{id}', [InventarioAccionController::class, 'show'])
    ->where('tipo', 'salida|entrada|traslado')
    ->name('inventario.acciones.show')
    ->middleware('permission:inventario.view');
Route::post('inventario/acciones/{tipo}/{id}/cancelar', [InventarioAccionController::class, 'cancel'])
    ->where('tipo', 'salida|entrada|traslado')
    ->name('inventario.acciones.cancel')
    ->middleware('permission:inventario.manage');
Route::post('inventario/entradas', [InventarioController::class, 'storeEntrada'])
    ->name('inventario.entrada.store')
    ->middleware('permission:inventario.manage');
Route::get('inventario/salidas/nueva', [InventarioController::class, 'createSalida'])
    ->name('inventario.salida.create')
    ->middleware('permission:inventario.manage');
Route::post('inventario/salidas', [InventarioController::class, 'storeSalida'])
    ->name('inventario.salida.store')
    ->middleware('permission:inventario.manage');
Route::get('inventario/salidas/{salida}/documento', [InventarioController::class, 'showSalidaDocumento'])
    ->name('inventario.salida.documento')
    ->middleware('permission:inventario.view');
Route::get('inventario/traslados/nuevo', [InventarioController::class, 'createTraslado'])
    ->name('inventario.traslado.create')
    ->middleware('permission:inventario.manage');
Route::post('inventario/traslados', [InventarioController::class, 'storeTraslado'])
    ->name('inventario.traslado.store')
    ->middleware('permission:inventario.manage');
Route::post('inventario/kardex/entradas', [InventarioMovimientoController::class, 'storeEntrada'])
    ->name('inventario.kardex.entrada.store')
    ->middleware('permission:inventario.manage');
Route::post('inventario/kardex/salidas', [InventarioMovimientoController::class, 'storeSalida'])
    ->name('inventario.kardex.salida.store')
    ->middleware('permission:inventario.manage');
Route::post('inventario/kardex/traslados', [InventarioMovimientoController::class, 'storeTraslado'])
    ->name('inventario.kardex.traslado.store')
    ->middleware('permission:inventario.manage');
Route::post('inventario/kardex/{movimiento}/revertir', [InventarioMovimientoController::class, 'revertir'])
    ->name('inventario.kardex.revertir')
    ->middleware('permission:inventario.manage');
Route::get('inventario/informes', [InventarioInformeController::class, 'index'])
    ->name('inventario.informes.index')
    ->middleware('permission:inventario.view');
Route::post('inventario/informes/exportar', [InventarioInformeController::class, 'exportar'])
    ->name('inventario.informes.exportar')
    ->middleware('permission:inventario.view');
Route::get('inventario/informes/{id}/descargar', [InventarioInformeController::class, 'descargarHistorico'])
    ->name('inventario.informes.descargar')
    ->middleware('permission:inventario.view');
Route::get('inventario/nuevo-item', [InventarioController::class, 'createItem'])
    ->name('inventario.item.create')
    ->middleware('permission:inventario.manage');
Route::resource('inventario', InventarioController::class);
Route::get('inventario/historial', [HistoricoController::class, 'index'])
    ->name('inventario.acciones')
    ->middleware('permission:inventario.manage');
Route::resource('historico', HistoricoController::class)->only(['index']);


// ==========================================
// 2. ALMACENES Y CLASIFICACIONES
// ==========================================
Route::get('almacenes/nuevo', [AlmacenController::class, 'create'])
    ->name('almacenes.create')
    ->middleware('permission:inventario.manage');
Route::post('almacenes', [AlmacenController::class, 'store'])
    ->name('almacenes.store')
    ->middleware('permission:inventario.manage');
Route::get('almacenes', [AlmacenController::class, 'index'])
    ->name('almacenes.index')
    ->middleware('permission:inventario.view');
Route::get('almacenes/{almacen}/editar', [AlmacenController::class, 'edit'])
    ->name('almacenes.edit')
    ->middleware('permission:inventario.manage');
Route::put('almacenes/{almacen}', [AlmacenController::class, 'update'])
    ->name('almacenes.update')
    ->middleware('permission:inventario.manage');
Route::delete('almacenes/{almacen}', [AlmacenController::class, 'destroy'])
    ->name('almacenes.destroy')
    ->middleware('permission:inventario.manage');
Route::resource('clases', ClaseController::class);


// ==========================================
// 3. ADMINISTRACIÓN: USUARIOS Y PERMISOS
// ==========================================
Route::resource('users', UserController::class);
Route::post('users/{user}/change-role', [UserController::class, 'changeRole'])
    ->name('users.changeRole')
    ->middleware('permission:users.manage');
Route::post('users/{user}/toggle-active', [UserController::class, 'toggleActive'])
    ->name('users.toggleActive')
    ->middleware('permission:users.manage');
Route::get('users/{user}/permissions', [UserController::class, 'permissionsEdit'])
    ->name('users.permissions.edit')
    ->middleware('permission:users.permissions'); 
Route::put('users/{user}/permissions', [UserController::class, 'permissionsUpdate'])
    ->name('users.permissions.update')
    ->middleware('permission:users.permissions'); 
Route::post('/users/{user}/send-reset-link', [UserController::class, 'sendPasswordResetLink'])
    ->name('users.sendResetLink');


// ==========================================
// 4. GESTIÓN DE PUESTOS DE PERSONAL (PerfilController)
// (Colocado arriba para evitar que Laravel lo confunda con IDs)
// ==========================================
Route::get('personal/puestos-trabajo', [PuestoTrabajoController::class, 'index'])
    ->name('personal.puestos-trabajo.index')
    ->middleware('permission:personal.edit');

Route::post('personal/puestos-trabajo', [PuestoTrabajoController::class, 'store'])
    ->name('personal.puestos-trabajo.store')
    ->middleware('permission:personal.edit');

Route::put('personal/puestos-trabajo/{puestoTrabajo}', [PuestoTrabajoController::class, 'update'])
    ->name('personal.puestos-trabajo.update')
    ->middleware('permission:personal.edit');

Route::delete('personal/puestos-trabajo/{puestoTrabajo}', [PuestoTrabajoController::class, 'destroy'])
    ->name('personal.puestos-trabajo.destroy')
    ->middleware('permission:personal.edit');


// ==========================================
// 5. MÓDULO DE PERSONAL (Rutas estáticas primero)
// ==========================================
Route::get('personal', [PersonalController::class, 'index'])
    ->name('personal.index')
    ->middleware('permission:personal.view');

Route::get('personal/crear', [PersonalController::class, 'create'])
    ->name('personal.create')
    ->middleware('permission:personal.create');

Route::post('personal', [PersonalController::class, 'store'])
    ->name('personal.store')
    ->middleware('permission:personal.create');

Route::get('personal/tallas', [PersonalController::class, 'tallas'])
    ->name('personal.tallas')
    ->middleware('permission:personal.tallas');

Route::get('personal/puestos', [PersonalController::class, 'puestos'])
    ->name('personal.puestos.info')
    ->middleware('permission:personal.edit');

Route::post('/personal/cursos/bulk', [PersonalController::class, 'assignBulkCourses'])
    ->name('personal.cursos.bulk')
    ->middleware('permission:cursos.edit'); 

Route::post('/personal/export/bulk', [PersonalController::class, 'exportBulk'])
    ->name('personal.export.bulk')
    ->middleware('permission:personal.export'); 

Route::post('/personal/departamento/bulk', [PersonalController::class, 'updateBulkDepartamento'])
    ->name('personal.departamento.bulk')
    ->middleware('permission:personal.bulk');

Route::post('/personal/{personal}/prl-revisado', [PersonalController::class, 'marcarRevisadoPrl'])
    ->name('personal.prl.revisado')
    ->middleware('permission:cursos.edit');

Route::post('/personal/{personal}/toggle-status', [PersonalController::class, 'toggleStatus'])
    ->name('personal.toggleStatus')
    ->middleware('permission:personal.edit');


// ==========================================
// 6. MÓDULO DE PERSONAL (Rutas con parámetros al final)
// ==========================================
Route::get('personal/{personal}', [PersonalController::class, 'show'])
    ->name('personal.show')
    ->middleware('permission:personal.view');

Route::get('personal/{personal}/edit', [PersonalController::class, 'edit'])
    ->name('personal.edit')
    ->middleware('permission:personal.edit');

Route::put('personal/{personal}', [PersonalController::class, 'update'])
    ->name('personal.update')
    ->middleware('permission:personal.edit');

Route::delete('personal/{personal}', [PersonalController::class, 'destroy'])
    ->name('personal.destroy')
    ->middleware('permission:personal.delete');
Route::post('/personal/{personal}/entregas-epi', [PersonalController::class, 'uploadDocumentosPrl'])
    ->name('personal.entregas_epi.store')
    ->middleware('permission:personal.edit');
Route::delete('/personal/{personal}/entregas-epi/{tipo}', [PersonalController::class, 'destroyDocumentosPrl'])
    ->name('personal.entregas_epi.destroy')
    ->middleware('permission:personal.edit');
Route::delete('/personal/{personal}/historial-prl/{historial}', [PersonalController::class, 'destroyHistorialPrl'])
    ->name('personal.historial_prl.destroy')
    ->middleware('permission:personal.edit');


// ==========================================
// 7. DEPARTAMENTOS Y ACCESORIOS DE CURSOS/PRL
// ==========================================
Route::post('/departamentos', [DepartamentoController::class, 'store'])
    ->name('departamentos.store')
    ->middleware('permission:personal.edit');

Route::delete('/departamentos/{nombre}', [DepartamentoController::class, 'destroy'])
    ->name('departamentos.destroy')
    ->middleware('permission:personal.edit');

// ==========================================
// 8. GESTOR DE CÓDIGOS QR 
// ==========================================
 Route::get('/admin/qrs', [App\Http\Controllers\QrController::class, 'index'])
    ->name('qrs.index');
    //->middleware('permission:qrs.manage');
Route::post('/admin/qrs/generar', [App\Http\Controllers\QrController::class, 'store'])
    ->name('qrs.store');
    //->middleware('permission:qrs.manage');
Route::post('/admin/qrs/carpetas', [App\Http\Controllers\QrController::class, 'storeCarpeta'])
    ->name('qrs.carpeta.store');
Route::get('/admin/qrs/{id}/download', [App\Http\Controllers\QrController::class, 'download'])                  
    ->name('qrs.download');
Route::delete('/admin/qrs/{id}', [App\Http\Controllers\QrController::class, 'destroy'])
    ->name('qrs.destroy');
Route::put('/admin/qrs/{id}/mover', [App\Http\Controllers\QrController::class, 'moverCarpeta'])
    ->name('qrs.mover');
Route::delete('/admin/qrs/carpetas/{id}', [App\Http\Controllers\QrController::class, 'destroyCarpeta'])
    ->name('qrs.carpeta.destroy');