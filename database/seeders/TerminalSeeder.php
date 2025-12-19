<?php

namespace Database\Seeders;

use App\Models\Terminal;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TerminalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Terminal::insert([
            [
                'nombre' => 'El Alto Metropolitana',
                'direccion' => 'Av. Civica 123',
                'departamento' => 'La Paz',
                'estado' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Minasa',
                'direccion' => 'Villa Fatima 321',
                'departamento' => 'La Paz',
                'estado' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}
