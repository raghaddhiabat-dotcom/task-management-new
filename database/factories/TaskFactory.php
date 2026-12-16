<?php

namespace Database\Factories;

use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    protected $model = Task::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(5),
            'description' => fake()->paragraph(),
            'priority' => fake()->randomElement([
                'urgent',
                'high',
                'medium',
                'low',
            ]),
            'status' => fake()->randomElement([
                'pending',
                'in_progress',
                'completed',
                'cancelled',
            ]),
            'due_date' => fake()->dateTimeBetween('now', '+2 months'),
            'completed_at' => null,
        ];
    }
}
