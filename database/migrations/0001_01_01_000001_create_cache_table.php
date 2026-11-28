<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel cache dan kunci cache yang digunakan aplikasi.
     */
    public function up(): void
    {
        // Menyimpan nilai cache berdasarkan kunci dan masa kedaluwarsanya.
        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->integer('expiration');
        });

        // Mencegah beberapa proses memakai kunci cache yang sama secara bersamaan.
        Schema::create('cache_locks', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->string('owner');
            $table->integer('expiration');
        });
    }

    /**
     * Menghapus tabel cache dan kunci cache saat migrasi dibatalkan.
     */
    public function down(): void
    {
        Schema::dropIfExists('cache');
        Schema::dropIfExists('cache_locks');
    }
};
