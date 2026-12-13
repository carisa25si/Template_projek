<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\WelcomeUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    /**
     * Pesan error validasi (Bahasa Indonesia).
     */
    private array $pesan = [
        'required'  => ':attribute wajib diisi.',
        'string'    => ':attribute harus berupa teks.',
        'max'       => ':attribute maksimal :max karakter.',
        'min'       => ':attribute minimal :min karakter.',
        'email'     => 'Format :attribute tidak valid.',
        'unique'    => ':attribute sudah terdaftar.',
        'confirmed' => 'Konfirmasi password tidak sama.',
    ];

    /**
     * Tampilkan halaman login.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->canAccessAdmin() ? 'dashboard' : 'home');
        }

        return view('guest.login');
    }

    /**
     * Proses login: validasi input, lalu cek email + password ke tabel users.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], $this->pesan);

        // Auth::attempt() mencari user berdasarkan email, lalu membandingkan
        // password dengan hash di database (Hash::check).
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            // ganti session id setelah login (mencegah session fixation)
            $request->session()->regenerate();

            // simpan waktu login terakhir di session (materi Pertemuan 11)
            session(['last_login' => now()]);

            $user = Auth::user();
            $redirect = $user->canAccessAdmin()
                ? redirect()->intended(route('dashboard'))
                : redirect()->route('home');

            return $redirect
                ->with('success', 'Login berhasil! Selamat datang, ' . $user->name . '.');
        }

        // Gagal: kembali ke form, email tetap terisi, password tidak ikut dikembalikan.
        // Pesan sengaja dibuat umum agar tidak membocorkan email mana yang terdaftar.
        return back()
            ->withInput($request->only('email'))
            ->with('error', 'Login gagal! Email atau password salah.');
    }

    /**
     * Tampilkan halaman register.
     */
    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->canAccessAdmin() ? 'dashboard' : 'home');
        }

        return view('guest.register');
    }

    /**
     * Proses registrasi: validasi, simpan user (password di-hash), lalu ke halaman login.
     */
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ], $this->pesan);

        $data['name']     = $request->name;
        $data['email']    = $request->email;
        $data['password'] = Hash::make($request->password);
        $data['role']     = 'guest';

        User::create($data);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    /**
     * Redirect ke halaman autentikasi Google (Socialite).
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Tangani callback dari Google OAuth, autentikasi user, lalu redirect sesuai role.
     */
    public function handleGoogleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()->route('login')
                ->with('error', 'Login dengan Google gagal atau dibatalkan.');
        }

        $email = $googleUser->getEmail();
        $user = User::where('email', $email)->first();

        if (! $user) {
            $user = User::create([
                'name'     => $googleUser->getName() ?: $googleUser->getNickname() ?: 'Google User',
                'email'    => $email,
                'password' => Hash::make(Str::random(24)),
                'role'     => 'guest',
            ]);

            $user->notify(new WelcomeUser());
        }

        Auth::login($user);
        $request->session()->regenerate();
        session(['last_login' => now()]);

        $redirect = $user->canAccessAdmin()
            ? redirect()->intended(route('dashboard'))
            : redirect()->route('home');

        return $redirect->with('success', 'Login Google berhasil! Selamat datang, ' . $user->name . '.');
    }

    /**
     * Logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda berhasil logout.');
    }
}
