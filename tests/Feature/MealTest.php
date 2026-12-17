<?php

namespace Tests\Feature;

use App\Models\Meal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MealTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_store_a_meal(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('meals.store'), [
            'name' => 'Kip salade',
            'type' => 'Lunch',
            'eaten_on' => '2026-12-16',
            'calories' => 550,
            'protein' => 42.5,
            'carbs' => 35.2,
            'fat' => 18.4,
            'notes' => 'Met extra groenten.',
        ]);

        $response->assertRedirect(route('meals.index'));
        $this->assertDatabaseHas('meals', [
            'user_id' => $user->id,
            'name' => 'Kip salade',
            'type' => 'Lunch',
            'eaten_on' => '2026-12-16 00:00:00',
            'calories' => 550,
        ]);
    }

    public function test_meal_validation_rejects_an_invalid_type(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->from(route('meals.create'))
            ->post(route('meals.store'), [
                'name' => 'Onbekend',
                'type' => 'Tussendoor',
                'eaten_on' => '2026-12-16',
            ]);

        $response->assertRedirect(route('meals.create'));
        $response->assertSessionHasErrors(['type']);
        $this->assertDatabaseCount('meals', 0);
    }

    public function test_the_meal_overview_shows_only_the_authenticated_users_meals(): void
    {
        $user = User::factory()->create();
        Meal::factory()->for($user)->create(['name' => 'Mijn ontbijt']);
        Meal::factory()->create(['name' => 'Ontbijt van iemand anders']);

        $response = $this->actingAs($user)->get(route('meals.index'));

        $response->assertOk();
        $response->assertSee('Mijn ontbijt');
        $response->assertDontSee('Ontbijt van iemand anders');
    }

    public function test_a_user_cannot_view_another_users_meal(): void
    {
        $user = User::factory()->create();
        $meal = Meal::factory()->create();

        $response = $this->actingAs($user)->get(route('meals.show', $meal));

        $response->assertForbidden();
    }

    public function test_a_guest_cannot_open_the_meal_overview(): void
    {
        $response = $this->get(route('meals.index'));

        $response->assertRedirect(route('login'));
    }
}
