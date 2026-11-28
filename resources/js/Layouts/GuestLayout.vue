<script setup>
// Mengimpor logo merek dan tautan Inertia untuk halaman pengunjung.
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <!-- Menyediakan tampilan merek dan kartu konten untuk halaman login/registrasi. -->
    <div class="auth-shell">
        <div class="brand-block">
            <Link href="/" class="brand-link">
                <ApplicationLogo class="brand-logo" />
                <span class="brand-name">Blush &amp; Butter</span>
            </Link>
        </div>

        <div class="auth-card">
            <slot />
        </div>
    </div>
</template>

<style scoped>
.auth-shell {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 2rem 1rem;
    background:
        radial-gradient(circle at top, rgba(255, 211, 224, 0.8), transparent 30%),
        linear-gradient(135deg, #fff5f7 0%, #ffe9ef 20%, #fff8f2 100%);
}

.brand-block {
    margin-bottom: 1.25rem;
}

.brand-link {
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    text-decoration: none;
    color: #4a2c36;
}

.brand-logo {
    width: 4rem;
    height: 4rem;
    color: #b94572;
    filter: drop-shadow(0 10px 18px rgba(185, 69, 114, 0.2));
}

.brand-name {
    font-size: 1.1rem;
    font-weight: 700;
    letter-spacing: 0.04em;
}

.auth-card {
    width: min(100%, 28rem);
    overflow: hidden;
    border: 1px solid rgba(185, 69, 114, 0.12);
    border-radius: 1.5rem;
    background: rgba(255, 255, 255, 0.9);
    box-shadow: 0 28px 60px rgba(129, 62, 89, 0.14);
    backdrop-filter: blur(8px);
}
</style>
