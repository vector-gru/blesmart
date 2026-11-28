<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    // ── Login ─────────────────────────────────────────────────────────────

    public function test_login_page_loads(): void
    {
        $this->get(route('login'))->assertOk()->assertViewIs('auth.login');
    }

    public function test_authenticated_user_is_redirected_away_from_login(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('login'))->assertRedirect(route('home'));
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create(['username' => 'testuser', 'password' => 'password123']);

        $this->post(route('login.submit'), [
            'username' => 'testuser',
            'password' => 'password123',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_fails_with_wrong_password(): void
    {
        User::factory()->create(['username' => 'testuser', 'password' => 'correctpass']);

        $this->post(route('login.submit'), [
            'username' => 'testuser',
            'password' => 'wrongpass',
        ])->assertRedirect()->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_login_fails_with_nonexistent_user(): void
    {
        $this->post(route('login.submit'), [
            'username' => 'nobody',
            'password' => 'password',
        ])->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_login_requires_username(): void
    {
        $this->post(route('login.submit'), ['password' => 'password'])
            ->assertSessionHasErrors('username');
    }

    public function test_login_requires_password(): void
    {
        $this->post(route('login.submit'), ['username' => 'testuser'])
            ->assertSessionHasErrors('password');
    }

    // ── Register ──────────────────────────────────────────────────────────

    public function test_register_page_loads(): void
    {
        $this->get(route('register'))->assertOk()->assertViewIs('auth.register');
    }

    public function test_user_can_register_with_valid_data(): void
    {
        $this->post(route('register.submit'), [
            'username'              => 'newuser',
            'email'                 => 'new@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
            'phone_number'          => '+237678509520',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['username' => 'newuser', 'email' => 'new@example.com']);
    }

    public function test_register_fails_with_duplicate_username(): void
    {
        User::factory()->create(['username' => 'taken']);

        $this->post(route('register.submit'), [
            'username'              => 'taken',
            'email'                 => 'unique@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
            'phone_number'          => '+237678509520',
        ])->assertSessionHasErrors('username');
    }

    public function test_register_fails_when_passwords_dont_match(): void
    {
        $this->post(route('register.submit'), [
            'username'              => 'newuser',
            'email'                 => 'new@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'different',
            'phone_number'          => '+237678509520',
        ])->assertSessionHasErrors('password');
    }

    public function test_register_requires_phone_number(): void
    {
        $this->post(route('register.submit'), [
            'username'              => 'newuser',
            'email'                 => 'new@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionHasErrors('phone_number');
    }

    // ── Logout ────────────────────────────────────────────────────────────

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest();
    }

    public function test_logout_requires_post_method(): void
    {
        $this->get(route('logout'))->assertStatus(405);
    }
}
