<?php

namespace Database\Factories;

use App\Models\Education;
use App\Models\Resume;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Education>
 */
class EducationFactory extends Factory
{
    protected $model = Education::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('-10 years', '-2 years');
        $endDate = fake()->boolean(30) ? null : fake()->dateTimeBetween($startDate, 'now');

        return [
            'resume_id' => Resume::factory(),
            'institution' => fake()->randomElement([
                'Harvard University',
                'Stanford University',
                'MIT',
                'Oxford University',
                'Cambridge University',
                'University of California, Berkeley',
                fake()->company() . ' College',
            ]),
            'degree' => fake()->randomElement([
                'Bachelor of Science',
                'Bachelor of Arts',
                'Master of Science',
                'Master of Business Administration',
                'PhD',
                'Associate Degree',
            ]),
            'field_of_study' => fake()->randomElement([
                'Computer Science',
                'Business Administration',
                'Engineering',
                'Psychology',
                'Marketing',
                'Data Science',
                null,
            ]),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'description' => fake()->optional(0.7)->paragraph(),
            'position' => 0,
        ];
    }
}
