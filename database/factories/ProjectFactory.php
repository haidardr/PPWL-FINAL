<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'category_id' => Category::factory(),
            'short_description' => fake()->sentence(),
            'description' => fake()->paragraphs(2, true),
            'tech' => 'Laravel · PHP',
            'author' => fake()->name(),
            'price' => fake()->numberBetween(10, 60) * 100000,
            'status' => 'published',
            'project_date' => fake()->date(),
            'is_featured' => false,
        ];
    }
}
