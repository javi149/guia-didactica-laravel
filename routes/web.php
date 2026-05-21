<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuideController;

Route::controller(GuideController::class)->group(function () {
    Route::get('/', 'index')->name('home');
    Route::get('/nt1', 'nt1')->name('nt1');
    Route::get('/nt2', 'nt2')->name('nt2');
    Route::get('/nt3', 'nt3')->name('nt3');
    Route::get('/nt4', 'nt4')->name('nt4');
    Route::post('/nt4/guardar', 'guardarProducto')->name('nt4.guardar');
    Route::get('/nt5', 'nt5')->name('nt5');
    Route::post('/nt5/registrar', 'registrarUsuario')->name('nt5.registrar');

    // Nueva ruta POST para procesar el formulario del NT2
    Route::post('/nt2/procesar', 'procesarFiltro')->name('nt2.procesar');
});