<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conductor extends Model
{ /* El comando que crea el modelo tambien crea una carpeta en las migraciones */
/* Despues de crear las tablas e insertar los datos coloca el comando:
php artisan make model Procucto -m  para empezar con el modelado creando esta carpeta */
    use HasFactory; /* Hace que el modelo pueda usar Factorys para crear datos de prueba */

    protected $table = 'tbl_conductor';

    public function bus() /* añadido func */
    {
        return $this->hasOne(Bus::class, 'fkid_conductor');
    }
/* fillable Protege contra asignación masiva es una medida de seguridad evita que malintencionados modifiquen campos que no deberían.
Define qué campos pueden ser llenados con create(), update(), fill() */
    protected $fillable = [
        'dni',
        'num_licencia',
        'nombre',
        'apellido',
        'celular',
        'domicilio',
        'correo_electronico',
        'estado'
    ];

    // 🔥 VALOR POR DEFECTO PARA ESTADO
    protected $attributes = [
        'estado' => true
    ];
}
