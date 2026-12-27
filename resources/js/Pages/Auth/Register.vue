<template>
  <div class="login-screen">
    <Head title="Daftar Akun - NAPIRIPU" />

    <div class="login-card animate-fadeInUp">
      <div class="login-brand">
        <Link :href="route('home')" class="login-logo inline-block">
          NAPI<span style="color:#fff">RIPU.</span>
        </Link>
        <p class="text-xs uppercase tracking-wider text-gray-400 mt-1">Buat Akun Pelanggan</p>
      </div>

      <form @submit.prevent="submit" class="login-form">
        <div class="login-field">
          <label for="reg-name" class="lbl">Nama Lengkap</label>
          <input
            id="reg-name"
            v-model="form.name"
            type="text"
            class="inp"
            :class="{ '!border-red-500': form.errors.name }"
            placeholder="Nama lengkap"
            required
            autofocus
          />
          <p v-if="form.errors.name" class="text-xs text-red-400 mt-1">{{ form.errors.name }}</p>
        </div>

        <div class="login-field">
          <label for="reg-email" class="lbl">Email</label>
          <input
            id="reg-email"
            v-model="form.email"
            type="email"
            class="inp"
            :class="{ '!border-red-500': form.errors.email }"
            placeholder="email@contoh.com"
            required
          />
          <p v-if="form.errors.email" class="text-xs text-red-400 mt-1">{{ form.errors.email }}</p>
        </div>

        <div class="login-field">
          <label for="reg-phone" class="lbl">No. Telepon / WhatsApp</label>
          <input id="reg-phone" v-model="form.phone" type="tel" class="inp" placeholder="0812-3456-7890" />
        </div>

        <div class="login-field">
          <label for="reg-password" class="lbl">Password</label>
          <input
            id="reg-password"
            v-model="form.password"
            type="password"
            class="inp"
            :class="{ '!border-red-500': form.errors.password }"
            placeholder="Minimal 8 karakter"
            required
          />
          <p v-if="form.errors.password" class="text-xs text-red-400 mt-1">{{ form.errors.password }}</p>
        </div>

        <div class="login-field">
          <label for="reg-password-confirm" class="lbl">Konfirmasi Password</label>
          <input
            id="reg-password-confirm"
            v-model="form.password_confirmation"
            type="password"
            class="inp"
            placeholder="Ulangi password"
            required
          />
        </div>

        <button type="submit" :disabled="form.processing" class="btn-r login-submit">
          {{ form.processing ? 'Memproses...' : 'Daftar Sekarang' }}
        </button>
      </form>

      <p class="text-center text-xs text-gray-400 mt-5">
        Sudah punya akun? <Link :href="route('login')" class="text-[#89CFF0] hover:underline font-semibold">Masuk di sini</Link>
      </p>
      <div class="text-center mt-3">
        <Link
          :href="route('home')"
          class="inline-flex items-center gap-1 text-xs text-gray-400 hover:text-white transition-colors duration-150"
        >
          <svg
            aria-hidden="true"
            class="w-3.5 h-3.5"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            viewBox="0 0 24 24"
          >
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
          </svg>
          <span>Kembali ke Beranda</span>
        </Link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
  name: '',
  email: '',
  phone: '',
  password: '',
  password_confirmation: '',
});

const submit = () => {
  form.post(route('register'), {
    onFinish: () => form.reset('password', 'password_confirmation'),
  });
};
</script>
