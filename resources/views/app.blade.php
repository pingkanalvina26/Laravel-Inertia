<!DOCTYPE html>
<!-- Menetapkan bahasa dokumen sesuai locale aplikasi Laravel. -->
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- Mengatur judul dasar dokumen yang dapat diperbarui oleh Inertia. -->
        <title inertia>{{ config('app.name', 'Laravel') }}</title>

        <!-- Memuat keluarga huruf utama dari layanan Bunny Fonts. -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Memuat rute Ziggy, aset Vite, dan metadata head dari Inertia. -->
        @routes
        @vite(['resources/js/app.js', "resources/js/Pages/{$page['component']}.vue"])
        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        <!-- Menjadi titik pemasangan aplikasi Vue yang dirender melalui Inertia. -->
        @inertia
    </body>
</html>
