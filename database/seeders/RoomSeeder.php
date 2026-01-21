<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;
use App\Models\Equipment;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        if (Room::count() === 0) {
            $rooms = Room::factory()->count(10)->create();
            $equipmentIds = Equipment::pluck('id')->all();
            foreach ($rooms as $room) {
                $attach = collect($equipmentIds)->shuffle()->take(rand(2, 5))->all();
                $room->equipments()->sync($attach);
            }
        }
    }
}
