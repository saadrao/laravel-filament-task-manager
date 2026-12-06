<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password'),
                'role' => 'admin',
            ]
        );

        $manager = User::updateOrCreate(
            ['email' => 'manager@example.com'],
            [
                'name' => 'Manager User',
                'password' => bcrypt('password'),
                'role' => 'manager',
            ]
        );

        $member = User::updateOrCreate(
            ['email' => 'member@example.com'],
            [
                'name' => 'Member User',
                'password' => bcrypt('password'),
                'role' => 'member',
            ]
        );

        $project = Project::updateOrCreate(
            ['name' => 'Portfolio Website Launch'],
            [
                'description' => 'Build and deploy the portfolio application.',
                'status' => 'active',
                'manager_id' => $manager->id,
            ]
        );

        Task::updateOrCreate(
            ['title' => 'Set up project board and tasks'],
            [
                'project_id' => $project->id,
                'assigned_to' => $member->id,
                'description' => 'Create initial tasks and verify role permissions.',
                'status' => 'in_progress',
                'priority' => 'high',
                'due_date' => now()->addDays(5),
            ]
        );
    }
}