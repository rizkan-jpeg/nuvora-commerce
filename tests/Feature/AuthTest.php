<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_visitor_can_register_as_a_customer(): void
    {
        $this->post('/register', [
            'name' => 'Test Buyer',
            'email' => 'Buyer@Example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect(route('home'));

        $user = User::firstWhere('email', 'buyer@example.com');
        $this->assertNotNull($user, 'Email should be stored in lowercase.');
        $this->assertSame('customer', $user->role);
        $this->assertAuthenticatedAs($user);
    }

    public function test_registration_cannot_grant_the_admin_role(): void
    {
        $this->post('/register', [
            'name' => 'Sneaky', 'email' => 'sneaky@example.com', 'role' => 'admin',
            'password' => 'secret123', 'password_confirmation' => 'secret123',
        ]);

        $this->assertSame('customer', User::firstWhere('email', 'sneaky@example.com')->role);
    }

    public function test_registration_validates_input(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);

        $this->post('/register', [
            'name' => '', 'email' => 'taken@example.com', 'password' => 'short', 'password_confirmation' => 'different',
        ])->assertSessionHasErrors(['name', 'email', 'password']);

        $this->assertGuest();
    }

    public function test_a_user_can_sign_in_and_out(): void
    {
        $user = User::factory()->create(['email' => 'me@example.com']);

        $this->post('/login', ['email' => 'me@example.com', 'password' => 'password'])
            ->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_admins_land_on_the_dashboard_after_sign_in(): void
    {
        User::factory()->admin()->create(['email' => 'boss@example.com']);

        $this->post('/login', ['email' => 'boss@example.com', 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_wrong_password_is_rejected_and_rate_limited(): void
    {
        User::factory()->create(['email' => 'me@example.com']);

        foreach (range(1, 5) as $attempt) {
            $this->post('/login', ['email' => 'me@example.com', 'password' => 'wrong'])
                ->assertSessionHasErrors(['email' => 'These credentials do not match our records.']);
        }

        $this->post('/login', ['email' => 'me@example.com', 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
