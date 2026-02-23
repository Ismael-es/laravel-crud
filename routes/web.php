<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmpleadoController;

Route::get('/', function () {
    return view('auth.login');
});

/* a continuacion se crean 3 rutas de acceder a las vistas de manera diferente siendo la ultima la mas utuiizada y mas comoda*/
/*
1°
Route::get('/empleado', function () {
    return view('empleado.index'); /* el punto "." te permite acceder a archvios dentro de la carpeta 
}); */
/*

2°
Route::get('/empleado/create', [EmpleadoController::class, 'create']); /*accedo al comtroplador de empleado, accedo a la clase al metodo create */

/* 3° y mas utilizada */

Route::resource('empleado', EmpleadoController::class)->middleware('auth'); /* respeta la auenticacion, se accede a todas las URLs, con esto se crean todas las rutas para el crud de empleado, es decir, index, create, store, show, edit, update y destroy */




Auth::routes(['reset'=>false]); /* saco para que el usario no recupere la contraseña */

Route::get('/home', [EmpleadoController::class, 'index'])->name('home');

Route::group(['middleware'=> 'auth'], function () { /* cunado el usuariop se logue, que usa la autenticacion */

Route::get('/', [EmpleadoController::class, 'index'])->name('home');
});
