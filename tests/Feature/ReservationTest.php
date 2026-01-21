<?php

namespace Tests\Feature;

use App\Models\Room;
use App\Models\User;
use App\Models\Reservation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_reservation()
    {
        $user = User::factory()->create(['role' => 'member']);
        $room = Room::factory()->create();

        $response = $this->actingAs($user)->post(route('reservations.store'), [
            'room_id' => $room->id,
            'user_id' => $user->id,
            'starts_at' => now()->addDay()->toDateTimeString(),
            'ends_at' => now()->addDay()->addHour()->toDateTimeString(),
            'notes' => 'Meeting',
        ]);

        $response->assertRedirect(route('reservations.index'));
        $this->assertDatabaseHas('reservations', [
            'room_id' => $room->id,
            'user_id' => $user->id,
        ]);
    }

    public function test_reservation_overlap_check()
    {
        $user = User::factory()->create(['role' => 'member']);
        $room = Room::factory()->create();

        $start = now()->addDay();
        $end = now()->addDay()->addHour();

        Reservation::factory()->create([
            'room_id' => $room->id,
            'starts_at' => $start,
            'ends_at' => $end,
        ]);

        $response = $this->actingAs($user)->post(route('reservations.store'), [
            'room_id' => $room->id,
            'user_id' => $user->id,
            'starts_at' => $start,
            'ends_at' => $end,
        ]);

        $response->assertSessionHasErrors('room_id');
        $this->assertCount(1, Reservation::all());
    }

    public function test_user_cannot_create_reservation_for_others()
    {
        $user1 = User::factory()->create(['role' => 'member']);
        $user2 = User::factory()->create(['role' => 'member']);
        $room = Room::factory()->create();

        $response = $this->actingAs($user1)->post(route('reservations.store'), [
            'room_id' => $room->id,
            'user_id' => $user2->id, // Trying to book for User 2
            'starts_at' => now()->addDay()->toDateTimeString(),
            'ends_at' => now()->addDay()->addHour()->toDateTimeString(),
        ]);

        // Should succeed but override user_id to user1
        $this->assertDatabaseHas('reservations', [
            'room_id' => $room->id,
            'user_id' => $user1->id,
        ]);
        $this->assertDatabaseMissing('reservations', [
            'user_id' => $user2->id,
        ]);
    }

    public function test_admin_can_create_reservation_for_others()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'member']);
        $room = Room::factory()->create();

        $response = $this->actingAs($admin)->post(route('reservations.store'), [
            'room_id' => $room->id,
            'user_id' => $user->id,
            'starts_at' => now()->addDay()->toDateTimeString(),
            'ends_at' => now()->addDay()->addHour()->toDateTimeString(),
        ]);

        $this->assertDatabaseHas('reservations', [
            'room_id' => $room->id,
            'user_id' => $user->id,
        ]);
    }
}
