<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_gets_forbidden_on_user_management(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->get(route('admin.users.index'))
            ->assertForbidden();

        $this->actingAs($editor)
            ->get(route('admin.users.create'))
            ->assertForbidden();

        $this->actingAs($editor)
            ->post(route('admin.users.store'), [
                'name' => 'Pengguna Baru',
                'email' => 'baru@example.com',
                'role' => User::ROLE_EDITOR,
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
            ])
            ->assertForbidden();

        $this->assertFalse(Gate::forUser($editor)->allows('viewAny', User::class));
        $this->assertFalse(Gate::forUser($editor)->allows('create', User::class));
    }

    public function test_editor_is_forbidden_from_admin_only_modules(): void
    {
        $editor = User::factory()->editor()->create();

        $routes = [
            route('admin.hero-slides.index'),
            route('admin.pages.index'),
            route('admin.study-programs.index'),
            route('admin.facilities.index'),
            route('admin.testimonials.index'),
            route('admin.galleries.index'),
            route('admin.site-links.index'),
        ];

        foreach ($routes as $url) {
            $this->actingAs($editor)->get($url)->assertForbidden();
        }
    }

    public function test_editor_can_access_dashboard_and_post_management(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($editor)->get(route('admin.posts.index'))->assertOk();
        $this->actingAs($editor)->get(route('admin.posts.index', ['type' => 'berita']))->assertOk();
        $this->actingAs($editor)->get(route('admin.posts.index', ['type' => 'pengumuman']))->assertOk();
        $this->actingAs($editor)->get(route('admin.posts.create', ['type' => 'berita']))->assertOk();
        $this->actingAs($editor)->get(route('admin.posts.create', ['type' => 'pengumuman']))->assertOk();
    }

    public function test_admin_can_access_all_admin_index_pages(): void
    {
        $admin = User::factory()->admin()->create();

        $routes = [
            route('admin.dashboard'),
            route('admin.posts.index'),
            route('admin.hero-slides.index'),
            route('admin.pages.index'),
            route('admin.study-programs.index'),
            route('admin.facilities.index'),
            route('admin.testimonials.index'),
            route('admin.galleries.index'),
            route('admin.site-links.index'),
            route('admin.users.index'),
        ];

        foreach ($routes as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }
}
