<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParamUserRol extends Model
{
    use HasFactory;

    protected $table = 'user_rol';

    protected $fillable = [
        'id_user',
        'id_rol',
        'estado'
        ];
}
