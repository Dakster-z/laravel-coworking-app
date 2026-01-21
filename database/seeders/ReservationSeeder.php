<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Reservation;
use App\Models\User;
use App\Models\Room;

class ReservationSeeder extends Seeder
{
    public function run(): void
    {
        if (Reservation::count() === 0) {
            $users = User::where('role', 'member')->pluck('id')->all();
            $rooms = Room::pluck('id')->all();
            if (!empty($users) && !empty($rooms)) {
                Reservation::factory()->count(30)->make()->each(function ($r) use ($users, $rooms) {
                    $r->user_id = collect($users)->random();
                    $r->room_id = collect($rooms)->random();
                    $r->save();
                });
            }
        }
    }
}
