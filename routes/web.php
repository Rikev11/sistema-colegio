<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\CalificacionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MensajeController;
use App\Http\Controllers\CursoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('auth')->group(function(){

    Route::get('login', [AuthController::class,'login'])->name('login');
    Route::post('login', [AuthController::class,'loginVerify']);

});

Route::middleware('auth')->prefix('dashboard')->group(function(){

    Route::get('/paginaLPG', [DashboardController::class, 'index'])->name('dashboard');


    Route::get('/perfil', [PerfilController::class, 'index'])->name('perfil');
    Route::put('/perfil', [PerfilController::class, 'update'])->name('perfil.update');


    Route::view('/cursos','dashboard.cursos')->name('cursos');
    Route::get('/curso/{nombre}', [CursoController::class, 'show'])
        ->where('nombre', '[A-Za-z]+')
        ->name('curso.ver');

    Route::view('/calendario','dashboard.calendario')->name('calendario');


    Route::get('/mensajes', [MensajeController::class, 'index'])->name('mensajes');
    Route::get('/mensajes/{curso}', [MensajeController::class, 'curso'])
        ->name('mensajes.curso');


    Route::get('/calificaciones', [CalificacionController::class, 'index'])
        ->name('calificaciones');
    Route::get('/calificaciones/{curso}', [CalificacionController::class, 'curso'])
        ->name('calificaciones.curso');

});