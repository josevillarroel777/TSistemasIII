<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Boleto extends Model
{
    //codigo provicional de modelo Bus
    use HasFactory;

    protected $table = 'tbl_boleto';

    protected $fillable = [
        'fkid_conductor',
        'asiento',
        'estado'
    ];

    // 🔥 VALOR POR DEFECTO PARA ESTADO
    protected $attributes = [
        'estado' => true
    ];
}
