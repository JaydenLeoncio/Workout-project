<?php

namespace Database\Factories;

use App\Models\Meal;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Meal>
 */
class MealFactory extends Factory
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
            'name' => fake()->randomElement(['Havermout met bessen', 'Kip salade', 'Zalm met rijst', 'Griekse yoghurt']),
            'type' => fake()->randomElement(['Ontbijt', 'Lunch', 'Diner', 'Snack']),
            'eaten_on' => fake()->dateTimeBetween('-1 month', 'now'),
            'calories' => fake()->numberBetween(200, 900),
            'protein' => fake()->randomFloat(1, 10, 60),
            'carbs' => fake()->randomFloat(1, 20, 100),
            'fat' => fake()->randomFloat(1, 5, 35),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
