<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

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

        for ($i = 1; $i <= 25; $i++) {
            $title = 'Project ' . ucwords(fake()->words(2, true)) . ' #' . $i;

            Project::create([
                'title' => $title,
                'description' => fake()->paragraph(2),
                'tech' => $stacks[array_rand($stacks)],
                'author' => $authors[array_rand($authors)],
                'price' => fake()->numberBetween(10, 75) * 100000,
                'status' => $i % 5 === 0 ? 'draft' : 'published',
            ]);
        }
    }
}
