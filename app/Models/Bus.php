<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bus extends Model
{
    use HasFactory;

    protected $table = 'tbl_bus';

    protected $fillable = [
        'matricula',
        'marca',
        'modelo',
        'cap_asientos',
        'tipo',
        'estado'
    ];

    // 🔥 VALOR POR DEFECTO PARA ESTADO
    protected $attributes = [
        'estado' => true
    ];
}
