<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class RoomFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->company() . ' Room',
            'capacity' => $this->faker->numberBetween(2, 30),
            'photo_url' => $this->faker->optional()->imageUrl(800, 600, 'office'),
            'description' => $this->faker->optional()->paragraph(2),
        ];
    }
}
