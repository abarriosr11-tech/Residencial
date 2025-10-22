<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

/* Route::get('/', function () {
    return view('welcome');
});

Auth::routes();
*/

//Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home'); 

Route::get('/', function () {
    return /* view('welcome') */ redirect('iniciarsesion');
});

/* 
Auth::routes(); */

Route::get('/iniciarsesion', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm']);
Route::post('/iniciarsesion', [App\Http\Controllers\Auth\LoginController::class, 'login'])->name('iniciarsesion');
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

Route::group(['middleware' => ['auth']], function () {
    // Dashboard
   
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    
    Route::get('/pagos', [App\Http\Controllers\Pago\PagoController::class, 'index']);
    Route::get('/pagos/listaPago', [App\Http\Controllers\Pago\PagoController::class, 'listaPago']);
    Route::get('/pagos/listUsuario', [App\Http\Controllers\Pago\PagoController::class, 'listUsuario']);
    Route::post('/pagos/guardar', [App\Http\Controllers\Pago\PagoController::class, 'store']);
    Route::post('/pagos/editar', [App\Http\Controllers\Pago\PagoController::class, 'edit']);
    Route::post('/pagos/eliminar', [App\Http\Controllers\Pago\PagoController::class, 'destroy']);
    Route::get('/pagos/reportepagopdf/{idPago}', [App\Http\Controllers\Pago\ReportePdfPagoController::class, 'index']);
    
    Route::get('/visitantes', [App\Http\Controllers\Visitante\VisitanteController::class, 'index']);
    Route::get('/visitantes/listaVisitante', [App\Http\Controllers\Visitante\VisitanteController::class, 'listaVisitante']);
    Route::post('/visitantes/guardar', [App\Http\Controllers\Visitante\VisitanteController::class, 'store']);
    Route::post('/visitantes/editar', [App\Http\Controllers\Visitante\VisitanteController::class, 'edit']);
    Route::get('/visitantes/listaCodigoVisitante', [App\Http\Controllers\Visitante\VisitanteController::class, 'listaCodigoVisitante']);
    Route::post('/visitantes/guardarCodigoVisitante', [App\Http\Controllers\Visitante\VisitanteController::class, 'guardarCodigoVisitante']);
    Route::post('/visitantes/cambioEstadoCodigoVisitanteEntrada', [App\Http\Controllers\Visitante\VisitanteController::class, 'cambioEstadoCodigoVisitanteEntrada']);
    Route::post('/visitantes/cambioEstadoCodigoVisitanteSalida', [App\Http\Controllers\Visitante\VisitanteController::class, 'cambioEstadoCodigoVisitanteSalida']);
    
    Route::get('/vervisitantes', [App\Http\Controllers\Visitante\VisitanteController::class, 'indexVerVisitantes']);
    Route::get('/vervisitantes/listaVerCodigoVisitante', [App\Http\Controllers\Visitante\VisitanteController::class, 'listaVerCodigoVisitante']);
    
    
    Route::get('/residentes', [App\Http\Controllers\Residente\ResidenteController::class, 'index']);
    Route::get('/residentes/listaResidente', [App\Http\Controllers\Residente\ResidenteController::class, 'listaResidente']);
    Route::post('/residentes/editarResidente', [App\Http\Controllers\Residente\ResidenteController::class, 'edit']);
    
    

    Route::get('/incidencias', [App\Http\Controllers\Incidencia\IncidenciaController::class, 'index']);
    Route::get('/incidencias/listaIncidencia', [App\Http\Controllers\Incidencia\IncidenciaController::class, 'listaIncidencia']);
    Route::post('/incidencias/guardar', [App\Http\Controllers\Incidencia\IncidenciaController::class, 'store']);
    Route::get('/incidencias/downloadFile', [App\Http\Controllers\Incidencia\IncidenciaController::class, 'downloadFile']);
    Route::post('/incidencias/editar', [App\Http\Controllers\Incidencia\IncidenciaController::class, 'edit']);
    Route::post('/incidencias/editEstadoIncidencia', [App\Http\Controllers\Incidencia\IncidenciaController::class, 'editEstadoIncidencia']);
    

    Route::get('/usuarios', [App\Http\Controllers\Configuracion\UsuarioController::class, 'index']);
    Route::get('/usuarios/listaUsuario', [App\Http\Controllers\Configuracion\UsuarioController::class, 'listaUsuario']);
    Route::get('/usuarios/listaRoles', [App\Http\Controllers\Configuracion\UsuarioController::class, 'listaRoles']);
    Route::post('/usuarios/encontrarCorreoUsuario', [App\Http\Controllers\Configuracion\UsuarioController::class, 'encontrarCorreoUsuario']);
    Route::post('/usuarios/guardar', [App\Http\Controllers\Configuracion\UsuarioController::class, 'store']);
    Route::post('/usuarios/editar', [App\Http\Controllers\Configuracion\UsuarioController::class, 'edit']);
    Route::post('/usuarios/editPass', [App\Http\Controllers\Configuracion\UsuarioController::class, 'updatePass']);
    
});



