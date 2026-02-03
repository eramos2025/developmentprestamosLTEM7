<?php

use Illuminate\Support\Facades\Route;
USE Illuminate\Support\Facades\Auth;

/*
Route::get('/', function () {
    return view('welcome');
});
*/

Route::get('/prueba', function () {
    return view('prueba');
});

Route::get('/test4-write', function () {
    return view('test4-write');
});

Route::get('/',[App\Http\Controllers\AdminController::class, 'index'])->name('admin.index')->middleware('auth');

Auth::routes();

//Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home'); // no modifico el /home
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('admin.index')->middleware('auth');

// RUTAS MODULO :: Admin :: X Revisar
Route::get('/admin', [App\Http\Controllers\AdminController::class, 'index'])->name('admin.index')->middleware('auth');

//=========================================================================================
// RUTAS MODULO :: Configuraciones ::
Route::get('/admin/configuraciones', 
           [App\Http\Controllers\ConfiguracionController::class, 'index'])->name('admin.configuracion.index')->middleware('auth');
// CRUD Configuraciones
// Crear
Route::get('/admin/configuraciones/create', 
           [App\Http\Controllers\ConfiguracionController::class, 'create'])->name('admin.configuracion.create')->middleware('auth');
Route::post('/admin/configuraciones/create', 
           [App\Http\Controllers\ConfiguracionController::class, 'store'])->name('admin.configuracion.store')->middleware('auth');
// Leer
Route::get('/admin/configuraciones/{id}', 
           [App\Http\Controllers\ConfiguracionController::class, 'show'])->name('admin.configuracion.show')->middleware('auth');
// Actualiza
Route::get('/admin/configuraciones/{id}/edit', 
           [App\Http\Controllers\ConfiguracionController::class, 'edit'])->name('admin.configuracion.edit')->middleware('auth');
Route::put('/admin/configuraciones/{id}', 
           [App\Http\Controllers\ConfiguracionController::class, 'update'])->name('admin.configuracion.update')->middleware('auth');
// Eliminar
Route::delete('/admin/configuraciones/{id}', 
           [App\Http\Controllers\ConfiguracionController::class, 'destroy'])->name('admin.configuracion.destroy')->middleware('auth');
//=========================================================================================
// RUTAS MODULO :: Roles ::
Route::get('/admin/roles', 
           [App\Http\Controllers\RoleController::class, 'index'])->name('admin.roles.index')->middleware('auth');
// CRUD Configuraciones
// Crear
Route::get('/admin/roles/create', 
           [App\Http\Controllers\RoleController::class, 'create'])->name('admin.roles.create')->middleware('auth');
Route::post('/admin/roles/create', 
           [App\Http\Controllers\RoleController::class, 'store'])->name('admin.roles.store')->middleware('auth');
// Leer
Route::get('/admin/roles/{id}', 
           [App\Http\Controllers\RoleController::class, 'show'])->name('admin.roles.show')->middleware('auth');
// Actualiza
Route::get('/admin/roles/{id}/edit', 
           [App\Http\Controllers\RoleController::class, 'edit'])->name('admin.roles.edit')->middleware('auth');
Route::put('/admin/roles/{id}', 
           [App\Http\Controllers\RoleController::class, 'update'])->name('admin.roles.update')->middleware('auth');
// Eliminar
Route::delete('/admin/roles/{id}', 
           [App\Http\Controllers\RoleController::class, 'destroy'])->name('admin.roles.destroy')->middleware('auth');

//=========================================================================================
// RUTAS MODULO :: Usuarios ::
Route::get('/admin/usuarios', 
           [App\Http\Controllers\UsuarioController::class, 'index'])->name('admin.usuarios.index')->middleware('auth');
// CRUD Configuraciones Usuarios
// Crear
Route::get('/admin/usuarios/create', 
           [App\Http\Controllers\UsuarioController::class, 'create'])->name('admin.usuarios.create')->middleware('auth');
Route::post('/admin/usuarios/create', 
           [App\Http\Controllers\UsuarioController::class, 'store'])->name('admin.usuarios.store')->middleware('auth');
// Leer
Route::get('/admin/usuarios/{id}', 
           [App\Http\Controllers\UsuarioController::class, 'show'])->name('admin.usuarios.show')->middleware('auth');
// Actualiza
Route::get('/admin/usuarios/{id}/edit', 
           [App\Http\Controllers\UsuarioController::class, 'edit'])->name('admin.usuarios.edit')->middleware('auth');
Route::put('/admin/usuarios/{id}', 
           [App\Http\Controllers\UsuarioController::class, 'update'])->name('admin.usuarios.update')->middleware('auth');
