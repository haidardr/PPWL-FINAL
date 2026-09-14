<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projects = [
            [
                'title' => 'Website Portfolio',
                'description' => 'Website portfolio pribadi yang dirancang untuk menampilkan profil, kemampuan, serta berbagai project yang telah dibuat. Mengutamakan tampilan yang modern, responsif, dan nyaman digunakan.',
                'tech' => 'HTML · CSS · JavaScript · Laravel',
            ],
            [
                'title' => 'Web Data Management',
                'description' => 'Aplikasi web sederhana untuk mengelola data secara terstruktur. Project ini dibuat untuk memahami proses pengembangan aplikasi web serta penerapan CRUD dalam Laravel.',
                'tech' => 'Laravel · PHP · MySQL',
            ],
            [
                'title' => 'Modern Landing Page',
                'description' => 'Landing page dengan desain modern dan responsif yang berfokus pada tampilan antarmuka serta pengalaman pengguna. Dibuat untuk mengembangkan kemampuan dalam membangun website menggunakan teknologi Front-End.',
                'tech' => 'HTML · CSS · JavaScript',
            ],
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}
