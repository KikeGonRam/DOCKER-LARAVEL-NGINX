<?php

use App\Http\Controllers\GraficasController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

// Antes que el recurso: si no, «graficas» se tomaría por el identificador de un usuario.
Route::get('usuarios/graficas', GraficasController::class)->name('usuarios.graficas');
Route::resource('usuarios', UsuarioController::class);
