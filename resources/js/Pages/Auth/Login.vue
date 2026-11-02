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
          <label class="lbl">Email</label>
          <input v-model="form.email" type="email" class="inp" placeholder="email@contoh.com" required autofocus />
          <p v-if="form.errors.email" class="text-xs text-red-400 mt-1">{{ form.errors.email }}</p>
        </div>

        <div class="login-field">
          <label class="lbl">Password</label>
          <input v-model="form.password" type="password" class="inp" placeholder="••••••••" required />
          <p v-if="form.errors.password" class="text-xs text-red-400 mt-1">{{ form.errors.password }}</p>
        </div>

        <div class="flex items-center justify-between text-xs text-gray-400">
          <label class="flex items-center gap-1.5 cursor-pointer">
            <input v-model="form.remember" type="checkbox" class="rounded border-gray-600 bg-white/10 text-[#89CFF0] focus:ring-[#89CFF0]" />
            Ingat saya
          </label>
        </div>

        <button type="submit" :disabled="form.processing" class="btn-r login-submit">
          {{ form.processing ? 'Memproses...' : 'Masuk' }}
        </button>

        <!-- Quick Demo Credentials -->
        <div class="pt-3 border-t border-white/10 text-center">
          <p class="text-[10px] uppercase font-bold tracking-wider text-gray-500 mb-2">Akun Demo (Klik untuk isi cepat)</p>
          <div class="flex gap-2 justify-center">
            <button type="button" @click="fillAdmin" class="btn-g text-[10px] py-1 px-2.5">
              👑 Admin
            </button>
            <button type="button" @click="fillCustomer" class="btn-g text-[10px] py-1 px-2.5">
              🛍️ Customer
            </button>
          </div>
        </div>
      </form>

      <p class="text-center text-xs text-gray-400 mt-5">
        Belum punya akun? <Link :href="route('register')" class="text-[#89CFF0] hover:underline font-semibold">Daftar sekarang</Link>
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
