<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TallerController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/talleres', [TallerController::class, 'index'])
    ->name('talleres.index');

Route::get('/talleres/{id}', [TallerController::class, 'detalle'])
    ->whereNumber('id')
    ->name('talleres.detalle');

Route::get('/talleres/{id}/inscripcion', [TallerController::class, 'formulario'])
    ->name('talleres.formulario');

Route::post('/talleres/{id}/inscripcion', [TallerController::class, 'guardar'])
    ->name('talleres.guardar');