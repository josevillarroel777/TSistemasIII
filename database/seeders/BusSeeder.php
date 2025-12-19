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
                'num_bus' => 1,
                'matricula' => 'ABC-123',
                'marca' => 'Toyota',
                'modelo' => 'Hiace',
                'cap_asientos' => 50,
                'categoria' => 'Semi-Cama',
                'estado' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'num_bus' => 2,
                'matricula' => 'DEF-456',
                'marca' => 'Nissan',
                'modelo' => 'Urvan',
                'cap_asientos' => 70,
                'categoria' => 'Leito',
                'estado' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'num_bus' => 3,
                'matricula' => 'GHI-789',
                'marca' => 'Mercedes-Benz',
                'modelo' => 'Sprinter',
                'cap_asientos' => 70,
                'categoria' => 'Leito',
                'estado' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}
