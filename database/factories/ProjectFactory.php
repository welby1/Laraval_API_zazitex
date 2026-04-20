<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $code = strtoupper(fake()->lexify('???')); // 3 random uppercase letters

        return [
            'name' => "Project {$code}",
            'description' => fake()->words(rand(5, 10), true),
            'owner_id' => null,
        ];
    }
}
