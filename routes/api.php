<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RolController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\DocenteController;
use App\Http\Controllers\TesisController;
use App\Http\Controllers\DocTesisController;
use App\Http\Controllers\RevisionController;
use App\Http\Controllers\NotificacionController;
use App\Http\Controllers\HistorialController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PermisoController;
use App\Http\Controllers\RolPermisoController;

// públicas
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

// protegidas
Route::middleware('auth:api')->group(function () {
    Route::apiResources([
        'roles' => RolController::class,
        'usuarios' => UsuarioController::class,
        'estudiantes' => EstudianteController::class,
        'docentes' => DocenteController::class,
        'tesis' => TesisController::class,
        'doc_tesis' => DocTesisController::class,
        'revisiones' => RevisionController::class,
        'notificaciones' => NotificacionController::class,
        'historial' => HistorialController::class,
    ]);

    Route::get('auth/me', [AuthController::class, 'me']);
    Route::post('auth/refresh', [AuthController::class, 'refresh']);
    Route::post('auth/logout', [AuthController::class, 'logout']);

    // ya los tienes:
    Route::apiResource('permisos', PermisoController::class);
    Route::get('roles/{rol}/permisos', [RolPermisoController::class, 'index']);
    Route::post('roles/{rol}/permisos', [RolPermisoController::class, 'attach']);
    Route::delete('roles/{rol}/permisos/{permiso}', [RolPermisoController::class, 'detach']);
});