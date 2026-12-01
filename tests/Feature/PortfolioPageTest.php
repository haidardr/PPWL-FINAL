<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render_and_home_shows_featured_factory_project(): void
    {
        Project::factory()->create([
            'title' => 'Project Unggulan Factory',
            'is_featured' => true,
            'status' => 'published',
        ]);

        $this->get('/')->assertOk()->assertSee('Project Unggulan Factory');
        $this->get('/about')->assertOk();
        $this->get('/education')->assertOk();
        $this->get('/contact')->assertOk();
    }

    public function test_projects_list_and_detail_open_by_slug_using_factory(): void
    {
        $project = Project::factory()->create(['title' => 'Project Terbit Uji']);

        $this->get(route('projects.index'))
            ->assertOk()
            ->assertSee('Project Terbit Uji');

        $this->get('/projects/' . $project->slug)
            ->assertOk()
            ->assertSee('Project Terbit Uji');

        $this->get('/projects/slug-yang-tidak-ada')
            ->assertNotFound();
    }
}
