<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use Illuminate\Http\Request;

class AlumnoController extends Controller
{
    public function consulta(){
        $nombre="Juan";
        $edad= 18;
        $numero_control = "0123456789";

        return view("ConsultaAlumnos", compact('nombre','edad','numero_control'));
    }

    public function calcular(){
        $calificaciones[0]=8;
        $calificaciones[1]=10;
        $calificaciones[2]=7;
        $calificaciones[3]=5.5;
        $calificaciones[4]=6.8;
        
        $nombre = "Pedro";

        return view('Boleta', compact('nombre','calificaciones'));
    }

    public function getAlumnos(){
        $alumnos = Alumno::orderBy('id','asc')->get();
        return view('ConsultarAlumnos', compact('alumnos'));
        //dd($alumnos);  //pausa la ejecucion del proyecto y muestra el objeto
    }

    public function registrarAlumno(){
        return view('RegistrarAlumno');
    }

}
