<script setup>
// Mengimpor navigasi Inertia dan utilitas reaktif untuk menu interaktif.
import { Link } from "@inertiajs/vue3";
import { computed, onMounted, ref } from "vue";

// Menyediakan kategori yang dapat dipilih untuk menyaring menu cake.
const categories = [
    "Semua",
    "Cake Ulang Tahun",
    "Cake Wedding",
    "Cupcake",
    "Dessert Box",
];

// Menyimpan daftar produk contoh yang ditampilkan pada bagian menu.
const products = [
    {
        id: 1,
        name: "Rose Bloom Cake",
        price: "Rp 420.000",
        tag: "Best Seller",
        category: "Cake Ulang Tahun",
        tint: "rose",
    },
    {
        id: 2,
        name: "Velvet Pearl",
        price: "Rp 560.000",
        tag: "Wedding",
        category: "Cake Wedding",
        tint: "peach",
    },
    {
        id: 3,
        name: "Berry Love Cup",
        price: "Rp 95.000",
        tag: "Mini",
        category: "Cupcake",
        tint: "berry",
    },
    {
        id: 4,
        name: "Sweet Layer Box",
        price: "Rp 180.000",
        tag: "Fresh",
        category: "Dessert Box",
        tint: "cream",
    },
    {
        id: 5,
        name: "Blush Birthday",
        price: "Rp 390.000",
        tag: "Popular",
        category: "Cake Ulang Tahun",
        tint: "blush",
    },
    {
        id: 6,
        name: "Moonlight Cascade",
        price: "Rp 680.000",
        tag: "Premium",
        category: "Cake Wedding",
        tint: "lavender",
    },
];

// Melacak kategori aktif dan status operasional yang ditampilkan di halaman.
const selectedCategory = ref("Semua");
const statusText = ref("Buka hari ini");

// Menghasilkan daftar produk sesuai kategori yang sedang dipilih.
const filteredProducts = computed(() => {
    if (selectedCategory.value === "Semua") return products;
    return products.filter((item) => item.category === selectedCategory.value);
});

// Mengubah kategori aktif ketika pengunjung memilih filter menu.
function chooseCategory(category) {
    selectedCategory.value = category;
}

// Menggulir halaman dengan halus ke bagian menu produk.
function scrollToMenu() {
    document
        .getElementById("menu")
        ?.scrollIntoView({ behavior: "smooth", block: "start" });
}

// Menyesuaikan teks status toko berdasarkan jam lokal saat halaman dibuka.
onMounted(() => {
    const hour = new Date().getHours();
    statusText.value =
        hour >= 9 && hour < 21
            ? "Kami siap melayani hari ini"
            : "Pesan untuk hari berikutnya";
});
</script>

