<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_protected_routes(): void
    {
        $this->get(route('projects.index'))->assertOk();
        $this->get(route('projects.create'))->assertRedirect(route('login'));
        $this->get(route('profile.show'))->assertRedirect(route('login'));
    }

    public function test_register_route_is_disabled(): void
    {
        $this->get('/register')->assertNotFound();
    }

    public function test_admin_can_login_and_logout(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $this->post(route('login'), [
            'email' => 'admin@example.com',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->post(route('login'), [
            'email' => 'admin@example.com',
            'password' => 'password123',
        ])->assertRedirect(route('projects.index'));

        $this->assertAuthenticated();

        $this->post(route('logout'))->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_non_admin_user_can_view_profile_and_projects_but_gets_403_on_admin_actions(): void
    {
        $user = User::create([
            'name' => 'User Biasa',
            'email' => 'user@example.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        $this->actingAs($user)
            ->get(route('profile.show'))
            ->assertOk()
            ->assertSee('User Biasa')
            ->assertSee('user@example.com');

        $this->actingAs($user)
            ->get(route('projects.index'))
            ->assertOk()
            ->assertSee('User Biasa');

        $this->actingAs($user)->get(route('projects.create'))->assertForbidden();
        $this->actingAs($user)->get(route('projects.trash'))->assertForbidden();
        $this->actingAs($user)->post(route('projects.store'), [
            'title' => 'Tidak Boleh',
            'description' => 'Harus ditolak middleware admin.',
            'author' => 'User Biasa',
            'price' => 100000,
            'status' => 'published',
        ])->assertForbidden();
    }
}
