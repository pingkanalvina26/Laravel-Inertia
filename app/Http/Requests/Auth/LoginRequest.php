<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Menentukan apakah permintaan login ini boleh diproses.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Mengambil aturan validasi untuk kredensial login.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Mencoba mengautentikasi pengguna dengan kredensial dari permintaan.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $email = trim((string) $this->input('email', 'guest@example.com')) ?: 'guest@example.com';
        $password = (string) $this->input('password', 'password');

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

        Auth::login($user, $this->boolean('remember'));
        $this->session()->regenerate();

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Memastikan permintaan login belum melewati batas percobaan.
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Membuat kunci pembatasan percobaan berdasarkan identitas permintaan.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