<template>
    <div class="page-shell">
        <header class="topbar">
            <div class="brand-wrap">
                <div class="brand-mark">B</div>
                <div>
                    <p class="brand-name">Blush & Butter</p>
                    <small>Pastry Atelier</small>
                </div>
            </div>

            <nav class="nav">
                <a href="#about">Tentang</a>
                <a href="#menu">Menu</a>
                <a href="#story">Cerita</a>
            </nav>

            <Link href="/login" class="nav-button">Masuk</Link>
        </header>

        <main class="hero">
            <div class="hero-copy">
                <p class="eyebrow">Sweet moments, baked with love</p>
                <h1>
                    Potongan cake yang bikin hari spesial terasa lebih manis.
                </h1>
                <p class="lead">
                    Dari cake ulang tahun hingga dessert box elegan, kami
                    membuat kue handmade dengan rasa yang lembut, tampilan yang
                    estetik, dan sentuhan personal untuk setiap momenmu.
                </p>

                <div class="cta-row">
                    <button
                        class="primary-btn"
                        type="button"
                        @click="scrollToMenu"
                    >
                        Lihat Menu
                    </button>
                    <Link href="/login" class="secondary-btn"
                        >Masuk Sekarang</Link
                    >
                </div>

                <div class="stats">
                    <div>
                        <strong>2.4K+</strong>
                        <span>Pesanan puas</span>
                    </div>
                    <div>
                        <strong>4.9/5</strong>
                        <span>Rating pelanggan</span>
                    </div>
                    <div>
                        <strong>8 yrs</strong>
                        <span>Pengalaman</span>
                    </div>
                </div>
            </div>

            <div class="hero-visual" aria-label="Cake illustration">
                <div class="card-highlight highlight-one">
                    <span>✨</span>
                    <div>
                        <strong>Handmade</strong>
                        <small>fresh daily</small>
                    </div>
                </div>

                <div class="cake-scene">
                    <div class="cake-shadow"></div>
                    <div class="cake">
                        <div class="cake-plate"></div>
                        <div class="cake-top"></div>
                        <div class="cake-layer layer-one"></div>
                        <div class="cake-layer layer-two"></div>
                        <div class="cake-layer layer-three"></div>
                        <div class="cake-cream cream-1"></div>
                        <div class="cake-cream cream-2"></div>
                        <div class="cake-cream cream-3"></div>
                        <div class="cake-flower flower-1"></div>
                        <div class="cake-flower flower-2"></div>
                        <div class="cake-flower flower-3"></div>
                    </div>
                </div>

                <div class="card-highlight highlight-two">
                    <span>🍓</span>
                    <div>
                        <strong>{{ statusText }}</strong>
                        <small>Order via WhatsApp</small>
                    </div>
                </div>
            </div>
        </main>

        <section class="feature-strip" id="about">
            <article>
                <span>🍰</span>
                <h3>Custom Design</h3>
                <p>Model sesuai tema acara dan warna favoritmu.</p>
            </article>
            <article>
                <span>🥰</span>
                <h3>Rasa Lembut</h3>
                <p>Setiap gigitan terasa halus, creamy, dan memanjakan.</p>
            </article>
            <article>
                <span>🚚</span>
                <h3>Pengiriman Aman</h3>
                <p>Packaging rapi dan aman sampai tujuan.</p>
            </article>
        </section>

        <section class="menu" id="menu">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Our favorites</p>
                    <h2>Menu cakes yang paling dicinta</h2>
                </div>
                <a href="#story">Lihat cerita kami</a>
            </div>

            <div class="filter-row">
                <button
                    v-for="category in categories"
                    :key="category"
                    :class="[
                        'filter-chip',
                        { active: category === selectedCategory },
                    ]"
                    type="button"
                    @click="chooseCategory(category)"
                >
                    {{ category }}
                </button>
            </div>

            <div class="product-grid">
                <article
                    v-for="item in filteredProducts"
                    :key="item.id"
                    class="product-card"
                >
                    <div :class="['product-art', item.tint]">
                        <div class="mini-cake">
                            <span class="mini-layer top"></span>
                            <span class="mini-layer mid"></span>
                            <span class="mini-layer base"></span>
                            <span class="mini-berry"></span>
                        </div>
                    </div>
                    <div class="product-meta">
                        <div class="tag-row">
                            <span class="tag">{{ item.tag }}</span>
                            <span class="price">{{ item.price }}</span>
                        </div>
                        <h3>{{ item.name }}</h3>
                        <p>
                            Dipanggang dengan bahan pilihan dan dekorasi yang
                            anggun untuk momen spesial.
                        </p>
                    </div>
                </article>
            </div>
        </section>

        <section class="story" id="story">
            <div class="story-card">
                <div class="story-text">
                    <p class="eyebrow">Why us</p>
                    <h2>Dibuat dengan hati, dikirim dengan senyuman.</h2>
                    <p>
                        Setiap cake kami dibuat secara handmade, bukan mass
                        production. Kami percaya bahwa momen spesial harus
                        terasa lebih personal, indah, dan memorable dari setiap
                        detailnya.
                    </p>
                    <ul>
                        <li>Telur, butter, dan bahan premium</li>
                        <li>Desain dan warna sesuai preferensi</li>
                        <li>Packaging premium untuk hadiah istimewa</li>
                    </ul>
                </div>
                <div class="story-visual">
                    <div class="portrait-card">
                        <div class="portrait-glow"></div>
                        <div class="portrait-face">
                            <span class="eye eye-left"></span>
                            <span class="eye eye-right"></span>
                            <span class="smile"></span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="cta-banner">
            <div>
                <p class="eyebrow">Ready to order?</p>
                <h2>Siap buat momenmu terasa lebih manis?</h2>
            </div>
            <Link href="/login" class="cta-button">Pesan Sekarang</Link>
        </section>

        <footer class="footer">
            <p>© 2026 Blush & Butter Atelier</p>
            <span>Sweet stories, beautifully baked.</span>
        </footer>
    </div>
