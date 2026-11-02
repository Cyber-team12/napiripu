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
          <label class="lbl">Nama Lengkap</label>
          <input v-model="form.name" type="text" class="inp" placeholder="Nama kamu" required autofocus />
          <p v-if="form.errors.name" class="text-xs text-red-400 mt-1">{{ form.errors.name }}</p>
        </div>

        <div class="login-field">
          <label class="lbl">Email</label>
          <input v-model="form.email" type="email" class="inp" placeholder="email@contoh.com" required />
          <p v-if="form.errors.email" class="text-xs text-red-400 mt-1">{{ form.errors.email }}</p>
        </div>

        <div class="login-field">
          <label class="lbl">No. Telepon / WhatsApp</label>
          <input v-model="form.phone" type="tel" class="inp" placeholder="0812-3456-7890" />
        </div>

        <div class="login-field">
          <label class="lbl">Password</label>
          <input v-model="form.password" type="password" class="inp" placeholder="Minimal 8 karakter" required />
          <p v-if="form.errors.password" class="text-xs text-red-400 mt-1">{{ form.errors.password }}</p>
        </div>

        <div class="login-field">
          <label class="lbl">Konfirmasi Password</label>
          <input v-model="form.password_confirmation" type="password" class="inp" placeholder="Ulangi password" required />
        </div>

        <button type="submit" :disabled="form.processing" class="btn-r login-submit">
          {{ form.processing ? 'Memproses...' : 'Daftar Sekarang' }}
        </button>
      </form>

      <p class="text-center text-xs text-gray-400 mt-5">
        Sudah punya akun? <Link :href="route('login')" class="text-[#89CFF0] hover:underline font-semibold">Masuk di sini</Link>
      </p>
      <div class="text-center mt-3">
        <Link :href="route('home')" class="text-[11px] text-gray-500 hover:text-gray-300">← Kembali ke Beranda</Link>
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
