<template>
  <AdminLayout title="Pengaturan">
    <Head title="Admin - Pengaturan" />

    <!-- Unified Single Settings Card -->
    <div class="card space-y-5">
      <!-- Top Header Banner: Admin Identity + Role & Hak Akses (Owner Only) -->
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-5 border-b border-white/10">
        <div class="flex items-start sm:items-center gap-4">
          <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-[#89CFF0] to-[#FF85A1] text-[#060d17] keep-dark-text flex items-center justify-center text-2xl font-bold font-display shrink-0 shadow-lg">
            {{ adminInitial }}
          </div>
          <div class="min-w-0">
            <div class="flex items-center gap-2 flex-wrap">
              <h2 class="text-xl font-bold font-display text-white tracking-tight">{{ adminName }}</h2>
              <span class="bdg bdg-ok">Owner</span>
              <span class="bdg bdg-bl">Aktif</span>
            </div>
            <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 mt-1.5 text-xs sm:text-sm text-gray-400">
              <span class="inline-flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <span>{{ adminEmail }}</span>
              </span>
              <span class="inline-flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M3 9l1-5h16l1 5M4 9v11a1 1 0 001 1h14a1 1 0 001-1V9"/>
                </svg>
                <span>Toko: {{ storeForm.store_name }}</span>
              </span>
              <span class="inline-flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
                <span>Akses: Full Access</span>
              </span>
            </div>
          </div>
        </div>

        <div class="adm-subcard !py-2.5 !px-4 flex flex-col md:items-end justify-center shrink-0">
          <span class="text-xs text-gray-400">Role Pengelola:</span>
          <span class="bdg bdg-ok mt-1">Owner · Full Access</span>
        </div>
      </div>

      <!-- Two-Column Side-by-Side Inner Panels -->
      <div class="grid lg:grid-cols-2 gap-5">
        <!-- Left Panel: Informasi Toko -->
        <div class="adm-subcard flex flex-col justify-between">
          <div>
            <div class="flex items-center gap-3 mb-5">
              <span class="w-9 h-9 rounded-xl bdg-bl flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M3 9l1-5h16l1 5M4 9v11a1 1 0 001 1h14a1 1 0 001-1V9M9 21v-6a1 1 0 011-1h4a1 1 0 011 1v6"/>
                </svg>
              </span>
              <div>
                <p class="text-base font-bold text-white leading-tight">Informasi Toko</p>
                <p class="text-xs text-gray-400 mt-0.5">Perbarui informasi profil toko dan kontak admin.</p>
              </div>
            </div>

            <form id="storeInfoForm" @submit.prevent="saveStoreInfo" class="space-y-3.5">
              <div>
                <label class="lbl">Nama Toko <span class="text-red-400">*</span></label>
                <div class="inp-icon-wrap">
                  <span class="inp-icon-left">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                  </span>
                  <input v-model="storeForm.store_name" class="inp inp-icon" required />
                </div>
              </div>

              <div>
                <label class="lbl">Alamat Email Toko <span class="text-red-400">*</span></label>
                <div class="inp-icon-wrap">
                  <span class="inp-icon-left">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                  </span>
                  <input v-model="storeForm.store_email" type="email" class="inp inp-icon" required />
                </div>
              </div>

              <div>
                <label class="lbl">No. Telepon <span class="text-red-400">*</span></label>
                <div class="inp-icon-wrap">
                  <span class="inp-icon-left">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                  </span>
                  <input v-model="storeForm.store_phone" class="inp inp-icon" required />
                </div>
              </div>

              <div>
                <label class="lbl">Bahasa</label>
                <div class="inp-icon-wrap">
                  <span class="inp-icon-left">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9"/>
                    </svg>
                  </span>
                  <select class="inp inp-icon">
                    <option>Indonesia</option>
                    <option>English</option>
                    <option>Korean</option>
                  </select>
                </div>
              </div>

              <div class="adm-info-amber rounded-xl px-4 py-3 text-xs leading-relaxed">
                <strong>Informasi:</strong> Role dan hak akses pengelola penuh hanya aktif untuk akun Owner toko.
              </div>
            </form>
          </div>

          <div class="mt-5 pt-4 border-t border-white/10 flex justify-end">
            <button type="submit" form="storeInfoForm" class="btn-r" :disabled="storeForm.processing">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
              </svg>
              <span>{{ storeForm.processing ? 'Menyimpan...' : 'Simpan Profil' }}</span>
            </button>
          </div>
        </div>

        <!-- Right Panel: Ubah Kata Sandi -->
        <div class="adm-subcard flex flex-col justify-between">
          <div>
            <div class="flex items-center gap-3 mb-5">
              <span class="w-9 h-9 rounded-xl bdg-pk flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
              </span>
              <div>
                <p class="text-base font-bold text-white leading-tight">Ubah Kata Sandi</p>
                <p class="text-xs text-gray-400 mt-0.5">Pastikan akun menggunakan password baru yang kuat.</p>
              </div>
            </div>

            <form id="passwordForm" @submit.prevent="submitPassword" class="space-y-3.5">
              <div>
                <label class="lbl">Kata Sandi Saat Ini <span class="text-red-400">*</span></label>
                <div class="inp-icon-wrap">
                  <span class="inp-icon-left">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                    </svg>
                  </span>
                  <input
                    v-model="passForm.current"
                    :type="showPass.current ? 'text' : 'password'"
                    class="inp inp-icon inp-icon-end"
                    placeholder="Masukkan password saat ini"
                  />
                  <button type="button" class="inp-icon-right" @click="showPass.current = !showPass.current" title="Tampilkan password" aria-label="Tampilkan atau sembunyikan password saat ini">
                    <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                      <path v-if="!showPass.current" stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                      <path v-else stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M3 3l18 18"/>
                    </svg>
                  </button>
                </div>
              </div>

              <div>
                <label class="lbl">Kata Sandi Baru <span class="text-red-400">*</span></label>
                <div class="inp-icon-wrap">
                  <span class="inp-icon-left">
                    <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                  </span>
                  <input
                    v-model="passForm.next"
                    :type="showPass.next ? 'text' : 'password'"
                    class="inp inp-icon inp-icon-end"
                    placeholder="Minimal 8 karakter"
                  />
                  <button type="button" class="inp-icon-right" @click="showPass.next = !showPass.next" title="Tampilkan password" aria-label="Tampilkan atau sembunyikan password baru">
                    <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                      <path v-if="!showPass.next" stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                      <path v-else stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M3 3l18 18"/>
                    </svg>
                  </button>
                </div>
              </div>

              <div>
                <label class="lbl">Konfirmasi Kata Sandi Baru <span class="text-red-400">*</span></label>
                <div class="inp-icon-wrap">
                  <span class="inp-icon-left">
                    <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                  </span>
                  <input
                    v-model="passForm.confirm"
                    :type="showPass.confirm ? 'text' : 'password'"
                    class="inp inp-icon inp-icon-end"
                    placeholder="Ulangi password baru"
                  />
                  <button type="button" class="inp-icon-right" @click="showPass.confirm = !showPass.confirm" title="Tampilkan password" aria-label="Tampilkan atau sembunyikan konfirmasi password">
                    <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                      <path v-if="!showPass.confirm" stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                      <path v-else stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M3 3l18 18"/>
                    </svg>
                  </button>
                </div>
              </div>
            </form>
          </div>

          <div class="mt-5 pt-4 border-t border-white/10 flex justify-end">
            <button type="submit" form="passwordForm" class="btn-r">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
              </svg>
              <span>Perbarui Kata Sandi</span>
            </button>
          </div>
        </div>
      </div>

      <!-- Bottom Full-Width Panel: Tarif Ongkir per Jarak -->
      <div class="adm-subcard">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
          <div class="flex items-center gap-3">
            <span class="w-9 h-9 rounded-xl bdg-ok flex items-center justify-center shrink-0">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>
              </svg>
            </span>
            <div>
              <p class="text-base font-bold text-white leading-tight">Tarif Ongkir per Jarak</p>
              <p class="text-xs text-gray-400 mt-0.5">Skema tarif pengiriman domestik berdasarkan radius jarak.</p>
            </div>
          </div>

          <button type="button" class="btn-r shrink-0" @click="showToast('Tarif diperbarui!')">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
            <span>Update Tarif</span>
          </button>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3">
          <div v-for="(tier, i) in shippingTiers" :key="i" class="rounded-xl border border-white/10 p-3 space-y-2">
            <div class="flex items-center justify-between gap-2">
              <span class="inline-flex items-center gap-1.5 text-sm text-gray-300">
                <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/>
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span class="font-mono adm-num font-semibold">{{ tier.range }}</span> km
              </span>
              <span v-if="tier.free" class="bdg bdg-ok font-mono">GRATIS</span>
            </div>

            <div v-if="!tier.free" class="inp-icon-wrap">
              <span class="inp-icon-left font-mono text-xs font-bold">Rp</span>
              <input v-model="tier.cost" class="inp inp-icon font-mono adm-num" />
            </div>
            <p v-else class="text-xs text-gray-400 pt-1">Bebas ongkos kirim jarak dekat</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Local Feedback Toast -->
    <Transition name="slide-up">
      <div v-if="toastMsg" role="status" class="fixed bottom-6 right-6 z-50 glass rounded-xl px-5 py-3 border-l-4 border-[#89CFF0] text-sm font-medium shadow-xl flex items-center gap-2.5">
        <svg aria-hidden="true" class="w-4 h-4 shrink-0 text-[#89CFF0]" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
        </svg>
        <span>{{ toastMsg }}</span>
      </div>
    </Transition>
  </AdminLayout>
</template>

<script setup>
import { computed, reactive, ref } from 'vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
  settings: Object,
});

