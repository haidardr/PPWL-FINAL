<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Project;
use App\Models\Technology;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class ApiAndContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_projects_supports_search_category_and_slug_detail(): void
    {
        $web = Category::create(['name' => 'Web App', 'slug' => 'web-app']);
        $laravel = Technology::create(['name' => 'Laravel', 'slug' => 'laravel']);

        $published = Project::create([
            'title' => 'Portal API Laravel',
            'category_id' => $web->id,
            'short_description' => 'Ringkasan portal API.',
            'description' => 'Deskripsi lengkap portal API.',
            'author' => 'Haidar Daffa',
            'price' => 2000000,
            'status' => 'published',
        ]);
        $published->technologies()->sync([$laravel->id]);

        Project::create([
            'title' => 'Draft API Tersembunyi',
            'category_id' => $web->id,
            'description' => 'Tidak boleh tampil di endpoint publik.',
            'author' => 'Haidar Daffa',
            'price' => 1000000,
            'status' => 'draft',
        ]);

        $this->getJson('/api/projects')
            ->assertOk()
            ->assertHeader('X-RateLimit-Limit', '60')
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', 'portal-api-laravel')
            ->assertJsonPath('data.0.category', 'Web App');

        $this->getJson('/api/projects?search=Portal&category=web-app')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->getJson('/api/projects?search=TidakAda')
            ->assertOk()
            ->assertJsonCount(0, 'data');

        $this->getJson('/api/projects/portal-api-laravel')
            ->assertOk()
            ->assertJsonPath('data.title', 'Portal API Laravel');

        $this->getJson('/api/projects/tidak-ada')
            ->assertNotFound();
    }

    public function test_api_categories_and_technologies_include_counts(): void
    {
        $web = Category::create(['name' => 'Web App', 'slug' => 'web-app']);
        $laravel = Technology::create(['name' => 'Laravel', 'slug' => 'laravel']);

        $project = Project::create([
            'title' => 'Project Count Test',
            'category_id' => $web->id,
            'description' => 'Menguji projects_count pada API categories.',
            'author' => 'Haidar Daffa',
            'price' => 1500000,
            'status' => 'published',
        ]);
        $project->technologies()->sync([$laravel->id]);

        $this->getJson('/api/categories')
            ->assertOk()
            ->assertHeader('X-RateLimit-Limit', '60')
            ->assertJsonPath('data.0.projects_count', 1);

        $this->getJson('/api/technologies')
            ->assertOk()
            ->assertJsonPath('data.0.projects_count', 1);
    }

    public function test_contact_form_stores_message_and_enforces_rate_limit(): void
    {
        RateLimiter::clear('127.0.0.1');

        $this->get(route('contact'))->assertOk();

        for ($i = 1; $i <= 3; $i++) {
            $this->post(route('contact.store'), [
                'name' => 'Pengunjung ' . $i,
                'email' => "user{$i}@example.com",
                'subject' => 'Pertanyaan ' . $i,
                'message' => 'Halo, saya ingin bertanya tentang project ini.',
            ])->assertRedirect();
        }

        $this->assertDatabaseCount('contacts', 3);

        $this->post(route('contact.store'), [
            'name' => 'Spammer',
            'email' => 'spam@example.com',
            'message' => 'Pesan keempat dalam satu menit harus ditolak.',
        ])->assertStatus(429);
    }

    public function test_admin_contacts_and_dashboard_message_counts(): void
    {
        $contact = Contact::create([
            'name' => 'Budi',
            'email' => 'budi@example.com',
            'subject' => 'Kolaborasi',
            'message' => 'Mari bekerja sama membangun aplikasi web.',
            'is_read' => false,
        ]);

        $this->get(route('contacts.index'))->assertRedirect(route('login'));

        $user = User::factory()->create(['role' => 'user']);
        $this->actingAs($user)->get(route('contacts.index'))->assertForbidden();

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('totalMessages', 1)
            ->assertViewHas('unreadMessages', 1);

        $this->actingAs($admin)
            ->get(route('contacts.index'))
            ->assertOk()
            ->assertSee('Belum dibaca');

        $this->actingAs($admin)
            ->get(route('contacts.show', $contact))
            ->assertOk()
            ->assertSee('Mari bekerja sama membangun aplikasi web.');

        $this->assertTrue($contact->fresh()->is_read);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertViewHas('unreadMessages', 0);
    }
}
