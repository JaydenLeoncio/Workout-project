<?php

namespace Tests\Feature;

use App\Models\AgendaEvent;
use App\Models\User;
use App\Models\WorkoutPlan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgendaEventTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_store_an_agenda_event_linked_to_their_plan(): void
    {
        $user = User::factory()->create();
        $plan = WorkoutPlan::factory()->for($user)->create();

        $response = $this->actingAs($user)->post(route('agenda-events.store'), [
            'title' => 'Krachttraining',
            'scheduled_at' => '2026-12-20 10:00:00',
            'duration_minutes' => 60,
            'notes' => 'Focus op benen.',
            'workout_plan_id' => $plan->id,
        ]);

        $response->assertRedirect(route('agenda-events.index'));
        $this->assertDatabaseHas('agenda_events', [
            'user_id' => $user->id,
            'workout_plan_id' => $plan->id,
            'title' => 'Krachttraining',
            'scheduled_at' => '2026-12-20 10:00:00',
        ]);
    }

    public function test_an_agenda_event_cannot_link_to_another_users_plan(): void
    {
        $user = User::factory()->create();
        $plan = WorkoutPlan::factory()->create();

        $response = $this->actingAs($user)
            ->from(route('agenda-events.create'))
            ->post(route('agenda-events.store'), [
                'title' => 'Krachttraining',
                'scheduled_at' => '2026-12-20 10:00:00',
                'workout_plan_id' => $plan->id,
            ]);

        $response->assertRedirect(route('agenda-events.create'));
        $response->assertSessionHasErrors(['workout_plan_id']);
        $this->assertDatabaseCount('agenda_events', 0);
    }

    public function test_the_agenda_shows_only_the_authenticated_users_events(): void
    {
        $user = User::factory()->create();
        AgendaEvent::factory()->for($user)->create(['title' => 'Mijn training']);
        AgendaEvent::factory()->create(['title' => 'Training van iemand anders']);

        $response = $this->actingAs($user)->get(route('agenda-events.index'));

        $response->assertOk();
        $response->assertSee('Mijn training');
        $response->assertDontSee('Training van iemand anders');
    }

    public function test_a_user_cannot_view_another_users_agenda_event(): void
    {
        $user = User::factory()->create();
        $agendaEvent = AgendaEvent::factory()->create();

        $response = $this->actingAs($user)->get(route('agenda-events.show', $agendaEvent));

        $response->assertForbidden();
    }

    public function test_a_guest_cannot_open_the_agenda(): void
    {
        $response = $this->get(route('agenda-events.index'));

        $response->assertRedirect(route('login'));
    }
}
