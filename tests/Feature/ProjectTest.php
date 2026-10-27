<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\ProjectSeeder;
use Database\Seeders\RandomProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectTest extends TestCase
{
    use RefreshDatabase;

    protected function actingAsAdmin(): self
    {
        return $this->actingAs(User::factory()->create(['role' => 'admin']));
    }

    public function test_seeder_creates_20_projects(): void
    {
        $this->seed(ProjectSeeder::class);

        $this->assertDatabaseCount('projects', 20);
    }

    public function test_portfolio_pages_return_ok(): void
    {
        $this->get(route('home'))->assertOk();
        $this->get(route('about'))->assertOk();
        $this->get(route('education'))->assertOk();

        $this->actingAsAdmin()->get(route('projects.index'))->assertOk();
        $this->actingAsAdmin()->get(route('projects.create'))->assertOk();
    }

    public function test_projects_index_displays_latest_five_and_stats(): void
    {
        $this->seed(ProjectSeeder::class);

        $this->actingAsAdmin()
            ->get(route('projects.index'))
            ->assertOk()
            ->assertSee('5 Project Terbaru')
            ->assertSee('Sistem Pengaduan Fasilitas Kampus')
            ->assertSee('Total Project')
            ->assertSee('Rp 6.500.000')
            ->assertSee('Rp 1.200.000');
    }

    public function test_projects_can_be_filtered_by_author_and_searched(): void
    {
        Project::create([
            'title' => 'Portal Berita Kampus',
            'description' => 'Portal informasi mahasiswa berbasis Laravel.',
            'tech' => 'Laravel',
            'author' => 'Nadia Putri',
            'price' => 3000000,
        ]);

        Project::create([
            'title' => 'Aplikasi Kasir Toko',
            'description' => 'Aplikasi kasir ringan untuk transaksi harian.',
            'tech' => 'PHP',
            'author' => 'Bima Sakti',
            'price' => 4500000,
        ]);

        $this->actingAsAdmin()
            ->get(route('projects.index', ['author' => 'Nadia Putri']))
            ->assertOk()
            ->assertSee('Portal Berita Kampus')
            ->assertViewHas('projects', fn ($projects) => $projects->count() === 1 && $projects->first()->title === 'Portal Berita Kampus');

        $this->actingAsAdmin()
            ->get(route('projects.index', ['search' => 'Kasir']))
            ->assertOk()
            ->assertSee('Aplikasi Kasir Toko')
            ->assertSee('value="Kasir"', false)
            ->assertViewHas('projects', fn ($projects) => $projects->count() === 1 && $projects->first()->title === 'Aplikasi Kasir Toko');

        $this->actingAsAdmin()
            ->get(route('projects.index', ['search' => 'TidakAdaProjectIni']))
            ->assertOk()
            ->assertSee('Project tidak ditemukan.')
            ->assertSee('value="TidakAdaProjectIni"', false);
    }

    public function test_store_validates_min_lengths_and_creates_project_with_flash(): void
    {
        $this->actingAsAdmin()->post(route('projects.store'), [
            'title' => 'Abc',
            'description' => 'Pendek',
            'author' => 'Haidar',
            'price' => 100000,
        ])->assertSessionHasErrors(['title', 'description']);

        $response = $this->actingAsAdmin()->post(route('projects.store'), [
            'title' => 'Project Baru Keren',
            'description' => 'Deskripsi project baru yang cukup panjang.',
            'tech' => 'Laravel',
            'author' => 'Haidar Daffa',
            'price' => 2500000,
            'status' => 'published',
        ]);

        $response->assertRedirect(route('projects.index'));
        $response->assertSessionHas('success', 'Project berhasil ditambahkan.');
        $this->assertDatabaseHas('projects', ['title' => 'Project Baru Keren']);
    }

    public function test_edit_update_and_destroy_work_with_flash_messages(): void
    {
        $project = Project::create([
            'title' => 'Project Awal',
            'description' => 'Deskripsi awal project untuk pengujian.',
            'tech' => 'Laravel',
            'author' => 'Haidar Daffa',
            'price' => 1500000,
        ]);

        $this->actingAsAdmin()
            ->get(route('projects.edit', $project->id))
            ->assertOk()
            ->assertSee('Project Awal');

        $this->actingAsAdmin()
            ->put(route('projects.update', $project->id), [
            'title' => 'Project Diperbarui',
            'description' => 'Deskripsi baru setelah diperbarui.',
            'tech' => 'Laravel · Vite',
            'author' => 'Haidar Daffa',
            'price' => 2000000,
            'status' => 'draft',
        ])
            ->assertRedirect(route('projects.index'))
            ->assertSessionHas('success', 'Project berhasil diperbarui.');

        $this->assertDatabaseHas('projects', ['title' => 'Project Diperbarui', 'status' => 'draft']);

        $this->actingAsAdmin()
            ->delete(route('projects.destroy', $project->id))
            ->assertRedirect(route('projects.index'))
            ->assertSessionHas('success', 'Project dipindahkan ke Trash.');

        $this->assertSoftDeleted('projects', ['id' => $project->id]);
    }

    public function test_trash_restore_and_force_delete_work(): void
    {
        $project = Project::create([
            'title' => '  Project Dengan Spasi  ',
            'description' => 'Deskripsi project untuk pengujian trash dan observer.',
            'author' => 'Haidar Daffa',
            'price' => 1000000,
            'status' => 'published',
        ]);

        $this->assertSame('Project Dengan Spasi', $project->title);

        $project->delete();

        $this->actingAsAdmin()
            ->get(route('projects.trash'))
            ->assertOk()
            ->assertSee('Project Dengan Spasi');

        $this->actingAsAdmin()
            ->patch(route('projects.restore', $project->id))
            ->assertRedirect(route('projects.trash'))
            ->assertSessionHas('success', 'Project berhasil dipulihkan.');

        $this->assertNotSoftDeleted('projects', ['id' => $project->id]);

        $project->delete();

        $this->actingAsAdmin()
            ->delete(route('projects.force-delete', $project->id))
            ->assertRedirect(route('projects.trash'))
            ->assertSessionHas('success', 'Project dihapus permanen.');

        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
    }

    public function test_eloquent_scopes_filter_published_search_and_today(): void
    {
        Project::create([
            'title' => 'Laravel Published',
            'description' => 'Project yang sudah dipublikasikan.',
            'author' => 'Haidar Daffa',
            'price' => 1000000,
            'status' => 'published',
        ]);

        Project::create([
            'title' => 'Laravel Draft',
            'description' => 'Project yang masih berupa draft.',
            'author' => 'Haidar Daffa',
            'price' => 1000000,
            'status' => 'draft',
        ]);

        $this->assertSame(1, Project::published()->count());
        $this->assertSame(2, Project::search('Laravel')->count());
        $this->assertSame(2, Project::today()->count());
    }

    public function test_random_seeder_and_database_seeder_create_45_projects(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('projects', 45);
    }

    public function test_pagination_page_size_numbering_and_query_persistence(): void
    {
        $this->seed(RandomProjectSeeder::class);

        $this->actingAsAdmin()
            ->get(route('projects.index'))
            ->assertOk()
            ->assertSee('Halaman : 1')
            ->assertSee('Jumlah Data : 25')
            ->assertSee('Data Per Halaman : 10')
            ->assertViewHas('projects', fn ($paginator) => $paginator->count() === 10 && $paginator->firstItem() === 1);

        $this->actingAsAdmin()
            ->get(route('projects.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Halaman : 2')
            ->assertViewHas('projects', fn ($paginator) => $paginator->count() === 10 && $paginator->firstItem() === 11);

        $this->actingAsAdmin()
            ->get(route('projects.index', ['per_page' => 5, 'search' => 'Project']))
            ->assertOk()
            ->assertSee('Data Per Halaman : 5')
            ->assertSee('search=Project', false)
            ->assertViewHas('projects', fn ($paginator) => $paginator->count() === 5);

        $this->actingAsAdmin()
            ->get(route('projects.index', ['page' => 99]))
            ->assertOk()
            ->assertSee('Project tidak ditemukan.');
    }
}
