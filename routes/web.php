<?php

use App\Http\Controllers\AlumnoController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/consulta', [AlumnoController::class,'consulta']);
Route::get('/calculaCalif',[AlumnoController::class,'calcular']);

//rutas de CRUD alumno
Route::get('/alumnos',[AlumnoController::class,'getAlumnos']);
Route::get('/registrarAlumno',[AlumnoController::class,'registrarAlumno']);