<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\WorkoutPlan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WorkoutPlan>
 */
class WorkoutPlanFactory extends Factory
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
            'name' => fake()->randomElement(['Full Body Starter', 'Upper/Lower Split', 'Kracht & Core', 'Conditie Boost']),
            'goal' => fake()->randomElement(['Kracht opbouwen', 'Spiermassa', 'Conditie verbeteren', 'Afvallen']),
            'level' => fake()->randomElement(['beginner', 'intermediate', 'advanced']),
            'days_per_week' => fake()->numberBetween(2, 5),
            'duration_minutes' => fake()->randomElement([30, 45, 60, 75]),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
