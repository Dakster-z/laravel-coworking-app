<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class EquipmentFactory extends Factory
{
    public function definition(): array
    {
        $names = ['Projecteur', 'Tableau blanc', 'Wi-Fi haut débit', 'Climatisation', 'TV', 'Conférence audio', 'Imprimante'];
        return [
            'name' => $this->faker->unique()->randomElement($names),
            'icon' => $this->faker->optional()->randomElement(['projector', 'whiteboard', 'wifi', 'ac', 'tv', 'audio', 'printer']),
        ];
    }
}