// Eliminar
Route::delete('/admin/usuarios/{id}', 
           [App\Http\Controllers\UsuarioController::class, 'destroy'])->name('admin.usuarios.destroy')->middleware('auth');

//=========================================================================================
// RUTAS MODULO :: Clientes ::
Route::get('/admin/clientes', 
           [App\Http\Controllers\ClienteController::class, 'index'])->name('admin.clientes.index')->middleware('auth');
// CRUD Configuraciones Clientes
// Crear
Route::get('/admin/clientes/create', 
           [App\Http\Controllers\ClienteController::class, 'create'])->name('admin.clientes.create')->middleware('auth');
Route::post('/admin/clientes/create', 
           [App\Http\Controllers\ClienteController::class, 'store'])->name('admin.clientes.store')->middleware('auth');
// Leer
Route::get('/admin/clientes/{id}', 
           [App\Http\Controllers\ClienteController::class, 'show'])->name('admin.clientes.show')->middleware('auth');
// Actualiza
Route::get('/admin/clientes/{id}/edit', 
           [App\Http\Controllers\ClienteController::class, 'edit'])->name('admin.clientes.edit')->middleware('auth');
Route::put('/admin/clientes/{id}', 
           [App\Http\Controllers\ClienteController::class, 'update'])->name('admin.clientes.update')->middleware('auth');
// Eliminar
Route::delete('/admin/clientes/{id}', 
           [App\Http\Controllers\ClienteController::class, 'destroy'])->name('admin.clientes.destroy')->middleware('auth');

// Ruta para eliminar archivo individual
Route::delete('/admin/clientes/archivos/{id}', [App\Http\Controllers\ClienteController::class, 'deleteArchivo'])
    ->name('clientes.archivo.delete')->middleware('auth');

//Prueba: solo para mostrar la version original xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
Route::get('/admin/clientes/old/create', 
           [App\Http\Controllers\ClienteController::class, 'prueba'])->name('admin.clientes.old.prueba')->middleware('auth');

//=========================================================================================
// RUTAS MODULO :: Inversionista ::
Route::get('/admin/inversionistas', 
           [App\Http\Controllers\InversionistaController::class, 'index'])->name('admin.inversionistas.index')->middleware('auth');
// CRUD Configuraciones Inversionista
// Crear
Route::get('/admin/inversionistas/create', 
           [App\Http\Controllers\InversionistaController::class, 'create'])->name('admin.inversionistas.create')->middleware('auth');
Route::post('/admin/inversionistas/create', 
           [App\Http\Controllers\InversionistaController::class, 'store'])->name('admin.inversionistas.store')->middleware('auth');
// Leer
Route::get('/admin/inversionistas/{id}', 
           [App\Http\Controllers\InversionistaController::class, 'show'])->name('admin.inversionistas.show')->middleware('auth');
// Actualiza
Route::get('/admin/inversionistas/{id}/edit', 
           [App\Http\Controllers\InversionistaController::class, 'edit'])->name('admin.inversionistas.edit')->middleware('auth');
Route::put('/admin/inversionistas/{id}', 
           [App\Http\Controllers\InversionistaController::class, 'update'])->name('admin.inversionistas.update')->middleware('auth');
// Eliminar
Route::delete('/admin/inversionistas/{id}', 
           [App\Http\Controllers\InversionistaController::class, 'destroy'])->name('admin.inversionistas.destroy')->middleware('auth');

//=========================================================================================
// RUTAS MODULO :: Tipo Prestamos ::
Route::get('/admin/tiposprestamos', 
           [App\Http\Controllers\TipoPrestamoController::class, 'index'])->name('admin.tiposprestamos.index')->middleware('auth');
// CRUD Configuraciones Inversionista
// Crear
Route::get('/admin/tiposprestamos/create', 
           [App\Http\Controllers\TipoPrestamoController::class, 'create'])->name('admin.tiposprestamos.create')->middleware('auth');
Route::post('/admin/tiposprestamos/create', 
           [App\Http\Controllers\TipoPrestamoController::class, 'store'])->name('admin.tiposprestamos.store')->middleware('auth');
// Leer
Route::get('/admin/tiposprestamos/{id}', 
           [App\Http\Controllers\TipoPrestamoController::class, 'show'])->name('admin.tiposprestamos.show')->middleware('auth');
// Actualiza
Route::get('/admin/tiposprestamos/{id}/edit', 
           [App\Http\Controllers\TipoPrestamoController::class, 'edit'])->name('admin.tiposprestamos.edit')->middleware('auth');
Route::put('/admin/tiposprestamos/{id}', 
           [App\Http\Controllers\TipoPrestamoController::class, 'update'])->name('admin.tiposprestamos.update')->middleware('auth');
