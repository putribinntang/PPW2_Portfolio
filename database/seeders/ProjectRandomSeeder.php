<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Support\Str;

class ProjectRandomSeeder extends Seeder
{
    public function run(): void
    {
        $topics = [
            'Website Portfolio',
            'E-Commerce Website',
            'UI UX Design',
            'Laravel Application',
            'Mobile Application',
            'Information System',
            'Database Management',
            'Petshop Website',
            'Booking System',
            'Landing Page',
            'Dashboard Admin',
            'Online Store',
            'Educational Website',
            'Management System',
            'Travel Website',
        ];

        $statuses = ['draft', 'published'];

        $technologies = Technology::all();

        for ($i = 1; $i <= 25; $i++) {
            $project = Project::create([
                'title' => $topics[array_rand($topics)]
                    . ' #' . Str::upper(Str::random(6)),
                'description' => 'Project contoh nomor '
                    . $i . ' untuk latihan Seeder dan Pagination.',
                'project_date' => now()
                    ->subDays(rand(1, 180))
                    ->toDateString(),
                'status' => $statuses[array_rand($statuses)],
            ]);

            // Menghubungkan project dengan 2-4 teknologi secara acak
            $randomTechnologies = $technologies
                ->random(rand(2, min(4, $technologies->count())))
                ->pluck('id')
                ->toArray();

            $project->technologies()->sync($randomTechnologies);
        }
    }
}