<?php

namespace Database\Seeders;

use App\Models\Bus;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Bus::insert([
            [
                'matricula' => 'ABC-123',
                'marca' => 'Toyota',
                'modelo' => 'Hiace',
                'cap_asientos' => 50,
                'tipo' => 'Semi-Cama',
                'estado' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'matricula' => 'DEF-456',
                'marca' => 'Nissan',
                'modelo' => 'Urvan',
                'cap_asientos' => 70,
                'tipo' => 'Leito',
                'estado' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'matricula' => 'GHI-789',
                'marca' => 'Mercedes-Benz',
                'modelo' => 'Sprinter',
                'cap_asientos' => 70,
                'tipo' => 'Leito',
                'estado' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}
