<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Equipment;

class EquipmentSeeder extends Seeder
{
    public function run(): void
    {
        $names = ['Projecteur', 'Tableau blanc', 'Wi-Fi haut débit', 'Climatisation', 'TV', 'Conférence audio', 'Imprimante'];
        foreach ($names as $i => $name) {
            Equipment::firstOrCreate(['name' => $name], ['icon' => ['projector','whiteboard','wifi','ac','tv','audio','printer'][$i] ?? null]);
        }
    }
}
