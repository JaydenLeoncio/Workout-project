<?php

namespace Database\Factories;

use App\Models\AgendaEvent;
use App\Models\User;
use App\Models\WorkoutPlan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AgendaEvent>
 */
class AgendaEventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'workout_plan_id' => fake()->boolean(60) ? WorkoutPlan::factory() : null,
            'title' => fake()->randomElement(['Krachttraining', 'Hardlopen', 'Yoga', 'Rustdag']),
            'scheduled_at' => fake()->dateTimeBetween('now', '+1 month'),
            'duration_minutes' => fake()->randomElement([30, 45, 60, 90]),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
