<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProjectTaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get users by role
        $manager = User::where('email', 'manager@example.com')->first();
        $staff1 = User::where('email', 'staff1@example.com')->first();
        $staff2 = User::where('email', 'staff2@example.com')->first();

        // Create projects for the manager
        $project1 = Project::create([
            'name' => 'E-commerce Platform',
            'description' => 'Build a modern e-commerce platform with payment integration',
            'created_by' => $manager->id,
        ]);

        $project2 = Project::create([
            'name' => 'Mobile App Development',
            'description' => 'Develop cross-platform mobile application',
            'created_by' => $manager->id,
        ]);

        // Create tasks for project 1 - assigned to different staff
        Task::create([
            'title' => 'Design database schema',
            'description' => 'Create ERD and database design for the platform',
            'status' => 'completed',
            'project_id' => $project1->id,
            'assigned_to' => $staff1->id,
        ]);

        Task::create([
            'title' => 'Implement user authentication',
            'description' => 'Set up JWT authentication with Laravel Sanctum',
            'status' => 'in_progress',
            'project_id' => $project1->id,
            'assigned_to' => $staff1->id,
        ]);

        Task::create([
            'title' => 'Create product catalog API',
            'description' => 'Build REST API for product management',
            'status' => 'pending',
            'project_id' => $project1->id,
            'assigned_to' => $staff2->id,
        ]);

        Task::create([
            'title' => 'Integrate payment gateway',
            'description' => 'Integrate Stripe payment processing',
            'status' => 'pending',
            'project_id' => $project1->id,
            'assigned_to' => $staff2->id,
        ]);

        // Create tasks for project 2
        Task::create([
            'title' => 'Setup React Native project',
            'description' => 'Initialize React Native project with navigation',
            'status' => 'completed',
            'project_id' => $project2->id,
            'assigned_to' => $staff1->id,
        ]);

        Task::create([
            'title' => 'Design UI components',
            'description' => 'Create reusable UI components library',
            'status' => 'in_progress',
            'project_id' => $project2->id,
            'assigned_to' => $staff2->id,
        ]);

        Task::create([
            'title' => 'Implement offline sync',
            'description' => 'Add offline data synchronization capability',
            'status' => 'pending',
            'project_id' => $project2->id,
            'assigned_to' => $staff1->id,
        ]);
    }
}
