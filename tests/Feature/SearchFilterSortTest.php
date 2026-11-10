<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchFilterSortTest extends TestCase
{
    use RefreshDatabase;

    protected function actingAsAdmin(): self
    {
        return $this->actingAs(User::factory()->create(['role' => 'admin']));
    }

    public function test_category_technology_filters_and_sorting_work(): void
    {
        $web = Category::create(['name' => 'Web Application', 'slug' => 'web-application']);
        $mobile = Category::create(['name' => 'Mobile App', 'slug' => 'mobile-app']);

        $laravel = Technology::create(['name' => 'Laravel', 'slug' => 'laravel']);
        $flutter = Technology::create(['name' => 'Flutter', 'slug' => 'flutter']);

        $p1 = Project::create([
            'title' => 'Beta Laravel Portal',
            'category_id' => $web->id,
            'short_description' => 'Ringkasan portal web kampus.',
            'description' => 'Deskripsi lengkap portal web kampus.',
            'author' => 'Haidar Daffa',
            'price' => 2000000,
            'status' => 'published',
            'project_date' => '2026-09-01',
        ]);
        $p1->technologies()->sync([$laravel->id]);

        $p2 = Project::create([
            'title' => 'Alpha Mobile App',
            'category_id' => $mobile->id,
            'short_description' => 'Aplikasi mobile attendance.',
            'description' => 'Deskripsi lengkap aplikasi mobile.',
            'author' => 'Raka Pratama',
            'price' => 3000000,
            'status' => 'published',
            'project_date' => '2026-10-15',
        ]);
        $p2->technologies()->sync([$flutter->id]);

        $this->actingAsAdmin()
            ->get(route('projects.index', ['category' => 'web-application']))
            ->assertOk()
            ->assertSee('1 hasil ditemukan')
            ->assertViewHas('projects', fn ($p) => $p->count() === 1 && $p->first()->id === $p1->id);

        $this->actingAsAdmin()
            ->get(route('projects.index', ['technology' => 'flutter']))
            ->assertOk()
            ->assertSee('1 hasil ditemukan')
            ->assertViewHas('projects', fn ($p) => $p->count() === 1 && $p->first()->id === $p2->id);

        $this->actingAsAdmin()
            ->get(route('projects.index', ['sort' => 'az']))
            ->assertOk()
            ->assertViewHas('projects', fn ($p) => $p->first()->title === 'Alpha Mobile App');

        $this->actingAsAdmin()
            ->get(route('projects.index', ['sort' => 'tanggal']))
            ->assertOk()
            ->assertViewHas('projects', fn ($p) => $p->first()->id === $p2->id);
    }

    public function test_slug_route_binding_and_draft_visibility(): void
    {
        $published = Project::create([
            'title' => 'Laravel Blog',
            'description' => 'Blog pribadi dengan Laravel dan Eloquent.',
            'author' => 'Haidar Daffa',
            'price' => 1500000,
            'status' => 'published',
        ]);

        $draft = Project::create([
            'title' => 'Draft Rahasia',
            'description' => 'Project draft yang belum boleh dilihat user biasa.',
            'author' => 'Haidar Daffa',
            'price' => 1500000,
            'status' => 'draft',
        ]);

        $this->assertSame('laravel-blog', $published->slug);

        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get('/projects/laravel-blog')
            ->assertOk()
            ->assertSee('Laravel Blog');

        $this->actingAs($user)
            ->get('/projects/' . $draft->slug)
            ->assertNotFound();

        $this->actingAsAdmin()
            ->get('/projects/' . $draft->slug)
            ->assertOk()
            ->assertSee('Draft Rahasia');
    }
}
