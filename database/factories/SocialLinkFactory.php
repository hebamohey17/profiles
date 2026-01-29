<?php

namespace Database\Factories;

use App\Models\Resume;
use App\Models\SocialLink;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SocialLink>
 */
class SocialLinkFactory extends Factory
{
    protected $model = SocialLink::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $platforms = [
            ['link' => 'https://linkedin.com/in/' . fake()->slug(2), 'logo' => 'https://cdn.simpleicons.org/linkedin/0A66C2'],
            ['link' => 'https://github.com/' . fake()->userName(), 'logo' => 'https://cdn.simpleicons.org/github/181717'],
            ['link' => 'https://twitter.com/' . fake()->userName(), 'logo' => 'https://cdn.simpleicons.org/x/000000'],
            ['link' => 'https://instagram.com/' . fake()->userName(), 'logo' => 'https://cdn.simpleicons.org/instagram/E4405F'],
        ];

        $platform = fake()->randomElement($platforms);

        return [
            'resume_id' => Resume::factory(),
            'link' => $platform['link'],
            'logo' => $platform['logo'],
            'position' => 0,
        ];
    }
}
