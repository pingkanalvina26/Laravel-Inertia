<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Inertia\Inertia;

class AuthController extends Controller
{
    // Menampilkan formulir login beserta token CSRF untuk pengiriman form.
    public function showLogin()
    {
        return Inertia::render('Auth/Login', [
            'csrf' => csrf_token(),
        ]);
    }

    // Mencari atau membuat akun berdasarkan kredensial yang dikirim, lalu memulai sesi login.
    public function login(Request $request)
    {
        $email = trim((string) $request->input('email', 'guest@example.com')) ?: 'guest@example.com';
        $password = (string) $request->input('password', 'password');

        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => explode('@', $email)[0] ?: 'Guest User',
                'password' => Hash::make($password),
            ]
        );

        if ($user->wasRecentlyCreated) {
            $user->password = Hash::make($password);
            $user->save();
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('posts.index'));
    }

    // Menampilkan formulir pendaftaran akun.
    public function showRegister()
    {
        return Inertia::render('Auth/Register', [
            'csrf' => csrf_token(),
        ]);
    }

    // Memvalidasi data pendaftaran, menyimpan akun, lalu login otomatis.
    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect()->intended(route('posts.index'));
    }

    // Mengakhiri sesi pengguna dan mengarahkan kembali ke halaman utama.
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
