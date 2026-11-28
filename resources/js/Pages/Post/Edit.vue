<script setup>
// Mengimpor state reaktif, navigasi Inertia, dan layout utama aplikasi.
import { reactive } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import Layout from '../../Layouts/App.vue';

// Mengisi form dengan data post yang dipilih serta menerima error validasi.
const props = defineProps({
    post: {
        type: Object,
        required: true,
    },
    errors: {
        type: Object,
        default: () => ({}),
    },
});

// Menyalin nilai awal post agar perubahan form tidak langsung mengubah props.
const post = reactive({
    title: props.post.title,
    content: props.post.content,
});

// Mengirim perubahan post ke Laravel menggunakan ID post yang sedang diedit.
function updatePost() {
    router.put(`/posts/${props.post.id}`, post);
}
</script>

<template>
    <Layout>
        <section class="post-form-card">
            <p class="posts-eyebrow">Ruang kreasi</p>
            <h1 class="posts-title">Edit Post</h1>
            <p class="posts-description">
                Perbarui judul atau konten post pilihanmu.
            </p>

            <form class="post-form" @submit.prevent="updatePost">
                <div class="post-form-field">
                    <label class="post-form-label" for="title">Judul Post</label>
                    <input
                        id="title"
                        v-model="post.title"
                        class="post-form-control"
                        type="text"
                        placeholder="Masukkan judul post"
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
                        placeholder="Masukkan konten post"
                    ></textarea>
                    <p v-if="errors.content" class="post-form-error">
                        {{ errors.content }}
                    </p>
                </div>

                <div class="post-form-actions">
                    <button type="submit" class="post-button-primary">
                        Simpan Perubahan
                    </button>
                    <Link href="/posts" class="post-button-secondary">
                        Batal
                    </Link>
                </div>
            </form>
        </section>
    </Layout>
</template>
