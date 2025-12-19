<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pasajero extends Model
{
    use HasFactory;

    protected $table = 'tbl_pasajero';

    protected $fillable = [
        'dni',
        'nombre',
        'apellido',
        'celular',
        'correo_electronico',
        'fecha_nacimiento',
        'estado'
    ];

    // 🔥 VALOR POR DEFECTO PARA ESTADO
    protected $attributes = [
        'estado' => true
    ];
}
