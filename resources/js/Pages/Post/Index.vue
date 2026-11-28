<script setup>
// Mengimpor navigasi Inertia dan layout yang membungkus halaman post.
import { Link } from '@inertiajs/vue3';
import Layout from '../../Layouts/App.vue';

// Menerima daftar post dari controller dan memberi nilai kosong jika belum ada data.
defineProps({
    posts: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <Layout>
        <section>
            <div class="posts-heading">
                <div>
                    <p class="posts-eyebrow">Ruang kreasi</p>
                    <h1 class="posts-title">Kelola Post</h1>
                    <p class="posts-description">
                        Lihat dan atur semua cerita serta informasi yang kamu
                        bagikan.
                    </p>
                </div>

                <Link href="/posts/create" class="post-button-primary">
                    + Buat Post
                </Link>
            </div>

            <!-- Menampilkan pesan sukses dari Laravel setelah operasi CRUD. -->
            <div
                v-if="$page.props.flash?.message"
                class="posts-flash"
                role="status"
            >
                {{ $page.props.flash.message }}
            </div>

            <div class="posts-table-card">
                <!-- Menampilkan tabel saat setidaknya ada satu post. -->
                <div v-if="posts.length" class="posts-table-wrap">
                    <table class="posts-table">
                        <thead>
                            <tr>
                                <th scope="col">Judul</th>
                                <th scope="col">Konten</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="post in posts" :key="post.id">
                                <td class="post-title-cell">{{ post.title }}</td>
                                <td class="post-content-cell">
                                    {{ post.content }}
                                </td>
                                <td>
                                    <div class="post-actions">
                                        <Link
                                            :href="`/posts/${post.id}/edit`"
                                            class="post-button-primary"
                                        >
                                            Edit
                                        </Link>
                                        <Link
                                            :href="`/posts/${post.id}`"
                                            method="delete"
                                            as="button"
                                            type="button"
                                            class="post-button-danger"
                                            :preserve-scroll="true"
                                        >
                                            Hapus
                                        </Link>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Menampilkan petunjuk membuat post pertama saat daftar masih kosong. -->
                <div v-else class="posts-empty">
                    <div class="posts-empty-icon" aria-hidden="true">✦</div>
                    <h2>Belum ada post</h2>
                    <p>Mulai dengan membuat post pertamamu.</p>
                    <Link href="/posts/create" class="post-button-primary">
                        Buat Post Pertama
                    </Link>
                </div>
            </div>
        </section>
    </Layout>
</template>
