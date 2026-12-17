<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_visitor_can_create_an_account_and_is_logged_in(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Jayden',
            'email' => 'jayden@example.com',
            'password' => 'wachtwoord123',
            'password_confirmation' => 'wachtwoord123',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertDatabaseHas('users', ['email' => 'jayden@example.com']);
        $this->assertAuthenticated();
    }

    public function test_registration_requires_a_unique_email_and_matching_password(): void
    {
        User::factory()->create(['email' => 'bestaand@example.com']);

        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Jayden',
            'email' => 'bestaand@example.com',
            'password' => 'wachtwoord123',
            'password_confirmation' => 'anderwachtwoord',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors(['email', 'password']);
        $this->assertGuest();
    }

    public function test_a_user_can_log_in_and_log_out(): void
    {
        $user = User::factory()->create([
            'email' => 'jayden@example.com',
            'password' => 'wachtwoord123',
        ]);

        $loginResponse = $this->post(route('login.store'), [
            'email' => 'jayden@example.com',
            'password' => 'wachtwoord123',
        ]);

        $loginResponse->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);

        $logoutResponse = $this->post(route('logout'));

        $logoutResponse->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        User::factory()->create([
            'email' => 'jayden@example.com',
            'password' => 'wachtwoord123',
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'jayden@example.com',
            'password' => 'verkeerd',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors(['email']);
        $this->assertGuest();
    }
}
