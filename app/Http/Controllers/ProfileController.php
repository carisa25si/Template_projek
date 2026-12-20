<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    private array $pesan = [
        'required'   => ':attribute wajib diisi.',
        'string'     => ':attribute harus berupa teks.',
        'max'        => ':attribute maksimal :max karakter.',
        'min'        => ':attribute minimal :min karakter.',
        'email'      => 'Format :attribute tidak valid.',
        'unique'     => ':attribute sudah terdaftar.',
        'confirmed'  => 'Konfirmasi password tidak sama.',
        'image'      => ':attribute harus berupa file gambar.',
        'mimes'      => ':attribute harus berformat jpg, jpeg, png, atau webp.',
        'avatar.max' => 'Ukuran foto profil maksimal 2 MB.',
    ];

    /**
     * Tampilkan halaman profil pengguna yang sedang login (admin atau guest).
     */
    public function index()
    {
        return $this->renderProfile('profile');
    }

    /**
     * Tampilkan halaman pengaturan akun pengguna yang sedang login.
     */
    public function settings()
    {
        return $this->renderProfile('settings');
    }

    /**
     * Simpan pembaruan profil / password pengguna yang sedang login.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => 'nullable|min:8|confirmed',
            'avatar'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], $this->pesan);

        $user->name  = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        if ($request->hasFile('avatar')) {
            $user->replaceAvatar($request->file('avatar'));
        }

        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    private function renderProfile(string $tab)
    {
        $user = Auth::user();
        $view = $user->canAccessAdmin() ? 'admin.profile' : 'guest.profile';

        return view($view, [
            'user'      => $user,
            'tab'       => $tab,
            'lastLogin' => session('last_login'),
        ]);
    }
}
