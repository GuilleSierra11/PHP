<?php

use App\Http\Controllers\TareasController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmpleadosController;
use App\Http\Controllers\ClientesController;
use App\Http\Controllers\CuotasController;
use App\Helpers\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| CONFIG INICIAL
|--------------------------------------------------------------------------
*/

if (PHP_SAPI !== 'cli') {
    Auth::start();
}

if (!defined('BASE_URL')) {
    define('BASE_URL', '/proyectophp/proyecto/public/');
}

if (!function_exists('miurl')) {
    function miurl($ruta = '')
    {
        return BASE_URL . ltrim($ruta, '/');
    }
}

if (!function_exists('miredirect')) {
    function miredirect($ruta)
    {
        header('Location: ' . miurl($ruta));
        exit();
    }
}

/*
|--------------------------------------------------------------------------
| RUTAS DE LA APLICACIÓN
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    miredirect('login');
});

Route::get('/login', [AuthController::class, 'loginForm']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);

/*
|--------------------------------------------------------------------------
| TAREAS
|--------------------------------------------------------------------------
*/

Route::get('/tareas', [TareasController::class, 'index']);
Route::get('/tareas/crear', [TareasController::class, 'crear']);
Route::post('/tareas/guardar', [TareasController::class, 'guardar']);
Route::get('/tareas/{id}', [TareasController::class, 'ver']);
Route::get('/tareas/{id}/editar', [TareasController::class, 'editar']);
Route::post('/tareas/{id}/actualizar', [TareasController::class, 'actualizar']);
Route::get('/tareas/{id}/borrar', [TareasController::class, 'borrar']);
Route::post('/tareas/{id}/borrar_confirmado', [TareasController::class, 'borrarConfirmado']);
Route::get('/tareas/{id}/completar', [TareasController::class, 'completar']);
Route::post('/tareas/{id}/completar_guardar', [TareasController::class, 'completarGuardar']);
Route::get('/tareas/{id}/descargar_resumen', [TareasController::class, 'descargarResumen']);
Route::get('/tareas/{id}/descargar_foto/{index}', [TareasController::class, 'descargarFoto']);

/*
|--------------------------------------------------------------------------
| EMPLEADOS (solo Admin)
|--------------------------------------------------------------------------
*/

Route::get('/empleados', [EmpleadosController::class, 'index']);
Route::get('/empleados/crear', [EmpleadosController::class, 'crear']);
Route::post('/empleados/guardar', [EmpleadosController::class, 'guardar']);
Route::get('/empleados/perfil', [EmpleadosController::class, 'miPerfil']);
Route::post('/empleados/perfil/guardar', [EmpleadosController::class, 'miPerfilGuardar']);
Route::get('/empleados/{id}/editar', [EmpleadosController::class, 'editar']);
Route::post('/empleados/{id}/actualizar', [EmpleadosController::class, 'actualizar']);
Route::get('/empleados/{id}/baja', [EmpleadosController::class, 'baja']);
Route::post('/empleados/{id}/baja_confirmada', [EmpleadosController::class, 'bajaConfirmada']);

/*
|--------------------------------------------------------------------------
| CLIENTES (solo Admin)
|--------------------------------------------------------------------------
*/

Route::get('/clientes', [ClientesController::class, 'index']);
Route::get('/clientes/crear', [ClientesController::class, 'crear']);
Route::post('/clientes/guardar', [ClientesController::class, 'guardar']);
Route::get('/clientes/{id}/editar', [ClientesController::class, 'editar']);
Route::post('/clientes/{id}/actualizar', [ClientesController::class, 'actualizar']);
Route::get('/clientes/{id}/baja', [ClientesController::class, 'baja']);
Route::post('/clientes/{id}/baja_confirmada', [ClientesController::class, 'bajaConfirmada']);

/*
|--------------------------------------------------------------------------
| CUOTAS (solo Admin)
|--------------------------------------------------------------------------
*/

