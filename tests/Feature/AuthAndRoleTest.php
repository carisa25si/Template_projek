<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndRoleTest extends TestCase
{
    use DatabaseTransactions;

    public function test_unauthenticated_user_is_redirected_from_admin_to_login(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
        $this->get('/admin/user')->assertRedirect(route('login'));
        $this->get('/profile')->assertRedirect(route('login'));
    }

    public function test_login_sets_last_login_session_and_redirects_by_role(): void
    {
        $admin = User::factory()->create([
            'name'     => 'Bila Bariq',
            'email'    => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role'     => 'Super Admin',
        ]);

        $response = $this->post('/login', [
            'email'    => $admin->email,
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($admin);
        $this->assertNotNull(session('last_login'));
    }

    public function test_guest_login_redirects_to_guest_home_and_shows_profile_dropdown(): void
    {
        $guest = User::factory()->create([
            'name'     => 'Bila Guest',
            'email'    => 'guest@example.com',
            'password' => Hash::make('password123'),
            'role'     => 'guest',
        ]);

        $response = $this->post('/login', [
            'email'    => $guest->email,
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($guest);

        $home = $this->get('/guest');
        $home->assertOk();
        $home->assertSee('Bila Guest');
        $home->assertSee('My Profile');
        $home->assertSee('Settings');
        $home->assertSee('Logout');
        $home->assertSee((string) session('last_login'));
    }

    public function test_logged_in_user_visiting_login_is_redirected(): void
    {
        $guest = User::factory()->create(['role' => 'guest']);
        $admin = User::factory()->create(['role' => 'Super Admin']);

        $this->actingAs($guest)->get('/login')->assertRedirect(route('home'));
        $this->actingAs($admin)->get('/login')->assertRedirect(route('dashboard'));
    }

    public function test_role_authorization_middleware_enforces_access(): void
    {
        $guest = User::factory()->create(['role' => 'guest']);
        $mitra = User::factory()->create(['role' => 'mitra']);
        $superAdmin = User::factory()->create(['role' => 'Super Admin']);

        $this->actingAs($guest)->get('/admin')->assertForbidden();
        $this->actingAs($guest)->get('/admin/pelanggan')->assertForbidden();
        $this->actingAs($guest)->get('/admin/user')->assertForbidden();

        $this->actingAs($mitra)->get('/admin')->assertOk();
        $this->actingAs($mitra)->get('/admin/pelanggan')->assertOk();
        $this->actingAs($mitra)->get('/admin/user')->assertForbidden();

        $this->actingAs($superAdmin)->get('/admin')
            ->assertOk()
            ->assertSee('My Profile')
            ->assertSee('Settings')
            ->assertSee('Logout');
        $this->actingAs($superAdmin)->get('/admin/user')->assertOk();
    }

    public function test_super_admin_can_create_user_with_role(): void
    {
        $superAdmin = User::factory()->create(['role' => 'Super Admin']);

        $response = $this->actingAs($superAdmin)->post('/admin/user', [
            'name'                  => 'Staff Mitra',
            'email'                 => 'mitra@example.com',
            'role'                  => 'mitra',
            'password'              => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('user.index'));
        $this->assertDatabaseHas('users', [
            'email' => 'mitra@example.com',
            'role'  => 'mitra',
        ]);
    }

    public function test_profile_pages_and_post_logout_work_for_admin_and_guest(): void
    {
        $guest = User::factory()->create(['role' => 'guest']);
        $admin = User::factory()->create(['role' => 'Super Admin']);

        $this->actingAs($guest)->get('/profile')->assertOk()->assertSee($guest->email);
        $this->actingAs($admin)->get('/settings')->assertOk()->assertSee($admin->email);

        $this->actingAs($guest)->put('/profile', [
            'name'  => 'Updated Guest',
            'email' => $guest->email,
        ])->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id'   => $guest->id,
            'name' => 'Updated Guest',
        ]);

        // GET logout tidak diperbolehkan (405)
        $this->actingAs($guest)->get('/logout')->assertMethodNotAllowed();

        // POST logout menghapus session
        $this->actingAs($guest)->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
