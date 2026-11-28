<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel untuk menyimpan judul dan isi post.
     */
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            // Menetapkan ID unik untuk setiap post.
            $table->id();
            // Menyimpan judul post.
            $table->string('title');
            // Menyimpan konten post dengan panjang teks yang lebih besar.
            $table->text('content');
            // Mencatat waktu pembuatan dan perubahan data.
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel post saat migrasi dibatalkan.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
