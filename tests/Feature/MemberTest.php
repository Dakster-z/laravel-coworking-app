<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_members_list()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $member = User::factory()->create(['role' => 'member', 'name' => 'John Doe']);

        $response = $this->actingAs($admin)->get(route('members.index'));

        $response->assertStatus(200);
        $response->assertSee('John Doe');
    }

    public function test_member_cannot_view_members_list()
    {
        $member = User::factory()->create(['role' => 'member']);

        $response = $this->actingAs($member)->get(route('members.index'));

        $response->assertStatus(403);
    }

    public function test_admin_can_create_member()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('members.store'), [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect(route('members.index'));
        $this->assertDatabaseHas('users', ['email' => 'jane@example.com', 'role' => 'member']);
    }

    public function test_admin_can_update_member()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $member = User::factory()->create(['role' => 'member', 'name' => 'Old Name']);

        $response = $this->actingAs($admin)->put(route('members.update', $member), [
            'name' => 'New Name',
            'email' => $member->email,
        ]);

        $response->assertRedirect(route('members.index'));
        $this->assertDatabaseHas('users', ['id' => $member->id, 'name' => 'New Name']);
    }

    public function test_admin_can_delete_member()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $member = User::factory()->create(['role' => 'member']);

        $response = $this->actingAs($admin)->delete(route('members.destroy', $member));

        $response->assertRedirect(route('members.index'));
        $this->assertDatabaseMissing('users', ['id' => $member->id]);
    }
}
