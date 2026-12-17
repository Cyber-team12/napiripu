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
                <EnvelopeIcon aria-hidden="true" class="w-3.5 h-3.5 shrink-0" />
                <span>{{ adminEmail }}</span>
              </span>
              <span class="inline-flex items-center gap-1.5">
                <BuildingStorefrontIcon aria-hidden="true" class="w-3.5 h-3.5 shrink-0" />
                <span>Toko: {{ storeForm.store_name }}</span>
              </span>
              <span class="inline-flex items-center gap-1.5">
                <ShieldCheckIcon aria-hidden="true" class="w-3.5 h-3.5 shrink-0" />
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
                <BuildingStorefrontIcon aria-hidden="true" class="w-5 h-5" />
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
                    <TagIcon aria-hidden="true" class="w-4 h-4" />
                  </span>
                  <input v-model="storeForm.store_name" class="inp inp-icon" required />
                </div>
              </div>

              <div>
                <label class="lbl">Alamat Email Toko <span class="text-red-400">*</span></label>
                <div class="inp-icon-wrap">
                  <span class="inp-icon-left">
                    <EnvelopeIcon aria-hidden="true" class="w-4 h-4" />
                  </span>
                  <input v-model="storeForm.store_email" type="email" class="inp inp-icon" required />
                </div>
              </div>

              <div>
                <label class="lbl">No. Telepon <span class="text-red-400">*</span></label>
                <div class="inp-icon-wrap">
                  <span class="inp-icon-left">
                    <PhoneIcon aria-hidden="true" class="w-4 h-4" />
                  </span>
                  <input v-model="storeForm.store_phone" class="inp inp-icon" required />
                </div>
              </div>

              <div>
                <label class="lbl">Bahasa</label>
                <div class="inp-icon-wrap">
                  <span class="inp-icon-left">
                    <GlobeAltIcon aria-hidden="true" class="w-4 h-4" />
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
              <CheckCircleIcon aria-hidden="true" class="w-4 h-4" />
              <span>{{ storeForm.processing ? 'Menyimpan...' : 'Simpan Profil' }}</span>
            </button>
          </div>
        </div>

        <!-- Right Panel: Ubah Kata Sandi -->
        <div class="adm-subcard flex flex-col justify-between">
          <div>
            <div class="flex items-center gap-3 mb-5">
              <span class="w-9 h-9 rounded-xl bdg-pk flex items-center justify-center shrink-0">
                <LockClosedIcon aria-hidden="true" class="w-5 h-5" />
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
                    <KeyIcon aria-hidden="true" class="w-4 h-4" />
                  </span>
                  <input
                    v-model="passForm.current"
                    :type="showPass.current ? 'text' : 'password'"
                    class="inp inp-icon inp-icon-end"
                    placeholder="Masukkan password saat ini"
                  />
                  <button type="button" class="inp-icon-right" @click="showPass.current = !showPass.current" title="Tampilkan password" aria-label="Tampilkan atau sembunyikan password saat ini">
                    <EyeIcon v-if="!showPass.current" aria-hidden="true" class="w-4 h-4" />
                    <EyeSlashIcon v-else aria-hidden="true" class="w-4 h-4" />
                  </button>
                </div>
              </div>

              <div>
                <label class="lbl">Kata Sandi Baru <span class="text-red-400">*</span></label>
                <div class="inp-icon-wrap">
                  <span class="inp-icon-left">
                    <LockClosedIcon aria-hidden="true" class="w-4 h-4" />
                  </span>
                  <input
                    v-model="passForm.next"
                    :type="showPass.next ? 'text' : 'password'"
                    class="inp inp-icon inp-icon-end"
                    placeholder="Minimal 8 karakter"
                  />
                  <button type="button" class="inp-icon-right" @click="showPass.next = !showPass.next" title="Tampilkan password" aria-label="Tampilkan atau sembunyikan password baru">
                    <EyeIcon v-if="!showPass.next" aria-hidden="true" class="w-4 h-4" />
                    <EyeSlashIcon v-else aria-hidden="true" class="w-4 h-4" />
                  </button>
                </div>
              </div>

              <div>
                <label class="lbl">Konfirmasi Kata Sandi Baru <span class="text-red-400">*</span></label>
                <div class="inp-icon-wrap">
                  <span class="inp-icon-left">
                    <ShieldCheckIcon aria-hidden="true" class="w-4 h-4" />
                  </span>
                  <input
                    v-model="passForm.confirm"
                    :type="showPass.confirm ? 'text' : 'password'"
                    class="inp inp-icon inp-icon-end"
                    placeholder="Ulangi password baru"
                  />
                  <button type="button" class="inp-icon-right" @click="showPass.confirm = !showPass.confirm" title="Tampilkan password" aria-label="Tampilkan atau sembunyikan konfirmasi password">
                    <EyeIcon v-if="!showPass.confirm" aria-hidden="true" class="w-4 h-4" />
                    <EyeSlashIcon v-else aria-hidden="true" class="w-4 h-4" />
                  </button>
                </div>
              </div>
            </form>
          </div>

          <div class="mt-5 pt-4 border-t border-white/10 flex justify-end">
            <button type="submit" form="passwordForm" class="btn-r">
              <ShieldCheckIcon aria-hidden="true" class="w-4 h-4" />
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
              <TruckIcon aria-hidden="true" class="w-5 h-5" />
            </span>
            <div>
              <p class="text-base font-bold text-white leading-tight">Tarif Ongkir per Jarak</p>
              <p class="text-xs text-gray-400 mt-0.5">Skema tarif pengiriman domestik berdasarkan radius jarak.</p>
            </div>
          </div>

          <button type="button" class="btn-r shrink-0" @click="showToast('Tarif diperbarui!')">
            <ArrowPathIcon aria-hidden="true" class="w-4 h-4" />
            <span>Update Tarif</span>
          </button>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3">
          <div v-for="(tier, i) in shippingTiers" :key="i" class="rounded-xl border border-white/10 p-3 space-y-2">
            <div class="flex items-center justify-between gap-2">
              <span class="inline-flex items-center gap-1.5 text-sm text-gray-300">
                <MapPinIcon aria-hidden="true" class="w-4 h-4 text-gray-400 shrink-0" />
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
        <CheckCircleIcon aria-hidden="true" class="w-4 h-4 shrink-0 text-[#89CFF0]" />
        <span>{{ toastMsg }}</span>
      </div>
    </Transition>
  </AdminLayout>
</template>

<script setup>
import { computed, reactive, ref } from 'vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import {
  ArrowPathIcon,
  BuildingStorefrontIcon,
  CheckCircleIcon,
  EnvelopeIcon,
  EyeIcon,
  EyeSlashIcon,
  GlobeAltIcon,
  KeyIcon,
  LockClosedIcon,
  MapPinIcon,
  PhoneIcon,
  ShieldCheckIcon,
  TagIcon,
  TruckIcon,
} from '@heroicons/vue/24/outline';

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
