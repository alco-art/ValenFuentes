<?php

namespace Database\Seeders;

use App\Models\Fuentes;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class FuenteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json = json_decode(File::get(database_path('data/fuentes.json')), true);

        foreach ($json['features'] as $feature) {
            $a = $feature['attributes'];
            $g = $feature['geometry'];

            Fuentes::updateOrCreate(
                ['objectid' => $a['objectid']],
                [
                    'calle' => $a['calle'],
                    'codigo' => $a['codigo'],
                    'foto' => $a['foto'] ?? null,
                    'x' => $g['x'],
                    'y' => $g['y'],
                ]
            );
        }
    }
}
