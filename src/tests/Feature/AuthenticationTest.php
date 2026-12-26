<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_page_is_available_to_guests(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('name="name"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="password_confirmation"', false)
            ->assertSee('id="confirm-screen"', false)
            ->assertSee('data-i18n="continueButton"', false);
    }

    public function test_user_can_register_and_is_logged_in(): void
    {
        $this->post(route('register'), [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('todos.index'))
            ->assertSessionHas('welcome', 'Test User');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        $this->get(route('todos.index'))
            ->assertOk()
            ->assertSee('id="welcome-toast"', false)
            ->assertSee('ようこそ、Test Userさん！');
        $this->assertTrue(Hash::check(
            'password123',
            User::where('email', 'test@example.com')->firstOrFail()->password
        ));
    }

    public function test_registration_requires_unique_email_and_matching_password_confirmation(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);

        $this->from(route('register'))
            ->post(route('register'), [
                'name' => 'Test User',
                'email' => 'taken@example.com',
                'password' => 'password123',
                'password_confirmation' => 'different123',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors(['email', 'password']);

        $this->assertSame(1, User::count());
        $this->assertGuest();
    }

    public function test_user_can_log_in_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('password123'),
        ]);

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password123',
        ])->assertRedirect(route('todos.index'))
            ->assertSessionHas('welcome', $user->name);

        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_credentials_do_not_log_in(): void
    {
        $user = User::factory()->create();

        $this->from(route('login'))
            ->post(route('login'), [
                'email' => $user->email,
                'password' => 'incorrect-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_authenticated_user_can_log_out(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
