<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumno extends Model
{
    use HasFactory;
    //en caso de la tabla no se llame alumnos
    //protected $table = 'alumnitos';

    protected $fillable= [
        'nombre',
        'num_control',
        'fecha_nacimiento',
        'sexo',
        'especialidad'
    ];
}
