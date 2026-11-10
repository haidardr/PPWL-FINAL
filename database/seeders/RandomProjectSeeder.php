<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RandomProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $authors = ['Haidar Daffa', 'Raka Pratama', 'Nadia Putri', 'Bima Sakti', 'Salsa Aulia'];
        $stacks = [
            'Laravel · PHP · MySQL',
            'Laravel · Blade · Tailwind',
            'HTML · CSS · JavaScript',
            'Laravel · Vite · SQLite',
            'PHP · Laravel · PostgreSQL',
        ];

        $categories = Category::pluck('id');
        $technologies = Technology::pluck('id');

        for ($i = 1; $i <= 25; $i++) {
            $title = 'Project ' . ucwords(fake()->words(2, true)) . ' #' . $i;
            $description = fake()->paragraph(2);

            $created = Project::create([
                'title' => $title,
                'slug' => Str::slug($title),
                'category_id' => $categories->isNotEmpty() ? $categories->random() : null,
                'short_description' => str($description)->limit(90)->toString(),
                'description' => $description,
                'tech' => $stacks[array_rand($stacks)],
                'author' => $authors[array_rand($authors)],
                'price' => fake()->numberBetween(10, 75) * 100000,
                'status' => $i % 5 === 0 ? 'draft' : 'published',
                'project_date' => now()->subDays($i * 3)->toDateString(),
                'is_featured' => $i <= 2,
            ]);

            if ($technologies->isNotEmpty()) {
                $created->technologies()->sync($technologies->random(min(2, $technologies->count()))->all());
            }
        }
    }
}
