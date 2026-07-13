<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
    protected $fillable = [
        'nombres',
        'apellidos',
        'identidad',
        'telefono',
        'correo',
        'cargo',
        'salario'
    ];
}
