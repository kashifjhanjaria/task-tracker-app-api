<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            "user_id" => \App\Models\User::factory(),
            "category_id" => \App\Models\Category::factory(),
            "title" => $this->faker->sentence(),
            "description" => $this->faker->paragraph(),
            "is_recurring" => $this->faker->boolean(),
            "task_date" => $this->faker->dateTimeBetween('now', '+1 month'),
            "completed_at" => $this->faker->boolean() ? $this->faker->dateTimeBetween('now', '+1 month') : null,
        ];
    }
}
