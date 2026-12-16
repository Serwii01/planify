<?php

namespace Database\Seeders;

use App\Models\TipoActividad;
use Illuminate\Database\Seeder;

class TipoActividadSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Deporte', 'Cultura', 'Ocio', 'Voluntariado'] as $nombre) {
            TipoActividad::firstOrCreate(['nombre' => $nombre]);
        }
    }
}
