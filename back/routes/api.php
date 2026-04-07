<?php

use App\Http\Controllers\ReporteController;
use App\Http\Controllers\TornaguiaController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [App\Http\Controllers\UserController::class, 'login']);

Route::get('tornaguia', [App\Http\Controllers\TornaguiaController::class, 'index']);
Route::get('/tornaguia/vista/{id}', [TornaguiaController::class, 'vistaWeb']);
Route::get('/permissions', [UserController::class, 'allPermissions']);
Route::get('tornaguia/print/{id}', [TornaguiaController::class, 'imprimir']);

// ✅ CORRELATIVO: debe estar FUERA y ANTES de las rutas con {id}
Route::get('tornaguia/correlativo', [TornaguiaController::class, 'correlativo']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('tornaguia', [App\Http\Controllers\TornaguiaController::class, 'store']);
    Route::get('tornaguia/{id}', [App\Http\Controllers\TornaguiaController::class, 'show']);
    Route::put('tornaguia/{id}', [App\Http\Controllers\TornaguiaController::class, 'update']);
    Route::delete('tornaguia/{id}', [App\Http\Controllers\TornaguiaController::class, 'destroy']);

    Route::post('/logout', [App\Http\Controllers\UserController::class, 'logout']);
    Route::post('/me', [App\Http\Controllers\UserController::class, 'me']);
    Route::put('/updatePassword/{user}', [App\Http\Controllers\UserController::class, 'updatePassword']);

    Route::apiResource('transporte', App\Http\Controllers\TransporteController::class);
    Route::apiResource('contratista', App\Http\Controllers\ContratistaController::class);
    Route::apiResource('empresa', App\Http\Controllers\EmpresaController::class);
    Route::apiResource('permissions', App\Http\Controllers\PermissionController::class);

    Route::post('tornaguiaSearch', [App\Http\Controllers\TornaguiaController::class, 'tornaguiaSearch']);
    Route::apiResource('driver', App\Http\Controllers\DriverController::class);
    Route::apiResource('user', App\Http\Controllers\UserController::class);

    Route::get('totales', [App\Http\Controllers\TornaguiaController::class, 'totales']);
    Route::post('attach', [\App\Http\Controllers\PermissionController::class, 'attach']);
    Route::get('datos', [\App\Http\Controllers\DatosController::class, 'datos']);
    Route::get('tornaguiasGet', [\App\Http\Controllers\TornaguiaController::class, 'tornaguiasGet']);
});

Route::prefix('reportes')->controller(ReporteController::class)->group(function () {
    Route::get('minerales-asociado', 'mineralesPorAsociado');
    Route::get('tornaguias-emitidas', 'tornaguiasEmitidas');
    Route::get('almacenamiento-tratamiento', 'almacenamientoTratamiento');
    Route::get('entregas-comercializadoras', 'entregasComercializadoras');
    Route::get('vehiculos-choferes', 'vehiculosChoferes');
    Route::get('produccion-mensual', 'produccionMensual');
    Route::get('control-documental', 'controlDocumental');
    Route::get('consolidado-direccion', 'consolidadoDireccion');
});
