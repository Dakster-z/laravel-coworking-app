<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EquipmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_equipment_list()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $equipment = Equipment::create(['name' => 'Projector']);

        $response = $this->actingAs($admin)->get(route('equipments.index'));

        $response->assertStatus(200);
        $response->assertSee('Projector');
    }

    public function test_member_cannot_view_equipment_list()
    {
        $member = User::factory()->create(['role' => 'member']);
        $equipment = Equipment::create(['name' => 'Projector']);

        $response = $this->actingAs($member)->get(route('equipments.index'));

        $response->assertStatus(403);
    }

    public function test_admin_can_create_equipment()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('equipments.store'), [
            'name' => 'Whiteboard',
            'icon' => 'board-icon',
        ]);

        $response->assertRedirect(route('equipments.index'));
        $this->assertDatabaseHas('equipments', ['name' => 'Whiteboard']);
    }

    public function test_admin_can_update_equipment()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $equipment = Equipment::create(['name' => 'Projector']);

        $response = $this->actingAs($admin)->put(route('equipments.update', $equipment), [
            'name' => 'HD Projector',
        ]);

        $response->assertRedirect(route('equipments.index'));
        $this->assertDatabaseHas('equipments', ['name' => 'HD Projector']);
    }

    public function test_admin_can_delete_equipment()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $equipment = Equipment::create(['name' => 'Projector']);

        $response = $this->actingAs($admin)->delete(route('equipments.destroy', $equipment));

        $response->assertRedirect(route('equipments.index'));
        $this->assertDatabaseMissing('equipments', ['id' => $equipment->id]);
    }
}
