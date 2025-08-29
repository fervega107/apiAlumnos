@extends('master')

@section('pestaña')
   <title>Editar Alumnos</title>
@endsection

@section('titulo')
  <h1>Editar alumnos</h1>
@stop

@section('contenido')
<form action="{{ url('/actualizarAlumno') }}/{{ $alumno->id }}" method="POST">
   @csrf
   <div class="form-group mb-4">
       <label for="">Nombre</label>
       <input type="text" class="form-control" name="nombre" required value={{ $alumno->nombre}}>   
   </div>
   <div class="form-group mb-4">
       <label for="">Numero de control</label>
       <input type="text" class="form-control" name="num_control" required value={{ $alumno->num_control}}>   
   </div>
   <div class="form-group mb-4">
       <label for="">Fecha de Nacimiento</label>
       <input type="date" class="form-control" name="fecha_nacimiento" 
               required value={{ $alumno->fecha_nacimiento}}>   
   </div>
   <div class="form-group mb-4">
       <label for="">Sexo</label>
       <select name="sexo" class="form-control" required>
           <option value="">Selecciona una opcion</option>
           @if ($alumno->sexo == 0)           
               <option value="0" selected>Femenino</option>
               <option value="1">Masculino</option>
               <option value="2">Otro</option>
            @elseif ($alumno->sexo == 1)
             <option value="0">Femenino</option>
               <option value="1" selected>Masculino</option>
               <option value="2">Otro</option>
            @else
             <option value="0">Femenino</option>
               <option value="1">Masculino</option>
               <option value="2" selected>Otro</option>
            @endif   
        
       </select>
   </div>
   <div class="form-group mb-4">
       <label for="">Especialidad</label>
       <select name="especialidad" class="form-control" required>
           <option value="" selected>Selecciona tu especialidad</option>
            <option value="{{$alumno->especialidad}}" selected>{{$alumno->especialidad}}</option>
           <option value="PROGRAMACION">Programacion</option>
           <option value="CONTABILIDAD">Contabilidad</option>
           <option value="OFIMATICA">Ofimatica</option>
       </select>
   </div>
   <div>
        <input type="submit" class=" btn btn-primary" value="Guardar">
         <a href="{{ url('/alumnos') }}" class="btn btn-danger">Regresar</a>
    </div>
   
</form>
@stop