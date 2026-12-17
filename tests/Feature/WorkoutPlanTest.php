<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WorkoutPlan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkoutPlanTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_the_registration_homescreen(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Maak een gratis account');
        $response->assertSee('Account aanmaken');
    }

    public function test_home_page_displays_only_the_authenticated_users_plans(): void
    {
        $user = User::factory()->create();
        $plan = WorkoutPlan::factory()->for($user)->create([
            'name' => 'Kracht Basis',
            'goal' => 'Kracht opbouwen',
        ]);
        WorkoutPlan::factory()->create([
            'name' => 'Plan van iemand anders',
            'goal' => 'Afvallen',
        ]);

        $response = $this->actingAs($user)->get(route('home'));

        $response->assertOk();
        $response->assertSee('Kracht Basis');
        $response->assertSee('Kracht opbouwen');
        $response->assertDontSee('Plan van iemand anders');
    }

    public function test_a_user_can_create_a_workout_plan_with_exercises(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('workout-plans.store'), [
            'name' => 'Push Pull Legs',
            'goal' => 'Spiermassa',
            'level' => 'intermediate',
            'days_per_week' => 4,
            'duration_minutes' => 60,
            'notes' => 'Focus op progressieve overload.',
            'exercises' => [
                [
                    'name' => 'Bench Press',
                    'day' => 'Dag 1',
                    'sets' => 4,
                    'reps' => '6-8',
                    'rest_seconds' => 120,
                ],
                [
                    'name' => 'Pull Up',
                    'day' => 'Dag 2',
                    'sets' => 3,
                    'reps' => '8-10',
                    'rest_seconds' => 90,
                ],
            ],
        ]);

        $plan = WorkoutPlan::query()->where('name', 'Push Pull Legs')->firstOrFail();

        $response->assertRedirect(route('workout-plans.show', $plan));
        $this->assertDatabaseHas('workout_plans', [
            'id' => $plan->id,
            'user_id' => $user->id,
            'name' => 'Push Pull Legs',
            'goal' => 'Spiermassa',
            'level' => 'intermediate',
            'days_per_week' => 4,
        ]);
        $this->assertDatabaseHas('workout_exercises', [
            'workout_plan_id' => $plan->id,
            'name' => 'Bench Press',
            'sets' => 4,
            'reps' => '6-8',
            'sort_order' => 0,
        ]);
        $this->assertDatabaseHas('workout_exercises', [
            'workout_plan_id' => $plan->id,
            'name' => 'Pull Up',
            'sort_order' => 1,
        ]);
    }

    public function test_a_workout_plan_requires_at_least_one_exercise(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->from(route('workout-plans.create'))
            ->post(route('workout-plans.store'), [
                'name' => 'Leeg plan',
                'goal' => 'Conditie',
                'level' => 'beginner',
                'days_per_week' => 2,
                'duration_minutes' => 30,
                'notes' => null,
                'exercises' => [],
            ]);

        $response->assertRedirect(route('workout-plans.create'));
        $response->assertSessionHasErrors(['exercises']);
        $this->assertDatabaseCount('workout_plans', 0);
    }

    public function test_a_user_cannot_view_another_users_workout_plan(): void
    {
        $user = User::factory()->create();
        $plan = WorkoutPlan::factory()->create();

        $response = $this->actingAs($user)->get(route('workout-plans.show', $plan));

        $response->assertForbidden();
    }

    public function test_a_guest_is_redirected_to_login(): void
    {
        $response = $this->get(route('workout-plans.create'));

        $response->assertRedirect(route('login'));
    }
}
