<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;

class ProjectTableSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = ['draft', 'published'];

        for ($i = 1; $i <= 10; $i++) {
            Project::create([
                'title' => 'Project Judul Ke-' . $i,
                'description' => 'Deskripsi untuk project judul ke-' . $i,
                'project_date' => now()->subDays($i * 5)->toDateString(),
                'status' => $statuses[$i % 2],
            ]);
        }
    }
}