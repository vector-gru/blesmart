<?php

namespace Tests\Unit\Models;

use App\Models\User;
use Tests\TestCase;

class UserModelTest extends TestCase
{
    public function test_full_name_combines_first_and_last_name(): void
    {
        $user = new User(['first_name' => 'John', 'last_name' => 'Doe', 'username' => 'johndoe']);

        $this->assertEquals('John Doe', $user->full_name);
    }

    public function test_full_name_falls_back_to_username_when_names_are_null(): void
    {
        $user = new User(['first_name' => null, 'last_name' => null, 'username' => 'johndoe']);

        $this->assertEquals('johndoe', $user->full_name);
    }

    public function test_full_name_handles_first_name_only(): void
    {
        $user = new User(['first_name' => 'John', 'last_name' => null, 'username' => 'johndoe']);

        $this->assertEquals('John', $user->full_name);
    }

    public function test_is_admin_casts_to_boolean(): void
    {
        // is_admin is not mass-assignable — set via direct property assignment
        $admin = new User();
        $admin->is_admin = 1;

        $guest = new User();
        $guest->is_admin = 0;

        $this->assertTrue($admin->is_admin);
        $this->assertFalse($guest->is_admin);
    }

    public function test_password_is_in_hidden_attributes(): void
    {
        $user = new User();

        $this->assertContains('password', $user->getHidden());
    }
}
