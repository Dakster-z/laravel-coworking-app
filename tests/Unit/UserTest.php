<?php

namespace Tests\Unit;

use App\Models\User;
use Tests\TestCase;

class UserTest extends TestCase
{
    public function test_is_admin_returns_true_for_admin_role()
    {
        $user = new User(['role' => 'admin']);
        $this->assertTrue($user->isAdmin());
    }

    public function test_is_admin_returns_false_for_member_role()
    {
        $user = new User(['role' => 'member']);
        $this->assertFalse($user->isAdmin());
    }

    public function test_is_admin_returns_false_for_default_role()
    {
        $user = new User();
        // default role is member in migration, but model doesn't enforce it in constructor unless we rely on DB default.
        // Let's assume 'member' if not set? No, migration sets default.
        // In unit test without DB, attribute is null.
        $this->assertFalse($user->isAdmin());
    }
}
