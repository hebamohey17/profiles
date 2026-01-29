<?php

namespace Database\Seeders;

use App\Models\Section;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sections = [
            [
                'type' => 'education',
                'title' => 'Education',
            ],
            [
                'type' => 'experience',
                'title' => 'Experience',
            ],
            [
                'type' => 'gallery',
                'title' => 'Gallery',
            ],
            [
                'type' => 'social_media',
                'title' => 'Social Media',
            ],
        ];

        foreach ($sections as $section) {
            Section::updateOrCreate(
                ['type' => $section['type']],
                ['title' => $section['title']]
            );
        }
    }
}
