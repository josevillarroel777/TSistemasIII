<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class ParamRol extends Model
{
    use HasFactory;

    protected $table = 'param_rol';

    protected $fillable = [
        'rol',
        'estado'];
}