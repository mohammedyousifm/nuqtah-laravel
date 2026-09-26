<?php

namespace Database\Factories;

use App\Models\PortfolioProject;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<PortfolioProject> */
class PortfolioProjectFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'slug' => Str::slug($name),
            'name_ar' => $name,
            'name_en' => Str::title($name),
            'short_ar' => fake()->sentence(),
            'short_en' => fake()->sentence(),
            'description_ar' => fake()->paragraph(),
            'technologies' => ['Laravel'],
            'is_published' => true,
            'published_at' => now()->subDay(),
        ];
    }

    public function unpublished(): static
    {
        return $this->state(['is_published' => false]);
    }
}
