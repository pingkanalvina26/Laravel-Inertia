<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * Menyimpan hash password yang digunakan ulang untuk akun hasil factory.
     */
    protected static ?string $password;

    /**
     * Membuat data akun acak untuk kebutuhan seeding dan pengujian.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            // Mengenkripsi password default agar sesuai format autentikasi Laravel.
            'password' => static::$password ??= Hash::make('password'),
            // Menghasilkan token acak untuk fitur "ingat saya".
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Mengubah state factory agar akun dibuat tanpa verifikasi email.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
