<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Service> */
class ServiceFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->words(3, true);

        return [
            'slug' => Str::slug($title),
            'icon' => 'monitor',
            'title_ar' => $title,
            'title_en' => Str::title($title),
            'short_ar' => fake()->sentence(),
            'short_en' => fake()->sentence(),
            'description_ar' => fake()->paragraphs(2, true),
            'description_en' => fake()->paragraphs(2, true),
            'is_published' => true,
        ];
    }

    public function unpublished(): static
    {
        return $this->state(['is_published' => false]);
    }
}
