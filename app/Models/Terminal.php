<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Terminal extends Model
{
    //codigo proviional de modelo Bus
    use HasFactory;

    protected $table = 'tbl_terminal';

    protected $fillable = [
        'nombre',
        'direccion',
        'departamento',
        'estado'
    ];

    // 🔥 VALOR POR DEFECTO PARA ESTADO
    protected $attributes = [
        'estado' => true
    ];
}
