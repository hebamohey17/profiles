<?php

namespace Database\Factories;

use App\Models\GalleryImage;
use App\Models\Resume;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\GalleryImage>
 */
class GalleryImageFactory extends Factory
{
    protected $model = GalleryImage::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $width = fake()->numberBetween(400, 1200);
        $height = fake()->numberBetween(300, 800);
        $seed = fake()->unique()->numberBetween(1, 10000);

        return [
            'resume_id' => Resume::factory(),
            'image_path' => "https://picsum.photos/seed/{$seed}/{$width}/{$height}",
            'title' => fake()->optional(0.8)->sentence(3),
            'description' => fake()->optional(0.5)->paragraph(),
            'position' => 0,
        ];
    }
}
