<?php

namespace Database\Seeders;

use App\Models\Ciudad;
use App\Models\Rol;
use Illuminate\Database\Seeder;

class RolCiudadSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['administrador', 'usuario'] as $nombre) {
            Rol::firstOrCreate(['nombre' => $nombre]);
        }

        $ciudades = [
            ['nombre' => 'Sevilla', 'latitud' => 37.3890924, 'longitud' => -5.9844589],
            ['nombre' => 'Córdoba', 'latitud' => 37.8881751, 'longitud' => -4.7793835],
            ['nombre' => 'Málaga', 'latitud' => 36.7212737, 'longitud' => -4.4213988],
        ];

        foreach ($ciudades as $ciudad) {
            Ciudad::firstOrCreate(['nombre' => $ciudad['nombre']], $ciudad);
        }
    }
}
