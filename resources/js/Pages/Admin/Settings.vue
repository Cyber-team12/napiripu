<template>
  <AdminLayout title="Pengaturan">
    <Head title="Admin - Pengaturan" />

    <div class="card space-y-5">
      <div
        class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-5 border-b border-white/10"
      >
        <div class="flex items-start sm:items-center gap-4">
          <div
            class="w-14 h-14 rounded-2xl bg-gradient-to-br from-[#89CFF0] to-[#FF85A1] text-[#060d17] keep-dark-text flex items-center justify-center text-2xl font-bold font-display shrink-0 shadow-lg"
          >
            {{ adminInitial }}
          </div>
          <div class="min-w-0">
            <div class="flex items-center gap-2 flex-wrap">
              <h2 class="text-xl font-bold font-display text-white tracking-tight">{{ adminName }}</h2>
              <span class="bdg bdg-ok">Owner</span>
              <span class="bdg bdg-bl">Aktif</span>
            </div>
            <div
              class="flex flex-wrap items-center gap-x-4 gap-y-1.5 mt-1.5 text-xs sm:text-sm text-gray-400"
            >
              <span class="inline-flex items-center gap-1.5">
                <EnvelopeIcon aria-hidden="true" class="w-3.5 h-3.5 shrink-0" />
                <span>{{ adminEmail }}</span>
              </span>
              <span class="inline-flex items-center gap-1.5">
                <BuildingStorefrontIcon aria-hidden="true" class="w-3.5 h-3.5 shrink-0" />
                <span>Toko: {{ settings.store_name }}</span>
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

      <div class="grid lg:grid-cols-2 gap-5">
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
              <div v-for="field in storeFields" :key="field.key">
                <label :for="field.key" class="lbl">
                  {{ field.label }} <span v-if="field.required" class="text-red-400">*</span>
                </label>
                <div class="inp-icon-wrap">
                  <span class="inp-icon-left">
                    <component :is="field.icon" aria-hidden="true" class="w-4 h-4" />
                  </span>
                  <input
                    :id="field.key"
                    v-model="storeForm[field.key]"
                    :type="field.type"
                    :required="field.required"
                    :maxlength="field.max"
                    class="inp inp-icon"
                  />
                </div>
                <p v-if="storeForm.errors[field.key]" role="alert" class="text-xs text-red-400 mt-1">
                  {{ storeForm.errors[field.key] }}
                </p>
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
              <div v-for="field in passwordFields" :key="field.key">
                <label :for="field.key" class="lbl">{{ field.label }}</label>
                <div class="inp-icon-wrap">
                  <span class="inp-icon-left">
                    <component :is="field.icon" aria-hidden="true" class="w-4 h-4" />
                  </span>
                  <input
                    :id="field.key"
                    v-model="passForm[field.key]"
                    :type="showPass[field.key] ? 'text' : 'password'"
                    :autocomplete="field.key === 'current_password' ? 'current-password' : 'new-password'"
                    :placeholder="field.placeholder"
                    :minlength="field.key === 'current_password' ? undefined : 8"
                    class="inp inp-icon inp-icon-end"
                    required
                  />
                  <button
                    type="button"
                    class="inp-icon-right"
                    @click="showPass[field.key] = !showPass[field.key]"
                    :aria-label="'Tampilkan atau sembunyikan ' + field.label.toLowerCase()"
                    :aria-pressed="!!showPass[field.key]"
                  >
                    <EyeIcon v-if="!showPass[field.key]" aria-hidden="true" class="w-4 h-4" />
                    <EyeSlashIcon v-else aria-hidden="true" class="w-4 h-4" />
                  </button>
                </div>
                <p v-if="passForm.errors[field.key]" role="alert" class="text-xs text-red-400 mt-1">
                  {{ passForm.errors[field.key] }}
                </p>
              </div>
            </form>
          </div>

          <div class="mt-5 pt-4 border-t border-white/10 flex justify-end">
            <button type="submit" form="passwordForm" class="btn-r" :disabled="passForm.processing">
              <ShieldCheckIcon aria-hidden="true" class="w-4 h-4" />
              <span>{{ passForm.processing ? 'Menyimpan...' : 'Perbarui Kata Sandi' }}</span>
            </button>
          </div>
        </div>
      </div>

      <div class="adm-subcard">
        <div class="flex items-center gap-3 mb-4">
          <span class="w-9 h-9 rounded-xl bdg-ok flex items-center justify-center shrink-0">
            <TruckIcon aria-hidden="true" class="w-5 h-5" />
          </span>
          <div>
            <p class="text-base font-bold text-white leading-tight">Tarif pengiriman cadangan</p>
            <p class="text-xs text-gray-400 mt-0.5">
              Checkout memakai tarif ini jika tarif Biteship tidak tersedia.
            </p>
          </div>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3">
          <div
            v-for="option in fallbackCouriers"
            :key="option.key"
            class="rounded-xl border border-white/10 p-3 space-y-2"
          >
            <p class="text-sm text-gray-300">{{ option.courier_name }} {{ option.courier_service_name }}</p>
            <p class="font-mono adm-num font-semibold">{{ formatRupiah(option.price) }}</p>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { computed, reactive } from 'vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { formatRupiah } from '@/utils/format';
import {
  BuildingStorefrontIcon,
  CheckCircleIcon,
  EnvelopeIcon,
  EyeIcon,
  EyeSlashIcon,
  KeyIcon,
  LockClosedIcon,
  MapPinIcon,
  PhoneIcon,
  ShieldCheckIcon,
  TagIcon,
  TruckIcon,
} from '@heroicons/vue/24/outline';

const props = defineProps({
  settings: { type: Object, required: true },
  fallbackCouriers: { type: Array, required: true },
});

const page = usePage();
const adminName = computed(() => page.props.auth?.user?.name || 'Admin NAPIRIPU');
const adminEmail = computed(() => page.props.auth?.user?.email);
const adminInitial = computed(() => adminName.value.charAt(0).toUpperCase());

const storeFields = [
  { key: 'store_name', label: 'Nama Toko', type: 'text', icon: TagIcon, required: true, max: 255 },
  { key: 'store_email', label: 'Alamat Email Toko', type: 'email', icon: EnvelopeIcon, required: true, max: 255 },
  { key: 'store_phone', label: 'No. Telepon', type: 'tel', icon: PhoneIcon, required: true, max: 30 },
  { key: 'store_address', label: 'Alamat Toko', type: 'text', icon: MapPinIcon, required: false, max: 500 },
];

const storeForm = useForm({
  store_name: props.settings.store_name,
  store_email: props.settings.store_email,
  store_phone: props.settings.store_phone,
  store_address: props.settings.store_address ?? '',
});

const passwordFields = [
  { key: 'current_password', label: 'Kata Sandi Saat Ini', icon: KeyIcon, placeholder: 'Masukkan password saat ini' },
  { key: 'password', label: 'Kata Sandi Baru', icon: LockClosedIcon, placeholder: 'Minimal 8 karakter' },
  {
    key: 'password_confirmation',
    label: 'Konfirmasi Kata Sandi Baru',
    icon: ShieldCheckIcon,
    placeholder: 'Ulangi password baru',
  },
];

const passForm = useForm({ current_password: '', password: '', password_confirmation: '' });
const showPass = reactive({});

const saveStoreInfo = () => {
  storeForm.post(route('admin.settings.update'), { preserveScroll: true });
};

const submitPassword = () => {
  passForm.put(route('profile.password'), {
    preserveScroll: true,
    onSuccess: () => {
      passForm.reset();
      for (const { key } of passwordFields) showPass[key] = false;
    },
  });
};
</script>
