<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{
    use HasFactory; /* Hace que el modelo pueda usar Factorys para crear datos de prueba */

    protected $table = 'param_rol';

    protected $fillable = [
        'rol',
        'estado'];
}