// Eliminar
Route::delete('/admin/tiposprestamos/{id}', 
           [App\Http\Controllers\TipoPrestamoController::class, 'destroy'])->name('admin.tiposprestamos.destroy')->middleware('auth');

//******************************************************
// RUTAS SUB-MODULO :: Tipo Prestamos Frecuencias ::

Route::prefix('api')->group(function () {
    // Tipo Préstamo - Frecuencias
    Route::get('/admin/tiposprestamos/{id}/frecuencias', [App\Http\Controllers\TipoPrestamoController::class, 'obtenerFrecuencias']);
    Route::put('/admin/tiposprestamos/{id}/frecuencias', [App\Http\Controllers\TipoPrestamoController::class, 'actualizarFrecuencias']);
    Route::get('/admin/tiposprestamos/{id}/obtenerFrecuenciasHabilitadas', [App\Http\Controllers\TipoPrestamoController::class, 'obtenerFrecuenciasHabilitadas']);
});

// Leer
// Route::get('/admin/frecuenciapago/{id}', 
//            [App\Http\Controllers\FrecuenciaPagoController::class, 'show'])->name('admin.frecuenciapago.show')->middleware('auth');

// Route::put('/admin/tiposprestamos/{id}', 
//            [App\Http\Controllers\TipoPrestamoController::class, 'update'])->name('admin.tiposprestamos.update')->middleware('auth');


// Route::post('tipo-prestamo/{id}/frecuencias', [TipoPrestamoController::class, 'actualizarFrecuencias'])
//         ->name('api.tipo-prestamo.actualizar-frecuencias');

//=========================================================================================
// RUTAS MODULO :: Prestamos ::
Route::get('/admin/prestamos', 
           [App\Http\Controllers\PrestamoController::class, 'index'])->name('admin.prestamos.index')->middleware('auth');
// CRUD Configuraciones Prestamo
// Crear
Route::get('/admin/prestamos/create', 
           [App\Http\Controllers\PrestamoController::class, 'create'])->name('admin.prestamos.create')->middleware('auth');
Route::post('/admin/prestamos', 
           [App\Http\Controllers\PrestamoController::class, 'store'])->name('admin.prestamos.store')->middleware('auth');

// Crear Calculadora
Route::get('/admin/prestamos/calculadora', 
           [App\Http\Controllers\PrestamoController::class, 'createCalculadora'])->name('admin.prestamos.createCalculadora')->middleware('auth');
//Para el Ajax - obtenerClienete          
Route::get('/admin/prestamos/clientes/{id}',  
           [App\Http\Controllers\PrestamoController::class, 'obtenerClienete'])->name('admin.prestamos.clientes.obtenerClienete')->middleware('auth');
//Para el Ajax - obtenerInversionista          
Route::get('/admin/prestamos/inversionistas/{id}',  
           [App\Http\Controllers\PrestamoController::class, 'obtenerInversionista'])->name('admin.prestamos.inversionistas.obtenerInversionista')->middleware('auth');
//Para el Ajax - calculadora Prestamo
Route::post('/admin/prestamos/calcular', 
           [App\Http\Controllers\PrestamoController::class, 'calcularPrestamo'])->name('admin.prestamos.calcular')->middleware('auth');

// Leer
Route::get('/admin/prestamos/{id}', 
           [App\Http\Controllers\PrestamoController::class, 'show'])->name('admin.prestamos.show')->middleware('auth');
// Actualiza
Route::get('/admin/prestamos/{id}/edit', 
           [App\Http\Controllers\PrestamoController::class, 'edit'])->name('admin.prestamos.edit')->middleware('auth');
Route::put('/admin/prestamos/{id}', 
           [App\Http\Controllers\PrestamoController::class, 'update'])->name('admin.prestamos.update')->middleware('auth');
// Eliminar
Route::delete('/admin/prestamos/{id}', 
           [App\Http\Controllers\PrestamoController::class, 'destroy'])->name('admin.prestamos.destroy')->middleware('auth');


// Rutas de archivos del préstamo
Route::post('admin/prestamos/archivos/{prestamo}/store', [App\Http\Controllers\PrestamoArchivoController::class, 'store'])
    ->name('admin.prestamos.archivos.store');
    
Route::get('admin/prestamos/archivos/{archivo}/download', [App\Http\Controllers\PrestamoArchivoController::class, 'download'])
    ->name('admin.prestamos.archivos.download');
    
Route::delete('admin/prestamos/archivos/{archivo}', [App\Http\Controllers\PrestamoArchivoController::class, 'destroy'])
    ->name('admin.prestamos.archivos.destroy');


