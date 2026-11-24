<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Technology;

class TechnologySeeder extends Seeder
{
    public function run(): void
    {
        $technologies = [
            'Laravel',
            'PHP',
            'MySQL',
            'JavaScript',
            'Bootstrap',
            'HTML',
            'CSS',
            'Java',
            'Kotlin',
            'Figma',
            'React',
            'Python',
        ];

        foreach ($technologies as $technology) {
            Technology::updateOrCreate(
                ['name' => $technology]
            );
        }
    }
}