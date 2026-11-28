<script setup>
// Menyediakan state form reaktif serta navigasi dan pengiriman data melalui Inertia.
import { reactive } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import Layout from '../../Layouts/App.vue';

// Menerima pesan validasi dari Laravel agar bisa ditampilkan di samping input.
defineProps({
    errors: {
        type: Object,
        default: () => ({}),
    },
});

// Menyimpan nilai judul dan konten yang sedang diisi pengguna.
const post = reactive({
    title: '',
    content: '',
});

// Mengirim isi form ke endpoint penyimpanan post Laravel.
function storePost() {
    router.post('/posts', post);
}

// Mengosongkan semua nilai input tanpa meninggalkan halaman.
function resetPost() {
    post.title = '';
    post.content = '';
}
</script>

<template>
    <Layout>
        <section class="post-form-card">
            <p class="posts-eyebrow">Ruang kreasi</p>
            <h1 class="posts-title">Buat Post Baru</h1>
            <p class="posts-description">
                Tulis cerita atau informasi baru untuk dibagikan.
            </p>

            <form class="post-form" @submit.prevent="storePost">
                <div class="post-form-field">
                    <label class="post-form-label" for="title">Judul Post</label>
                    <input
                        id="title"
                        v-model="post.title"
                        class="post-form-control"
                        type="text"
                        placeholder="Contoh: Cerita di balik cake favorit"
                    />
                    <p v-if="errors.title" class="post-form-error">
                        {{ errors.title }}
                    </p>
                </div>

                <div class="post-form-field">
                    <label class="post-form-label" for="content">Konten</label>
                    <textarea
                        id="content"
                        v-model="post.content"
                        class="post-form-control"
                        rows="7"
                        placeholder="Tuliskan konten post di sini..."
                    ></textarea>
                    <p v-if="errors.content" class="post-form-error">
                        {{ errors.content }}
                    </p>
                </div>

                <div class="post-form-actions">
                    <button type="submit" class="post-button-primary">
                        Simpan Post
                    </button>
                    <button
                        type="button"
                        class="post-button-secondary"
                        @click="resetPost"
                    >
                        Kosongkan
                    </button>
                    <Link href="/posts" class="post-button-secondary">
                        Kembali
                    </Link>
                </div>
            </form>
        </section>
    </Layout>
</template>