</template>

<style scoped>
:global(body) {
    margin: 0;
    font-family: "Segoe UI", sans-serif;
    background: linear-gradient(180deg, #fff9fb 0%, #fff2f5 100%);
    color: #4e2f38;
}

* {
    box-sizing: border-box;
}

button,
a {
    font: inherit;
}

.page-shell {
    min-height: 100vh;
    background:
        radial-gradient(
            circle at top left,
            rgba(255, 184, 205, 0.3),
            transparent 20%
        ),
        radial-gradient(
            circle at bottom right,
            rgba(248, 201, 214, 0.4),
            transparent 24%
        ),
        #fffafc;
    color: #4e2f38;
    padding: 24px clamp(18px, 4vw, 60px) 60px;
}

.topbar,
.hero,
.feature-strip,
.menu,
.story,
.cta-banner,
.footer {
    max-width: 1200px;
    margin: 0 auto;
}

.topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    padding: 16px 0 22px;
}

.brand-wrap {
    display: flex;
    align-items: center;
    gap: 12px;
}

.brand-mark {
    width: 42px;
    height: 42px;
    border-radius: 14px;
    display: grid;
    place-items: center;
    background: linear-gradient(135deg, #f7b7c8, #e6a2b0);
    color: #fff;
    font-weight: 700;
    font-size: 1.3rem;
    box-shadow: 0 12px 24px rgba(228, 121, 149, 0.28);
}

.brand-name {
    margin: 0;
    font-weight: 700;
    letter-spacing: 0.04em;
    font-size: 1rem;
}

.brand-wrap small {
    display: block;
    color: #9a6976;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    font-size: 0.62rem;
}

.nav {
    display: inline-flex;
    align-items: center;
    gap: 28px;
}

.nav a {
    text-decoration: none;
    color: #7a5360;
    font-weight: 600;
}

.nav-button,
.primary-btn,
.secondary-btn,
.cta-button,
.cta-banner button {
    border: none;
    border-radius: 999px;
    cursor: pointer;
    transition:
        transform 0.2s ease,
        box-shadow 0.2s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.nav-button,
.primary-btn,
.cta-button,
.cta-banner button {
    background: linear-gradient(135deg, #f492b0, #e67ea6);
    color: #fff;
    box-shadow: 0 16px 30px rgba(220, 119, 155, 0.28);
}

.nav-button,
.cta-button {
    padding: 0.78rem 1.4rem;
    font-weight: 600;
}

.hero {
    display: grid;
    grid-template-columns: 1.15fr 0.85fr;
    align-items: center;
    gap: 44px;
    padding: 24px 0 32px;
}

.eyebrow {
    margin: 0 0 14px;
    color: #d86d96;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    font-size: 0.74rem;
    font-weight: 700;
}

.hero-copy h1 {
    margin: 0;
    font-size: clamp(2.8rem, 5vw, 5rem);
    line-height: 0.96;
    letter-spacing: -0.05em;
    color: #35232d;
    max-width: 620px;
}

.lead {
    max-width: 560px;
    font-size: 1.08rem;
    line-height: 1.8;
    color: #6d4b59;
    margin: 18px 0 28px;
}

.cta-row {
    display: flex;
    align-items: center;
    gap: 14px;
    flex-wrap: wrap;
}

.primary-btn,
.secondary-btn,
.cta-banner button {
    padding: 1rem 1.7rem;
    font-weight: 700;
}

.secondary-btn {
    background: rgba(255, 255, 255, 0.72);
    border: 1px solid rgba(227, 168, 187, 0.8);
    color: #6e4957;
    box-shadow: none;
    padding: 1rem 1.7rem;
    text-decoration: none;
    border-radius: 999px;
    font-weight: 700;
}

.primary-btn:hover,
.secondary-btn:hover,
.nav-button:hover,
.filter-chip:hover,
.cta-button:hover,
.cta-banner button:hover {
    transform: translateY(-2px);
}

.stats {
    margin-top: 32px;
    display: flex;
    gap: 18px;
    flex-wrap: wrap;
}

.stats div {
    min-width: 120px;
    background: rgba(255, 255, 255, 0.7);
    border: 1px solid rgba(235, 196, 209, 0.8);
    backdrop-filter: blur(8px);
    border-radius: 18px;
    padding: 14px 18px;
    box-shadow: 0 10px 20px rgba(234, 179, 200, 0.12);
}

.stats strong,
.stats span {
    display: block;
}

.stats strong {
    font-size: 1.2rem;
    color: #422c37;
}

.stats span {
    font-size: 0.74rem;
    color: #865d6d;
    margin-top: 4px;
}

.hero-visual {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 560px;
}

.cake-scene {
    position: relative;
    width: min(440px, 100%);
    height: 440px;
    display: grid;
    place-items: center;
}

.cake-shadow {
    position: absolute;
    bottom: 52px;
    width: 260px;
    height: 54px;
    background: rgba(186, 132, 156, 0.18);
    border-radius: 50%;
    filter: blur(8px);
}

.cake {
    position: relative;
    width: 300px;
    height: 300px;
}

.cake-plate {
    position: absolute;
    left: 50%;
    bottom: 18px;
    transform: translateX(-50%);
    width: 220px;
    height: 26px;
    border-radius: 50%;
    background: linear-gradient(180deg, #f4d6dd, #ddb7c3);
    box-shadow: inset 0 6px 8px rgba(255, 255, 255, 0.6);
}

.cake-top {
    position: absolute;
    left: 50%;
    bottom: 112px;
    transform: translateX(-50%);
    width: 180px;
    height: 22px;
    border-radius: 14px 14px 12px 12px;
    background: linear-gradient(180deg, #f9d9e5, #f7bfd2);
}

.cake-layer {
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
    border-radius: 50% 50% 18px 18px;
    box-shadow: inset 0 -10px 0 rgba(255, 255, 255, 0.24);
}

.layer-one {
    bottom: 95px;
    width: 200px;
    height: 72px;
    background: linear-gradient(180deg, #f6d7e4, #f5c6d9);
}

.layer-two {
    bottom: 120px;
    width: 170px;
    height: 64px;
    background: linear-gradient(180deg, #fbe7ef, #f8d7e3);
}

.layer-three {
    bottom: 145px;
    width: 145px;
    height: 58px;
    background: linear-gradient(180deg, #f9eff3, #f8dfe7);
}

.cake-cream {
    position: absolute;
    border-radius: 50%;
    background: #fff6fa;
    box-shadow: 0 0 0 4px rgba(255, 244, 248, 0.5);
}

.cream-1 {
    left: 95px;
    bottom: 146px;
    width: 18px;
    height: 18px;
}
.cream-2 {
    left: 150px;
    bottom: 160px;
    width: 18px;
    height: 18px;
}
.cream-3 {
    left: 200px;
    bottom: 140px;
    width: 18px;
    height: 18px;
}

.cake-flower {
    position: absolute;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: radial-gradient(circle, #ffedf2 0%, #f7bccc 100%);
    box-shadow: 0 0 0 5px rgba(255, 223, 235, 0.5);
}

.flower-1 {
    left: 105px;
    bottom: 182px;
}
.flower-2 {
    left: 148px;
    bottom: 194px;
}
.flower-3 {
    left: 188px;
    bottom: 180px;
}

.card-highlight {
    position: absolute;
    display: flex;
    align-items: center;
    gap: 12px;
    background: rgba(255, 255, 255, 0.78);
    border: 1px solid rgba(240, 197, 210, 0.9);
    border-radius: 18px;
    padding: 10px 14px;
    box-shadow: 0 12px 22px rgba(190, 122, 149, 0.12);
    backdrop-filter: blur(8px);
}

.card-highlight span {
    display: grid;
    place-items: center;
    width: 34px;
    height: 34px;
    border-radius: 12px;
    background: #ffe7f0;
    font-size: 1.2rem;
}

.card-highlight strong,
.card-highlight small {
    display: block;
}

.card-highlight strong {
    color: #472c37;
    font-size: 0.82rem;
}

.card-highlight small {
    color: #8a6072;
    font-size: 0.68rem;
}

.highlight-one {
    top: 18px;
    right: 8px;
}

.highlight-two {
    bottom: 36px;
    left: 8px;
}

.feature-strip {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
    padding: 18px 0 28px;
}

.feature-strip article {
    background: rgba(255, 255, 255, 0.7);
    border: 1px solid rgba(240, 206, 219, 0.8);
    border-radius: 24px;
    padding: 24px 20px;
    box-shadow: 0 12px 30px rgba(222, 182, 198, 0.12);
}

.feature-strip span {
    font-size: 1.7rem;
}

.feature-strip h3 {
    margin: 14px 0 8px;
    color: #402c35;
}

.feature-strip p {
    margin: 0;
    color: #705562;
    line-height: 1.7;
}

.menu {
    padding: 42px 0 18px;
}

.section-heading {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 26px;
}

.section-heading h2 {
    margin: 0;
    font-size: clamp(2rem, 4vw, 3rem);
    letter-spacing: -0.04em;
    color: #351e2a;
}

.section-heading a {
    color: #d66f92;
    text-decoration: none;
    font-weight: 700;
}

.filter-row {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 26px;
}

.filter-chip {
    border: 1px solid rgba(229, 176, 196, 0.9);
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.7);
    color: #6a4a56;
    padding: 0.72rem 1.2rem;
    font-weight: 600;
    cursor: pointer;
}

.filter-chip.active {
    background: linear-gradient(135deg, #f5a9c2, #eb8ca8);
    border-color: transparent;
    color: white;
    box-shadow: 0 12px 24px rgba(220, 119, 155, 0.28);
}

.product-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 22px;
}

.product-card {
    background: rgba(255, 255, 255, 0.7);
    border: 1px solid rgba(237, 204, 216, 0.8);
    border-radius: 26px;
    overflow: hidden;
    box-shadow: 0 14px 28px rgba(237, 191, 207, 0.12);
}

.product-art {
    position: relative;
    display: grid;
    place-items: center;
    height: 180px;
    overflow: hidden;
}

.product-art.rose {
    background: linear-gradient(135deg, #f7d8e4, #f9e5ee);
}
.product-art.peach {
    background: linear-gradient(135deg, #fbe6d6, #f7d8d0);
}
.product-art.berry {
    background: linear-gradient(135deg, #f2dfe8, #f5e2d9);
}
.product-art.cream {
    background: linear-gradient(135deg, #fef4e7, #fbead9);
}
.product-art.blush {
    background: linear-gradient(135deg, #f6d9e2, #ffdfe4);
}
.product-art.lavender {
    background: linear-gradient(135deg, #e9dff7, #f4edf9);
}

.mini-cake {
    position: relative;
    width: 120px;
    height: 120px;
}

.mini-layer {
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
    border-radius: 50% 50% 16px 16px;
}

.mini-layer.top {
    bottom: 44px;
    width: 86px;
    height: 26px;
    background: #f7d7e3;
}

.mini-layer.mid {
    bottom: 25px;
    width: 96px;
    height: 28px;
    background: #f3c8d9;
}

.mini-layer.base {
    bottom: 8px;
    width: 108px;
    height: 28px;
    background: #edb6c7;
}

.mini-berry {
    position: absolute;
    bottom: 58px;
    left: 50%;
    transform: translateX(-50%);
    width: 16px;
    height: 16px;
    border-radius: 50%;
    background: #f0a9b9;
    box-shadow:
        -18px 0 0 #f5d1dc,
        18px 0 0 #f5d1dc;
}

.product-meta {
    padding: 18px 18px 22px;
}

.tag-row {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    align-items: center;
}

.tag {
    display: inline-block;
    background: #fce9ef;
    color: #c65b7b;
    border-radius: 999px;
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 0.04em;
    padding: 0.48rem 0.72rem;
    text-transform: uppercase;
}

.price {
    font-weight: 800;
    color: #4e2f38;
}

.product-meta h3 {
    margin: 14px 0 8px;
    font-size: 1.45rem;
    color: #38252d;
}

.product-meta p {
    margin: 0;
    line-height: 1.7;
    color: #704d5d;
}

.story {
    padding: 42px 0 12px;
}

.story-card {
    background: linear-gradient(
        135deg,
        rgba(255, 255, 255, 0.8),
        rgba(255, 242, 246, 0.9)
    );
    border: 1px solid rgba(238, 203, 216, 0.9);
    border-radius: 32px;
    display: grid;
    grid-template-columns: 1.05fr 0.95fr;
    gap: 24px;
    align-items: center;
    padding: 26px 24px;
    box-shadow: 0 20px 30px rgba(223, 179, 197, 0.12);
}

.story-text h2 {
    margin: 0 0 14px;
    font-size: clamp(2rem, 4vw, 3rem);
    letter-spacing: -0.04em;
    color: #381f2a;
}

.story-text p {
    color: #6c4d5b;
    line-height: 1.8;
}

.story-text ul {
    margin: 18px 0 0;
    padding-left: 18px;
    color: #5f3d4a;
    line-height: 2;
}

.story-visual {
    display: grid;
    place-items: center;
    min-height: 360px;
}

.portrait-card {
    position: relative;
    width: 300px;
    height: 300px;
    background: linear-gradient(180deg, #f6dfe8, #f4cad9);
    border-radius: 36px;
    box-shadow:
        inset 0 0 40px rgba(255, 255, 255, 0.4),
        0 24px 40px rgba(224, 169, 191, 0.2);
    overflow: hidden;
}

.portrait-glow {
    position: absolute;
    inset: 38px 52px 76px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.42);
    filter: blur(14px);
}

.portrait-face {
    position: absolute;
    inset: 0;
}

.eye {
    position: absolute;
    width: 22px;
    height: 22px;
    background: #4b2e36;
    border-radius: 50%;
    top: 118px;
}

.eye-left {
    left: 100px;
}
.eye-right {
    right: 100px;
}

.smile {
    position: absolute;
    left: 50%;
    bottom: 92px;
    transform: translateX(-50%);
    width: 90px;
    height: 42px;
    border-bottom: 6px solid #6b4235;
    border-radius: 0 0 60px 60px;
}

.cta-banner {
    background: linear-gradient(135deg, #f8dce6, #f2c6d5);
    border: 1px solid rgba(217, 170, 188, 0.9);
    border-radius: 28px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    padding: 28px 32px;
    margin-top: 50px;
}

.cta-banner h2 {
    margin: 0;
    font-size: clamp(1.8rem, 3vw, 2.8rem);
    letter-spacing: -0.04em;
    color: #3c1f2b;
}

.footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    padding-top: 18px;
    color: #7c5664;
    font-size: 0.94rem;
}

@media (max-width: 900px) {
    .hero,
    .story-card,
    .product-grid,
    .feature-strip {
        grid-template-columns: 1fr;
    }

    .hero {
        gap: 18px;
    }

    .nav {
        display: none;
    }

    .topbar {
        justify-content: space-between;
    }

    .cta-banner,
    .section-heading,
    .footer {
        flex-direction: column;
        align-items: flex-start;
    }
}
</style>
