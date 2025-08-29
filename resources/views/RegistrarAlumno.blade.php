@extends('master')

@section('pestaña')
   <title>Registrar Alumnos</title>
@endsection

@section('titulo')
  <h1>Registrar alumnos</h1>
@stop

@section('contenido')
<form action="{{ url('/guardarAlumno') }}" method="POST">
   @csrf
   <div class="form-group mb-4">
       <label for="">Nombre</label>
       <input type="text" class="form-control" name="nombre" required>   
   </div>
   <div class="form-group mb-4">
       <label for="">Numero de control</label>
       <input type="text" class="form-control" name="num_control" required>   
   </div>
   <div class="form-group mb-4">
       <label for="">Fecha de Nacimiento</label>
       <input type="date" class="form-control" name="fecha_nacimiento" required>   
   </div>
   <div class="form-group mb-4">
       <label for="">Sexo</label>
       <select name="sexo" class="form-control">
           <option value="" selected>Selecciona una opcion</option>
           <option value="0">Femenino</option>
           <option value="1">Masculino</option>
           <option value="2">Otro</option>
       </select>
   </div>
   <div class="form-group mb-4">
       <label for="">Especialidad</label>
       <select name="especialidad" class="form-control">
           <option value="" selected>Selecciona tu especialidad</option>
           <option value="PROGRAMACION">Programacion</option>
           <option value="CONTABILIDAD">Contabilidad</option>
           <option value="OFIMATICA">Ofimatica</option>
       </select>
   </div>
   <div>
        <input type="submit" class=" btn btn-primary">
         <a href="{{ url('/alumnos') }}" class="btn btn-danger">Regresar</a>
    </div>
   
</form>
@stop