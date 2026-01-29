<?php

namespace Database\Factories;

use App\Models\Experience;
use App\Models\Resume;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Experience>
 */
class ExperienceFactory extends Factory
{
    protected $model = Experience::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('-8 years', '-1 year');
        $endDate = fake()->boolean(35) ? null : fake()->dateTimeBetween($startDate, 'now');

        return [
            'resume_id' => Resume::factory(),
            'company' => fake()->company(),
            'job_title' => fake()->jobTitle(),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'responsibilities' => fake()->paragraphs(3, true),
            'position' => 0,
        ];
    }
}