//=========================================================================================
// RUTAS MODULO :: Pagos ::
// Lista de pagos (con filtros AJAX)
Route::get('/admin/pagos', 
           [App\Http\Controllers\PagoController::class, 'index'])->name('admin.pagos.index')->middleware('auth');
// CRUD Configuraciones Pago
// Crear
// Route::get('/admin/pagos/create', 
//            [App\Http\Controllers\PagoController::class, 'create'])->name('admin.pagos.create')->middleware('auth');
// Route::post('/admin/pagos/create', 
//            [App\Http\Controllers\PagoController::class, 'store'])->name('admin.pagos.store')->middleware('auth');

// Leer - Ver detalle de un pago específico
Route::get('/admin/pagos/{id}', 
           [App\Http\Controllers\PagoController::class, 'show'])->name('admin.pagos.show')->middleware('auth');
// Actualiza
Route::get('/admin/pagos/{id}/edit', 
           [App\Http\Controllers\PagoController::class, 'edit'])->name('admin.pagos.edit')->middleware('auth');
Route::put('/admin/pagos/{id}', 
           [App\Http\Controllers\PagoController::class, 'update'])->name('admin.pagos.update')->middleware('auth');
// Eliminar
Route::delete('/admin/pagos/{id}', 
           [App\Http\Controllers\PagoController::class, 'destroy'])->name('admin.pagos.destroy')->middleware('auth');

//--------------------------------------------------
// Formulario para registrar pago de una cuota específica
Route::get('/admin/prestamos/{prestamo_id}/pagos/{pago_id}/create', 
    [App\Http\Controllers\PagoController::class, 'create'])
    ->name('admin.pagos.create')
    ->middleware('auth');

// Guardar el registro del pago
Route::post('/admin/prestamos/{prestamo_id}/pagos/{pago_id}', 
    [App\Http\Controllers\PagoController::class, 'store'])
    ->name('admin.pagos.store')
    ->middleware('auth');

// Ver/Imprimir comprobante de pago
Route::get('/admin/pagos/{id}/comprobante', 
    [App\Http\Controllers\PagoController::class, 'comprobante'])
    ->name('admin.pagos.comprobante')
    ->middleware('auth');

// Anular un pago realizado
Route::post('/admin/pagos/{id}/anular', 
    [App\Http\Controllers\PagoController::class, 'anular'])
    ->name('admin.pagos.anular')
    ->middleware('auth');

//%%%%%%%%%%%%%%%%%%

Route::post('admin/pagos/{pago}/archivos', 
    [App\Http\Controllers\PagoController::class, 'subirArchivos'])
    ->name('admin.pagos.archivos.subir');

Route::delete('admin/pagos/{pago}/archivos/{archivo}', 
    [App\Http\Controllers\PagoController::class, 'eliminarArchivo'])
    ->name('admin.pagos.archivos.eliminar');

//=========================================================================================
// ⭐ RUTAS MÓDULO :: Aprobaciones de Préstamos ::
Route::prefix('admin/aprobaciones')->name('admin.aprobaciones.')->middleware('auth')->group(function () {
    // Lista de préstamos pendientes de aprobación
    Route::get('/', [App\Http\Controllers\AprobacionPrestamoController::class, 'index'])
        ->name('index');
    
    // Ver detalle para aprobación
    Route::get('/{id}', [App\Http\Controllers\AprobacionPrestamoController::class, 'show'])
        ->name('show');
    
    // Asignar préstamo a un usuario
    Route::post('/{id}/asignar', [App\Http\Controllers\AprobacionPrestamoController::class, 'asignar'])
        ->name('asignar');
    
    // Aprobar préstamo
    Route::post('/{id}/aprobar', [App\Http\Controllers\AprobacionPrestamoController::class, 'aprobar'])
        ->name('aprobar');
    
    // Rechazar préstamo
    Route::post('/{id}/rechazar', [App\Http\Controllers\AprobacionPrestamoController::class, 'rechazar'])
        ->name('rechazar');
    
    // Cambiar prioridad
    Route::post('/{id}/prioridad', [App\Http\Controllers\AprobacionPrestamoController::class, 'cambiarPrioridad'])
        ->name('cambiar-prioridad');
    
    // Historial de aprobaciones
    Route::get('/historial/todos', [App\Http\Controllers\AprobacionPrestamoController::class, 'historial'])
        ->name('historial');
    
    // Mis préstamos asignados
    Route::get('/mis/asignados', [App\Http\Controllers\AprobacionPrestamoController::class, 'misAsignados'])
        ->name('mis-asignados');
});