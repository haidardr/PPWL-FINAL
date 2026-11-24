<?php

namespace Tests\Feature;

use App\Jobs\SendContactNotification;
use App\Models\Contact;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class CacheAndQueueTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_caches_featured_projects_and_project_mutation_invalidates_cache(): void
    {
        Cache::flush();

        Project::create([
            'title' => 'Featured Portfolio',
            'description' => 'Project unggulan untuk halaman beranda.',
            'author' => 'Haidar Daffa',
            'price' => 2000000,
            'status' => 'published',
            'is_featured' => true,
        ]);

        $this->assertFalse(Cache::has('portfolio.featured'));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Featured Portfolio');

        $this->assertTrue(Cache::has('portfolio.featured'));

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->post(route('projects.store'), [
            'title' => 'Featured Baru',
            'description' => 'Menambahkan project baru harus menghapus cache featured.',
            'author' => 'Haidar Daffa',
            'price' => 2500000,
            'status' => 'published',
            'is_featured' => true,
        ])->assertRedirect(route('projects.index'));

        $this->assertFalse(Cache::has('portfolio.featured'));
    }

    public function test_contact_store_dispatches_notification_job_and_failed_logs_error(): void
    {
        Queue::fake();

        $this->post(route('contact.store'), [
            'name' => 'Andi',
            'email' => 'andi@example.com',
            'subject' => 'Tanya Project',
            'message' => 'Halo, saya tertarik dengan portfolio Laravel ini.',
        ])->assertRedirect();

        Queue::assertPushed(SendContactNotification::class);

        $contact = Contact::firstOrFail();

        Log::shouldReceive('error')
            ->once()
            ->withArgs(fn ($message, $context) => str_contains($message, 'Job gagal:') && $context['contact_id'] === $contact->id);

        (new SendContactNotification($contact))->failed(new \RuntimeException('Simulasi gagal'));
    }

    public function test_dashboard_shows_cache_and_queue_widgets_and_clears_cache(): void
    {
        Cache::put('portfolio.featured', collect(), 1800);
        Cache::put('portfolio.categories', collect(), 3600);
        Cache::put('portfolio.technologies', collect(), 3600);

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Pending Jobs')
            ->assertSee('Failed Jobs')
            ->assertSee('portfolio.featured: Cached');

        $this->actingAs($admin)
            ->post(route('dashboard.cache-clear'))
            ->assertRedirect();

        $this->assertFalse(Cache::has('portfolio.featured'));
        $this->assertFalse(Cache::has('portfolio.categories'));
        $this->assertFalse(Cache::has('portfolio.technologies'));
    }
}
