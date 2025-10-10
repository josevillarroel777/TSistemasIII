<?php

namespace Database\Seeders;

use App\Models\Conductor;
/* use Illuminate\Database\Console\Seeds\WithoutModelEvents; */
use Illuminate\Database\Seeder;

class ConductorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         Conductor::insert ([
            [
                'dni' => '12345678',
                'nombre' => 'Victor',
                'apellido' => 'Pérez García',
                'celular' => 987654321,
                'direccion' => 'Av. Siempre Viva 123, Springfield',
                'correo_electronico' => 'juan.perez@email.com',
                'estado' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'dni' => '87654321',
                'nombre' => 'Samuel',
                'apellido' => 'López Martínez',
                'celular' => 912345678,
                'direccion' => 'Calle Falsa 456, Lima',
                'correo_electronico' => 'maria.lopez@email.com',
                'estado' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'dni' => '45678912',
                'nombre' => 'Carlos',
                'apellido' => 'Rodríguez Vargas',
                'celular' => 934567890,
                'direccion' => 'Jr. Libertad 789, Arequipa',
                'correo_electronico' => 'carlos.rodriguez@email.com',
                'estado' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}
