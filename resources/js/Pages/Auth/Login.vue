<script setup>
// Mengimpor komponen form bersama untuk membangun halaman login.
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

// Menerima status dari server untuk opsi reset password dan notifikasi login.
defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

// Menyimpan nilai field login serta status pilihan "ingat saya".
const form = useForm({
    email: '',
    password: '',
    remember: false,
});

// Mengirim kredensial ke rute login dan membersihkan password setelah proses selesai.
const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Masuk" />

        <div v-if="status" class="status-box">
            {{ status }}
        </div>

        <div class="auth-header">
            <p class="eyebrow">Selamat datang</p>
            <h1>Masuk ke akunmu</h1>
            <p>Silakan masukkan email dan password untuk melanjutkan.</p>
        </div>

        <form @submit.prevent="submit" class="auth-form">
            <div>
                <InputLabel for="email" value="Email" />

                <TextInput
                    id="email"
                    type="email"
                    class="mt-1 block w-full"
                    v-model="form.email"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="you@example.com"
                />

                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div class="mt-4">
                <div class="label-row">
                    <InputLabel for="password" value="Password" />
                    <Link
                        v-if="canResetPassword"
                        :href="route('password.request')"
                        class="forgot-link"
                    >
                        Lupa password?
                    </Link>
                </div>

                <TextInput
                    id="password"
                    type="password"
                    class="mt-1 block w-full"
                    v-model="form.password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan password"
                />

                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <div class="mt-4 block">
                <label class="remember-row">
                    <Checkbox name="remember" v-model:checked="form.remember" />
                    <span>Ingat saya</span>
                </label>
            </div>

            <div class="mt-6">
                <PrimaryButton
                    class="submit-btn"
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                >
                    Masuk
                </PrimaryButton>
            </div>

            <p class="signup-note">
                Belum punya akun?
                <Link :href="route('register')" class="signup-link">Daftar</Link>
            </p>
        </form>
    </GuestLayout>
</template>

<style scoped>
.status-box {
    margin-bottom: 1rem;
    border-radius: 0.75rem;
    background: rgba(34, 197, 94, 0.1);
    border: 1px solid rgba(34, 197, 94, 0.2);
    color: #166534;
    font-size: 0.875rem;
    font-weight: 600;
    padding: 0.75rem 1rem;
}

.auth-header {
    padding: 1.5rem 1.5rem 0.5rem;
}

.eyebrow {
    margin: 0;
    color: #b94572;
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 0.12em;
    font-weight: 800;
}

.auth-header h1 {
    margin: 0.55rem 0 0.35rem;
    color: #2d1a20;
    font-size: clamp(1.8rem, 3vw, 2.4rem);
    line-height: 1.2;
    font-weight: 800;
}

.auth-header p {
    margin: 0;
    color: #6b4b58;
    font-size: 0.92rem;
}

.auth-form {
    padding: 1.5rem;
}

.label-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
}

.forgot-link,
.signup-link {
    color: #b94572;
    text-decoration: none;
    font-size: 0.8rem;
    font-weight: 600;
}

.forgot-link:hover,
.signup-link:hover {
    text-decoration: underline;
}

.remember-row {
    display: inline-flex;
    align-items: center;
    gap: 0.65rem;
    color: #564149;
    font-size: 0.9rem;
}

.submit-btn {
    width: 100%;
    justify-content: center;
    border-radius: 0.9rem;
    background: linear-gradient(135deg, #c54d7b 0%, #d97b98 100%);
    color: white;
    box-shadow: 0 18px 30px rgba(197, 77, 123, 0.28);
}

.submit-btn:hover {
    background: linear-gradient(135deg, #b5406d 0%, #ce6c8d 100%);
}

.signup-note {
    margin-top: 1.25rem;
    text-align: center;
    color: #6b4b58;
    font-size: 0.9rem;
}
</style>
