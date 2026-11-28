<script setup>
// Mengimpor Link Inertia untuk navigasi pada layout halaman post.
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <!-- Menyediakan header navigasi dan area konten bersama untuk halaman post. -->
    <div class="posts-app">
        <header class="posts-topbar">
            <div class="posts-topbar-inner">
                <Link class="posts-brand" href="/">
                    <span class="posts-brand-mark">B</span>
                    <span>
                        <strong>Blush &amp; Butter</strong>
                        <small>Pastry Atelier</small>
                    </span>
                </Link>

                <nav class="posts-nav" aria-label="Navigasi utama">
                    <Link class="posts-nav-link" href="/posts">Kelola Post</Link>
                    <Link class="posts-nav-cta" href="/posts/create">Buat Post</Link>
                </nav>
            </div>
        </header>

        <main class="posts-main">
            <slot />
        </main>
    </div>
</template>
