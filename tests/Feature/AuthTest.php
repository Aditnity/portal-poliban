<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_can_be_rendered_and_public_registration_is_disabled(): void
    {
        $this->get('/login')->assertOk()->assertSee('Masuk Admin');

        $this->get('/register')->assertNotFound();
        $this->post('/register', [
            'name' => 'Pengguna Baru',
            'email' => 'baru@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertNotFound();
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->editor()->create([
            'email' => 'editor@example.com',
            'password' => Hash::make('rahasia123'),
        ]);

        $response = $this->post('/login', [
            'email' => 'EDITOR@example.com',
            'password' => 'rahasia123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_user_cannot_login_with_invalid_credentials(): void
    {
        User::factory()->editor()->create([
            'email' => 'editor@example.com',
            'password' => Hash::make('rahasia123'),
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => 'editor@example.com',
            'password' => 'salah-password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        User::factory()->editor()->create([
            'email' => 'editor@example.com',
            'password' => Hash::make('rahasia123'),
        ]);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/login', [
                'email' => 'editor@example.com',
                'password' => 'salah-password',
            ])->assertSessionHasErrors('email');
        }

        $this->assertGuest();

        $response = $this->post('/login', [
            'email' => 'editor@example.com',
            'password' => 'rahasia123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString(
            'Terlalu banyak percobaan login',
            (string) session('errors')->first('email')
        );
        $this->assertGuest();
    }

    public function test_user_can_logout(): void
    {
        $user = User::factory()->editor()->create();

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect(route('home'));

        $this->assertGuest();
    }

    public function test_guest_is_redirected_to_login_from_admin_pages(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.users.index'))->assertRedirect(route('login'));
    }

    public function test_admin_user_seeder_creates_admin_from_config_with_hashed_password(): void
    {
        config([
            'portal.admin.name' => 'Administrator Portal',
            'portal.admin.email' => 'Admin.Portal@Example.com',
            'portal.admin.password' => 'SangatRahasia123',
        ]);

        $this->seed(AdminUserSeeder::class);
        $this->seed(AdminUserSeeder::class);

        $users = User::query()->where('email', 'admin.portal@example.com')->get();

        $this->assertCount(1, $users);

        $admin = $users->first();
        $this->assertSame('Administrator Portal', $admin->name);
        $this->assertSame(User::ROLE_ADMIN, $admin->role);
        $this->assertNotSame('SangatRahasia123', $admin->password);
        $this->assertTrue(Hash::check('SangatRahasia123', $admin->password));
    }

    public function test_admin_user_seeder_fails_when_credentials_are_missing(): void
    {
        config([
            'portal.admin.email' => null,
            'portal.admin.password' => null,
        ]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('ADMIN_EMAIL dan ADMIN_PASSWORD wajib diisi');

        $this->seed(AdminUserSeeder::class);
    }
}
