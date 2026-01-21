<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

use App\Models\User;
use App\Models\Room;

class ReservationFactory extends Factory
{
    public function definition(): array
    {
        $start = Carbon::instance($this->faker->dateTimeBetween('-2 days', '+5 days'))->setMinutes(0);
        $end = (clone $start)->addHours($this->faker->numberBetween(1, 4));
        return [
            'user_id' => User::factory(),
            'room_id' => Room::factory(),
            'starts_at' => $start,
            'ends_at' => $end,
            'status' => $this->faker->randomElement(['pending', 'confirmed', 'canceled']),
            'notes' => $this->faker->optional()->sentence(),
        ];
    }
}