const page = usePage();
const adminName = computed(() => page.props.auth?.user?.name || 'Admin NAPIRIPU');
const adminEmail = computed(() => page.props.auth?.user?.email || 'admin@napiripu.com');
const adminInitial = computed(() => adminName.value.charAt(0).toUpperCase());

const storeForm = useForm({
  store_name: props.settings?.store_name || 'NAPIRIPU.',
  store_email: props.settings?.store_email || 'napiripu.store@gmail.com',
  store_phone: props.settings?.store_phone || '+62 812-3456-7890',
  store_address: props.settings?.store_address || 'Jakarta, Indonesia',
});

const passForm = reactive({
  current: '',
  next: '',
  confirm: '',
});

const showPass = reactive({
  current: false,
  next: false,
  confirm: false,
});

const shippingTiers = ref([
  { range: '0 — 3', free: true, cost: '0' },
  { range: '3 — 10', free: false, cost: '8000' },
  { range: '10 — 25', free: false, cost: '15000' },
  { range: '25+', free: false, cost: '25000' },
]);

const toastMsg = ref('');
let toastTimer = null;

const saveStoreInfo = () => {
  storeForm.post(route('admin.settings.update'), {
    preserveScroll: true,
  });
};

const submitPassword = () => {
  if (!passForm.current || !passForm.next) {
    showToast('Mohon isi password saat ini dan password baru.');
    return;
  }
  if (passForm.next.length < 8) {
    showToast('Kata sandi baru minimal 8 karakter.');
    return;
  }
  if (passForm.next !== passForm.confirm) {
    showToast('Konfirmasi kata sandi tidak cocok.');
    return;
  }
  passForm.current = '';
  passForm.next = '';
  passForm.confirm = '';
  showToast('Password diperbarui!');
};

const showToast = (msg) => {
  toastMsg.value = msg;
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => { toastMsg.value = ''; }, 2500);
};
</script>
