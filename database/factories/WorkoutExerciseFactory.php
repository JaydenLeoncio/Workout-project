<?php

namespace Database\Factories;

use App\Models\WorkoutExercise;
use App\Models\WorkoutPlan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WorkoutExercise>
 */
class WorkoutExerciseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'workout_plan_id' => WorkoutPlan::factory(),
            'name' => fake()->randomElement(['Squat', 'Bench Press', 'Deadlift', 'Row', 'Plank', 'Lunges']),
            'day' => fake()->randomElement(['Dag 1', 'Dag 2', 'Dag 3']),
            'sets' => fake()->numberBetween(2, 5),
            'reps' => fake()->randomElement(['6-8', '8-10', '10-12', '12-15']),
            'rest_seconds' => fake()->randomElement([45, 60, 90, 120]),
            'sort_order' => 0,
        ];
    }
}
