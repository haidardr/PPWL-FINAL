<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DashboardAndGalleryTest extends TestCase
{
    use RefreshDatabase;

    protected function actingAsAdmin(): self
    {
        return $this->actingAs(User::factory()->create(['role' => 'admin']));
    }

    public function test_dashboard_displays_aggregate_counts(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));

        Project::create([
            'title' => 'Project Published',
            'description' => 'Project yang berstatus published.',
            'author' => 'Haidar Daffa',
            'price' => 1000000,
            'status' => 'published',
        ]);

        Project::create([
            'title' => 'Project Draft',
            'description' => 'Project yang berstatus draft.',
            'author' => 'Haidar Daffa',
            'price' => 1000000,
            'status' => 'draft',
        ]);

        $this->actingAsAdmin()
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Total Projects')
            ->assertSee('Published')
            ->assertSee('Draft')
            ->assertViewHas('totalProjects', 2)
            ->assertViewHas('publishedProjects', 1)
            ->assertViewHas('draftProjects', 1);
    }

    public function test_thumbnail_upload_validation_replace_and_force_delete(): void
    {
        Storage::fake('public');

        $this->actingAsAdmin()->post(route('projects.store'), [
            'title' => 'Project Gambar Kecil',
            'description' => 'Menguji penolakan thumbnail di bawah 400x300.',
            'author' => 'Haidar Daffa',
            'price' => 1000000,
            'status' => 'published',
            'thumbnail' => UploadedFile::fake()->image('small.jpg', 200, 200),
        ])->assertSessionHasErrors('thumbnail');

        $this->actingAsAdmin()->post(route('projects.store'), [
            'title' => 'Project Bukan Gambar',
            'description' => 'Menguji penolakan file non-gambar seperti pdf.',
            'author' => 'Haidar Daffa',
            'price' => 1000000,
            'status' => 'published',
            'thumbnail' => UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('thumbnail');

        $firstThumb = UploadedFile::fake()->image('thumb1.jpg', 600, 400);

        $this->actingAsAdmin()->post(route('projects.store'), [
            'title' => 'Project Dengan Thumbnail',
            'description' => 'Project valid dengan thumbnail berukuran 600x400.',
            'author' => 'Haidar Daffa',
            'price' => 1500000,
            'status' => 'published',
            'thumbnail' => $firstThumb,
        ])->assertRedirect(route('projects.index'));

        $project = Project::firstOrFail();
        $firstPath = $project->thumbnail;
        Storage::disk('public')->assertExists($firstPath);

        $secondThumb = UploadedFile::fake()->image('thumb2.png', 800, 600);

        $this->actingAsAdmin()->put(route('projects.update', $project->id), [
            'title' => 'Project Dengan Thumbnail Baru',
            'description' => 'Mengganti thumbnail lama dengan thumbnail baru.',
            'author' => 'Haidar Daffa',
            'price' => 1500000,
            'status' => 'published',
            'thumbnail' => $secondThumb,
        ])->assertRedirect(route('projects.index'));

        $project->refresh();
        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists($project->thumbnail);

        $secondPath = $project->thumbnail;
        $project->delete();

        $this->actingAsAdmin()
            ->delete(route('projects.force-delete', $project->id))
            ->assertRedirect(route('projects.trash'));

        Storage::disk('public')->assertMissing($secondPath);
    }

    public function test_gallery_upload_dimensions_limit_caption_and_delete(): void
    {
        Storage::fake('public');

        $project = Project::create([
            'title' => 'Project Gallery',
            'description' => 'Menguji upload multiple gambar gallery.',
            'author' => 'Haidar Daffa',
            'price' => 2000000,
            'status' => 'published',
        ]);

        $this->actingAsAdmin()->post(route('projects.gallery.store', $project->id), [
            'images' => [UploadedFile::fake()->image('narrow.jpg', 500, 400)],
        ])->assertSessionHasErrors('images.0');

        $this->actingAsAdmin()->post(route('projects.gallery.store', $project->id), [
            'images' => [
                UploadedFile::fake()->image('g1.jpg', 900, 600),
                UploadedFile::fake()->image('g2.jpg', 900, 600),
                UploadedFile::fake()->image('g3.jpg', 900, 600),
            ],
        ])->assertRedirect();

        $this->assertCount(3, $project->images()->get());
        $firstImage = $project->images()->first();
        Storage::disk('public')->assertExists($firstImage->image);

        $this->actingAsAdmin()->put(route('projects.gallery.update', [$project->id, $firstImage->id]), [
            'caption' => 'Tampilan Halaman Utama',
        ])->assertRedirect();

        $this->assertDatabaseHas('project_images', [
            'id' => $firstImage->id,
            'caption' => 'Tampilan Halaman Utama',
        ]);

        for ($i = 0; $i < 7; $i++) {
            $project->images()->create([
                'image' => UploadedFile::fake()->image("extra{$i}.jpg", 900, 600)->store('projects/gallery', 'public'),
            ]);
        }

        $this->actingAsAdmin()->post(route('projects.gallery.store', $project->id), [
            'images' => [UploadedFile::fake()->image('g11.jpg', 900, 600)],
        ])->assertSessionHasErrors('images');

        $this->actingAsAdmin()
            ->delete(route('projects.gallery.destroy', [$project->id, $firstImage->id]))
            ->assertRedirect();

        Storage::disk('public')->assertMissing($firstImage->image);
        $this->assertDatabaseMissing('project_images', ['id' => $firstImage->id]);
    }
}
