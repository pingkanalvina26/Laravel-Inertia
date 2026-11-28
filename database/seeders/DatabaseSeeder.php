<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Mengisi database dengan data awal untuk kebutuhan lokal atau demo.
     */
    public function run(): void
    {
        // Contoh untuk membuat beberapa akun acak saat seeding.
        // User::factory(10)->create();

        // Membuat satu akun demo dengan nama dan email tetap.
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
