<?php

namespace Database\Seeders;

use App\Models\ListJobs;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        ListJobs::factory()->createMany([
            [
                'title' => 'Software Developer',
                'salary' => 133080,
                'job_description' => 'Creates applications and programs for computers and devices.',
            ],
            [
                'title' => 'Web Developer',
                'salary' => 95380,
                'job_description' => 'Builds websites and organizes navigation, content, and UI behavior.',
            ],
            [
                'title' => 'Front-End Developer',
                'salary' => 103303,
                'job_description' => 'Develops user-facing interfaces and interactive experiences.',
            ],
            [
                'title' => 'Back-End Developer',
                'salary' => 114957,
                'job_description' => 'Builds server-side logic, APIs, and database integrations.',
            ],
            [
                'title' => 'Data Analyst',
                'salary' => 111037,
                'job_description' => 'Analyzes datasets to produce business insights and reports.',
            ],
        ]);
    }
}
