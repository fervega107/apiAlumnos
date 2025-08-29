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

    public function guardarAlumno(Request $request){
        $datos = $request->input();
        //dd($datos);

        $alumno = new Alumno();
        $alumno->nombre= $datos["nombre"];
        $alumno->num_control= $datos["num_control"];
        $alumno->fecha_nacimiento= $datos["fecha_nacimiento"];
        $alumno->sexo= $datos["sexo"];
        $alumno->especialidad= $datos["especialidad"];
        $alumno->save();

        //si los datos del formulario coinciden con la base datos
        //Alumno::create($datos);
         
         return redirect('/alumnos');

    }

    public function eliminarAlumno($id){

        $alumno = Alumno::find($id);
        $alumno->delete();
        return redirect('/alumnos');
    }

    public function editarAlumno($id){
         $alumno = Alumno::find($id);
         return view('EditarAlumno',compact('alumno'));

    }

    public function actualizarAlumno($id, Request $request){
        $alumno = Alumno::find($id);
        $datos = $request->input();
    
        // no se crea   //$alumno = new Alumno();  
        $alumno->nombre= $datos["nombre"];
        $alumno->num_control= $datos["num_control"];
        $alumno->fecha_nacimiento= $datos["fecha_nacimiento"];
        $alumno->sexo= $datos["sexo"];
        $alumno->especialidad= $datos["especialidad"];
        $alumno->save();
         
         return redirect('/alumnos');

    }
}
