<?php

namespace Database\Seeders;

use App\Models\Message;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the demo owner, a non-owner test account, and starter content.
     */
    public function run(): void
    {
        // The one portfolio owner (change these in .env before seeding).
        User::updateOrCreate(
            ['email' => env('OWNER_EMAIL', 'owner@portfolio.test')],
            [
                'name' => env('OWNER_NAME', 'Jade Ruby L. Tito'),
                'password' => Hash::make(env('OWNER_PASSWORD', 'password')),
                'email_verified_at' => now(),
                'is_owner' => true,
            ],
        );

        // A regular signed-in user, used to check that non-owners are denied.
        User::updateOrCreate(
            ['email' => 'visitor@portfolio.test'],
            [
                'name' => 'Test Visitor',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_owner' => false,
            ],
        );

        if (Project::count() === 0) {
            $projects = [
                [
                    'title' => 'TaskMaster: To-Do List Application',
                    'description' => 'A simple and efficient web application to manage daily tasks and stay organized.',
                    'category' => 'JavaScript',
                    'project_url' => '/images/todolist.png',
                    'image_url' => '/images/todolist.png',
                ],
                [
                    'title' => 'Quizaro: Quiz Application',
                    'description' => 'An interactive web application designed to test programming knowledge.',
                    'category' => 'JavaScript',
                    'project_url' => '/images/quiz-app.png',
                    'image_url' => '/images/quiz-app.png',
                ],
                [
                    'title' => 'Personal Portfolio',
                    'description' => 'A responsive home for my introduction, skills, and work, built while learning the fundamentals of the web.',
                    'category' => 'HTML & CSS',
                    'project_url' => 'https://github.com/Emmykyce1234/personal-portfolio',
                    'image_url' => '/images/personal_portfolio-project.png',
                ],
            ];

            // Created oldest-first so the newest appears first on the portfolio.
            foreach (array_reverse($projects) as $i => $project) {
                Project::create($project)->forceFill([
                    'created_at' => now()->subMinutes(10 - $i),
                    'updated_at' => now()->subMinutes(10 - $i),
                ])->save();
            }
        }

        if (Message::count() === 0) {
            Message::create([
                'name' => 'Sample Visitor',
                'email' => 'sample@example.com',
                'subject' => 'Hello!',
                'message' => 'Nice portfolio! This is a sample message so the inbox is not empty.',
            ]);
        }
    }
}
