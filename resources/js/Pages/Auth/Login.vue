<template>
  <div class="login-screen">
    <Head title="Masuk - NAPIRIPU" />

    <div class="login-card animate-fadeInUp">
      <div class="login-brand">
        <Link :href="route('home')" class="login-logo inline-block">
          NAPI<span style="color:#fff">RIPU.</span>
        </Link>
        <p class="text-xs uppercase tracking-wider text-gray-400 mt-1">K-Pop Fanmade Store</p>
      </div>

      <form @submit.prevent="submit" class="login-form">
        <div class="login-field">
          <label for="login-email" class="lbl">Email</label>
          <input id="login-email" v-model="form.email" type="email" class="inp" :class="{ '!border-red-500': form.errors.email }" placeholder="email@contoh.com" required autofocus />
          <p v-if="form.errors.email" class="text-xs text-red-400 mt-1">{{ form.errors.email }}</p>
        </div>

        <div class="login-field">
          <label for="login-password" class="lbl">Password</label>
          <input id="login-password" v-model="form.password" type="password" class="inp" :class="{ '!border-red-500': form.errors.password }" placeholder="Masukkan kata sandi" required />
          <p v-if="form.errors.password" class="text-xs text-red-400 mt-1">{{ form.errors.password }}</p>
        </div>

        <div class="flex items-center justify-between text-xs text-gray-400">
          <label class="flex items-center gap-2 cursor-pointer">
            <input v-model="form.remember" type="checkbox" class="rounded border-gray-600 bg-white/10 text-[#89CFF0] focus:ring-[#89CFF0]" />
            <span>Ingat saya</span>
          </label>
        </div>

        <button type="submit" :disabled="form.processing" class="btn-r login-submit">
          {{ form.processing ? 'Memproses...' : 'Masuk ke Akun' }}
        </button>

        <!-- Quick Demo Credentials -->
        <div class="pt-3 border-t border-white/10 text-center">
          <p class="text-[11px] uppercase font-semibold tracking-wider text-gray-400 mb-2.5">Isi Cepat Akun Demo</p>
          <div class="flex gap-2 justify-center">
            <button type="button" @click="fillAdmin" class="btn-g !text-xs !py-1.5 !px-3">
              Admin
            </button>
            <button type="button" @click="fillCustomer" class="btn-g !text-xs !py-1.5 !px-3">
              Customer
            </button>
          </div>
        </div>
      </form>

      <p class="text-center text-xs text-gray-400 mt-5">
        Belum punya akun? <Link :href="route('register')" class="text-[#89CFF0] hover:underline font-semibold">Daftar sekarang</Link>
      </p>
      <div class="text-center mt-3">
        <Link :href="route('home')" class="inline-flex items-center gap-1 text-xs text-gray-400 hover:text-white transition-colors duration-150">
          <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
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
  email: '',
  password: '',
  remember: true,
});

const fillAdmin = () => {
  form.email = 'admin@napiripu.com';
  form.password = 'password';
};

const fillCustomer = () => {
  form.email = 'ayu@email.com';
  form.password = 'password';
};

const submit = () => {
  form.post(route('login'), {
    onFinish: () => form.reset('password'),
  });
};
</script>
