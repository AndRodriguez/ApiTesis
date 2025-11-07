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

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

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