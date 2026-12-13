<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\WelcomeUser;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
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
        Notification::fake();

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

        $created = User::where('email', 'mitra@example.com')->first();
        Notification::assertSentTo($created, WelcomeUser::class, function (WelcomeUser $notification) use ($created) {
            $mail = $notification->toMail($created);

            return $mail->subject === 'Selamat Datang, Staff Mitra!'
                && in_array('Nama: Staff Mitra', $mail->introLines, true)
                && in_array('Email: mitra@example.com', $mail->introLines, true);
        });
    }

    public function test_google_socialite_redirect_and_callback_logs_in_user(): void
    {
        Notification::fake();

        $provider = Mockery::mock('Laravel\Socialite\Contracts\Provider');
        $provider->shouldReceive('redirect')
            ->once()
            ->andReturn(redirect('https://accounts.google.com/o/oauth2/auth'));

        $googleUser = (new SocialiteUser())->map([
            'id'       => '1234567890',
            'name'     => 'Siti Google',
            'email'    => 'siti.google@example.com',
            'nickname' => 'siti',
        ]);

        $provider->shouldReceive('user')
            ->once()
            ->andReturn($googleUser);

        Socialite::shouldReceive('driver')
            ->with('google')
            ->twice()
            ->andReturn($provider);

        $this->get('/auth/redirect-google')
            ->assertRedirect('https://accounts.google.com/o/oauth2/auth');

        $callback = $this->get('/google/callback');
        $callback->assertRedirect(route('home'));

        $user = User::where('email', 'siti.google@example.com')->first();
        $this->assertNotNull($user);
        $this->assertSame('guest', $user->role);
        $this->assertAuthenticatedAs($user);
        $this->assertNotNull(session('last_login'));
        Notification::assertSentTo($user, WelcomeUser::class);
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
