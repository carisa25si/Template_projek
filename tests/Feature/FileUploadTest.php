<?php

namespace Tests\Feature;

use App\Models\Katalog;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FileUploadTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_can_create_update_and_delete_user_with_single_avatar_upload(): void
    {
        Storage::fake('public');
        Notification::fake();

        $admin = User::factory()->create(['role' => 'Super Admin']);
        $avatar1 = UploadedFile::fake()->image('profile1.jpg', 200, 200);

        $this->actingAs($admin)->post('/admin/user', [
            'name'                  => 'Budi Upload',
            'email'                 => 'budi.upload@example.com',
            'role'                  => 'guest',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
            'avatar'                => $avatar1,
        ])->assertRedirect(route('user.index'));

        $user = User::where('email', 'budi.upload@example.com')->firstOrFail();
        $this->assertNotNull($user->avatar);
        $oldPath = $user->avatar;
        Storage::disk('public')->assertExists($oldPath);

        // Update avatar: file lama harus terhapus, file baru tersimpan
        $avatar2 = UploadedFile::fake()->image('profile2.png', 200, 200);
        $this->actingAs($admin)->put('/admin/user/' . $user->id, [
            'name'   => 'Budi Upload',
            'email'  => 'budi.upload@example.com',
            'role'   => 'guest',
            'avatar' => $avatar2,
        ])->assertRedirect(route('user.index'));

        $user->refresh();
        $this->assertNotSame($oldPath, $user->avatar);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($user->avatar);

        // Delete user: file avatar di storage ikut terhapus
        $currentPath = $user->avatar;
        $this->actingAs($admin)->delete('/admin/user/' . $user->id)
            ->assertRedirect(route('user.index'));
        Storage::disk('public')->assertMissing($currentPath);
    }

    public function test_logged_in_user_can_update_own_photo_profile(): void
    {
        Storage::fake('public');

        $guest = User::factory()->create(['role' => 'guest']);
        $photo = UploadedFile::fake()->image('avatar-guest.jpg', 150, 150);

        $this->actingAs($guest)->put('/profile', [
            'name'   => $guest->name,
            'email'  => $guest->email,
            'avatar' => $photo,
        ])->assertRedirect();

        $guest->refresh();
        $this->assertNotNull($guest->avatar);
        Storage::disk('public')->assertExists($guest->avatar);

        $this->actingAs($guest)->get('/guest')
            ->assertOk()
            ->assertSee('storage/' . $guest->avatar);
    }

    public function test_admin_can_upload_multiple_product_images_and_display_on_guest(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'Super Admin']);
        $kategoriId = DB::table('kategoris')->insertGetId([
            'nama'       => 'Aksesoris Test',
            'slug'       => 'aksesoris-test-' . uniqid(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $img1 = UploadedFile::fake()->image('tas-1.jpg', 400, 400);
        $img2 = UploadedFile::fake()->image('tas-2.png', 400, 400);
        $img3 = UploadedFile::fake()->image('tas-3.webp', 400, 400);

        $this->actingAs($admin)->post('/admin/katalog', [
            'kategori_id' => $kategoriId,
            'nama'        => 'Tas Multi Foto',
            'tipe'        => 'Tas',
            'harga'       => 250000,
            'images'      => [$img1, $img2, $img3],
        ])->assertRedirect(route('katalog.index'));

        $katalog = Katalog::with('images')->where('nama', 'Tas Multi Foto')->firstOrFail();
        $this->assertCount(3, $katalog->images);

        foreach ($katalog->images as $img) {
            Storage::disk('public')->assertExists($img->path);
        }

        // Pastikan ketiga gambar tampil di halaman Guest
        $guestPage = $this->get('/guest?q=Tas+Multi+Foto');
        $guestPage->assertOk();
        foreach ($katalog->images as $img) {
            $guestPage->assertSee('storage/' . $img->path);
        }

        // Edit: hapus 1 gambar lama, tambah 1 gambar baru
        $hapusImg = $katalog->images->first();
        $img4 = UploadedFile::fake()->image('tas-4.jpg', 400, 400);

        $this->actingAs($admin)->put('/admin/katalog/' . $katalog->id, [
            'kategori_id'   => $kategoriId,
            'nama'          => 'Tas Multi Foto Updated',
            'tipe'          => 'Tas',
            'harga'         => 275000,
            'delete_images' => [$hapusImg->id],
            'images'        => [$img4],
        ])->assertRedirect(route('katalog.index'));

        $katalog->refresh();
        $katalog->load('images');
        $this->assertCount(3, $katalog->images);
        Storage::disk('public')->assertMissing($hapusImg->path);

        // Hapus produk: semua file di storage ikut terhapus
        $remainingPaths = $katalog->images->pluck('path')->all();
        $this->actingAs($admin)->delete('/admin/katalog/' . $katalog->id)
            ->assertRedirect(route('katalog.index'));

        foreach ($remainingPaths as $path) {
            Storage::disk('public')->assertMissing($path);
        }
    }
}
