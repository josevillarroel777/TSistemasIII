<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Bus extends Model
{
    use HasFactory;

    protected $table = 'tbl_bus';
    //protected $primaryKey = 'id'; (añadido) 

    public function conductor() // (añadido func)
    {
        return $this->belongsTo(Conductor::class, 'fkid_conductor');
    }

    protected $fillable = [
        'fkid_conductor',
        'num_bus',
        'matricula',
        'marca',
        'modelo',
        'cap_asientos',
        'categoria',
        'estado'
    ];

    // 🔥 VALOR POR DEFECTO PARA ESTADO
    protected $attributes = [
        'estado' => true
    ];
}
