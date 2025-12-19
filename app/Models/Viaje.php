<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Viaje extends Model
{
    use HasFactory;

    protected $table = 'tbl_viaje';

    protected $fillable = [
        'fkid_conductor',
        
        'estado'
    ];

    // 🔥 VALOR POR DEFECTO PARA ESTADO
    protected $attributes = [
        'estado' => true
    ];
}
