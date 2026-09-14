<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectTest extends TestCase
{
    use RefreshDatabase;

    public function test_portfolio_pages_return_ok(): void
    {
        $this->get(route('home'))->assertOk();
        $this->get(route('about'))->assertOk();
        $this->get(route('education'))->assertOk();
        $this->get(route('projects.index'))->assertOk();
        $this->get(route('projects.create'))->assertOk();
    }

    public function test_projects_index_and_show_display_project(): void
    {
        $project = Project::create([
            'title' => 'Website Portfolio',
            'description' => 'Deskripsi project portfolio.',
            'tech' => 'Laravel · PHP',
        ]);

        $this->get(route('projects.index'))
            ->assertOk()
            ->assertSee('Website Portfolio');

        $this->get(route('projects.show', $project->id))
            ->assertOk()
            ->assertSee('Website Portfolio')
            ->assertSee('Deskripsi project portfolio.');
    }

    public function test_store_creates_project_and_redirects(): void
    {
        $response = $this->post(route('projects.store'), [
            'title' => 'Project Baru',
            'description' => 'Deskripsi project baru.',
            'tech' => 'Laravel',
        ]);

        $response->assertRedirect(route('projects.index'));
        $this->assertDatabaseHas('projects', [
            'title' => 'Project Baru',
        ]);
    }

    public function test_store_validates_required_fields(): void
    {
        $response = $this->post(route('projects.store'), []);

        $response->assertSessionHasErrors(['title', 'description']);
    }
}
