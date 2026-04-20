<?php

namespace Database\Factories;

use App\Models\Task;
use App\Models\Project;
use App\Models\User;
use App\Enums\TaskStatus;
use App\Enums\TaskPriority;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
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
        $number = fake()->numberBetween(10000, 99999);
        $words = fake()->words(4, true);

        return [
            'project_id' => Project::factory(),
            'assigned_to' => User::factory(),

            'title' => "Task {$number}",
            'description' => "Task {$number} {$words}",

            'status' => fake()->randomElement([
                TaskStatus::TODO->value,
                TaskStatus::IN_PROGRESS->value,
                TaskStatus::DONE->value,
            ]),
            'priority' => fake()->randomElement([
                TaskPriority::LOW->value,
                TaskPriority::MEDIUM->value,
                TaskPriority::HIGH->value,
            ]),

            'due_date' => fake()->dateTimeBetween('now', '+1 year'),
        ];
    }
}
