<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_admin_seeder_creates_an_account_with_admin_role(): void
    {
        $this->seed(AdminUserSeeder::class);

        $admin = User::query()->where('email', 'admin@fitplanner.nl')->firstOrFail();

        $this->assertTrue($admin->is_admin);
        $this->assertTrue(Hash::check('FitPlanner2026!', $admin->password));
    }

    public function test_the_seeded_admin_can_log_in(): void
    {
        $this->seed(AdminUserSeeder::class);
        $admin = User::query()->where('email', 'admin@fitplanner.nl')->firstOrFail();

        $response = $this->post(route('login.store'), [
            'email' => 'admin@fitplanner.nl',
            'password' => 'FitPlanner2026!',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_an_admin_can_open_the_admin_overview(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->get(route('admin.index'));

        $response->assertOk();
        $response->assertSee('FitPlanner beheer');
    }

    public function test_a_regular_user_cannot_open_the_admin_overview(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($user)->get(route('admin.index'));

        $response->assertForbidden();
    }

    public function test_a_guest_is_redirected_to_login(): void
    {
        $response = $this->get(route('admin.index'));

        $response->assertRedirect(route('login'));
    }
}