Route::get('/cuotas', [CuotasController::class, 'index']);
Route::get('/cuotas/crear', [CuotasController::class, 'crear']);
Route::post('/cuotas/guardar', [CuotasController::class, 'guardar']);
Route::get('/cuotas/remesa', [CuotasController::class, 'remesa']);
Route::post('/cuotas/remesa/guardar', [CuotasController::class, 'remesaGuardar']);
Route::get('/cuotas/{id}/editar', [CuotasController::class, 'editar']);
Route::post('/cuotas/{id}/actualizar', [CuotasController::class, 'actualizar']);
Route::get('/cuotas/{id}/borrar', [CuotasController::class, 'borrar']);
Route::post('/cuotas/{id}/borrar_confirmado', [CuotasController::class, 'borrarConfirmado']);
Route::post('/cuotas/{id}/pagar', [CuotasController::class, 'marcarPagada']);
Route::get('/cuotas/{id}/factura', [CuotasController::class, 'facturaPdf']);
Route::post('/cuotas/{id}/enviar', [CuotasController::class, 'facturaEnviar']);

/*
|--------------------------------------------------------------------------
| INCIDENCIAS EXTERNAS (clientes sin login)
|--------------------------------------------------------------------------
*/

Route::get('/incidencias', [TareasController::class, 'incidenciaForm']);
Route::post('/incidencias/identificar', [TareasController::class, 'incidenciaIdentificar']);
Route::post('/incidencias/guardar', [TareasController::class, 'incidenciaGuardar']);

use App\Http\Controllers\ClientesApiController;

// Vista principal del CRUD JS
Route::get('/clientes-js', function() {
    return view('clientes.crud_js');
});

// API JSON para el CRUD de clientes con JS
Route::get('/api/clientes',        [ClientesApiController::class, 'index']);
Route::get('/api/clientes/{id}',   [ClientesApiController::class, 'show']);
Route::post('/api/clientes',       [ClientesApiController::class, 'store']);
Route::post('/api/clientes/{id}',  [ClientesApiController::class, 'update']);
Route::post('/api/clientes/{id}/baja', [ClientesApiController::class, 'destroy']);

use App\Http\Controllers\TareasApiController;

// Vista Vue del CRUD de tareas
Route::get('/tareas-vue', function() {
    return view('tareas.crud_vue');
});

// API JSON para Vue
Route::get('/api/tareas',               [TareasApiController::class, 'index']);
Route::get('/api/tareas/opciones',      [TareasApiController::class, 'opciones']);
Route::get('/api/tareas/{id}',          [TareasApiController::class, 'show']);
Route::post('/api/tareas',              [TareasApiController::class, 'store']);
Route::post('/api/tareas/{id}',         [TareasApiController::class, 'update']);
Route::post('/api/tareas/{id}/borrar',  [TareasApiController::class, 'destroy']);

use App\Http\Controllers\CuotasInertiaController;
use App\Http\Controllers\CuotasApiController;

// Vista Inertia de cuotas
Route::get('/cuotas-inertia', [CuotasInertiaController::class, 'index']);

// API JSON para cuotas (usada por el componente Vue)
Route::get('/api/cuotas',              [CuotasApiController::class, 'index']);
Route::post('/api/cuotas',             [CuotasApiController::class, 'store']);
Route::post('/api/cuotas/{id}',        [CuotasApiController::class, 'update']);
Route::post('/api/cuotas/{id}/borrar', [CuotasApiController::class, 'destroy']);

use App\Http\Controllers\Api\ClienteController;

// API REST v1 - Clientes (usa apiResource de Laravel)
Route::apiResource('api/v1/clientes', ClienteController::class);

// DOC SWAGGER
Route::get('/docs', function() {
    return redirect('/proyectophp/proyecto/public/api/documentation');
});

use App\Http\Controllers\SocialiteController;

// Google OAuth
Route::get('/auth/google',          [SocialiteController::class, 'redirectGoogle']);
Route::get('/auth/google/callback', [SocialiteController::class, 'callbackGoogle']);

// Facebook OAuth
Route::get('/auth/facebook',          [SocialiteController::class, 'redirectFacebook']);
Route::get('/auth/facebook/callback', [SocialiteController::class, 'callbackFacebook']);