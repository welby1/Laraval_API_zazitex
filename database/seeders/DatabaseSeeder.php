<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Project;
use App\Models\Task;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin
        User::factory()->admin()->create(['name' => 'Admin', 'email' => 'admin@test.com']);

        // Managers
        $managers = User::factory()
            ->count(2)
            ->manager()
            ->sequence(
                ['name' => 'Manager 1', 'email' => 'manager1@test.com'],
                ['name' => 'Manager 2', 'email' => 'manager2@test.com'],
            )
            ->create();

        // Users
        $users = User::factory()->count(5)->create();

        // Projects
        $projects = Project::factory()
            ->count(2)
            ->make()
            ->values()
            ->map(function ($project, $index) use ($managers) {
                $project->owner_id = $managers[$index]->id;
                $project->save();

                return $project;
            });

        // Tasks
        foreach ($projects as $project) {
            Task::factory()
                ->count(10)
                ->create([
                    'project_id' => $project->id,
                    'assigned_to' => fn () => $users->random()->id,
                ]);
        }
        
    }
}
