<template>
  <AdminLayout title="Promosi">
    <Head title="Admin - Promosi" />

    <div class="report-toolbar mb-5">
      <div
        class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/5 border border-white/10 text-sm text-gray-300"
      >
        <TagIcon aria-hidden="true" class="w-4 h-4 adm-num shrink-0" />
        <span><span class="font-mono font-bold adm-num">{{ resolvedActiveCount }}</span> promosi aktif</span>
      </div>
      <button type="button" class="btn-r" @click="openCreateModal">
        <PlusIcon aria-hidden="true" class="w-4 h-4" />
        <span>Tambah Promosi</span>
      </button>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
      <div v-for="p in promotions.data" :key="p.id" class="card relative">
        <div class="flex items-start justify-between mb-3">
          <div class="flex items-center gap-2">
            <span
              class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0"
              :class="p.is_active ? 'bdg-ok' : 'bdg-er'"
            >
              <ReceiptPercentIcon
                v-if="p.type === 'percentage' || p.type === 'fixed' || p.type === 'bundle'"
                aria-hidden="true"
                class="w-4 h-4"
              />
              <TruckIcon v-else-if="p.type === 'free_shipping'" aria-hidden="true" class="w-4 h-4" />
              <TagIcon v-else aria-hidden="true" class="w-4 h-4" />
            </span>
            <span class="bdg" :class="p.is_active ? 'bdg-ok' : 'bdg-er'">
              {{ p.is_active ? 'Active' : 'Inactive' }}
            </span>
          </div>
          <div class="flex items-center gap-1.5">
            <button
              type="button"
              class="btn-i"
              @click="openEditModal(p)"
              title="Edit"
              :aria-label="'Edit promosi ' + p.name"
            >
              <PencilSquareIcon aria-hidden="true" class="w-4 h-4" />
            </button>
            <button
              type="button"
              class="btn-i"
              @click="toggleActive(p)"
              :title="p.is_active ? 'Nonaktifkan' : 'Aktifkan'"
              :aria-label="(p.is_active ? 'Nonaktifkan promosi ' : 'Aktifkan promosi ') + p.name"
            >
              <PauseCircleIcon v-if="p.is_active" aria-hidden="true" class="w-4 h-4" />
              <PlayCircleIcon v-else aria-hidden="true" class="w-4 h-4" />
            </button>
            <button
              type="button"
              class="btn-i"
              @click="deletePromo(p)"
              title="Hapus"
              :aria-label="'Hapus promosi ' + p.name"
            >
              <TrashIcon aria-hidden="true" class="w-4 h-4 text-red-400" />
            </button>
          </div>
        </div>

        <p class="font-semibold text-base text-white">{{ p.name }}</p>
        <p class="text-sm mt-1.5 font-medium text-gray-300">
          {{ formatType(p.type) }}
          <span v-if="p.type === 'free_shipping'" class="font-mono font-bold adm-num">
            — {{ p.value > 0 ? 'Maks. Rp ' + formatPrice(p.value) : 'Gratis Penuh' }}
          </span>
          <span v-else-if="p.value" class="font-mono font-bold adm-num">
            — {{ p.type === 'percentage' ? p.value + '% off' : 'Rp ' + formatPrice(p.value) }}
          </span>
        </p>

        <p class="text-xs sm:text-sm mt-1.5 text-gray-400">
          {{ formatPeriod(p.starts_at, p.ends_at) }}
        </p>

        <p class="text-xs sm:text-sm mt-1.5 text-gray-400">
          Kode: <span class="font-mono text-white font-bold">{{ p.code }}</span>
          <span v-if="p.min_purchase > 0"> · Min. Rp {{ formatPrice(p.min_purchase) }}</span>
          <span v-if="p.max_discount"> · Maks. Rp {{ formatPrice(p.max_discount) }}</span>
        </p>

        <p class="text-xs mt-1.5 text-gray-400 tabular-nums">
          Dipakai: <span class="font-mono font-semibold text-white">{{ p.usage_count || 0 }}</span>{{ p.usage_limit ? ' / ' + p.usage_limit : 'x' }}
          <span v-if="p.description"> · {{ p.description }}</span>
        </p>
      </div>

      <div v-if="!promotions.data || promotions.data.length === 0" class="card sm:col-span-2 lg:col-span-3">
        <AdminEmptyState
          :icon="TagIcon"
          message="Belum ada promosi dibuat"
          hint="Klik Tambah Promosi untuk membuat kode diskon atau promo gratis ongkir."
        />
      </div>
    </div>

    <AdminPagination v-if="promotions.links?.length > 3" :paginator="promotions" />

    <div v-if="showModal" class="modal-overlay open" @click.self="closeModal">
      <div
        role="dialog"
        aria-modal="true"
        aria-labelledby="admPromoModalTitle"
        class="modal-box max-w-lg max-h-[90vh] overflow-y-auto"
      >
        <div class="p-6">
          <div class="flex items-center justify-between mb-4">
            <h3 id="admPromoModalTitle" class="font-display text-base font-bold uppercase text-white">
              {{ editingPromo ? 'Edit Promosi' : 'Tambah Promosi' }}
            </h3>
            <button
              type="button"
              class="text-gray-400 hover:text-white p-1.5 rounded-lg"
              aria-label="Tutup modal promosi"
              @click="closeModal"
            >
              <XMarkIcon aria-hidden="true" class="w-4 h-4" />
            </button>
          </div>

          <form @submit.prevent="submitPromo" class="space-y-3">
            <div>
              <label for="promo-name" class="lbl">Nama Promosi *</label>
              <input
                id="promo-name"
                v-model="form.name"
                class="inp"
                :class="{ '!border-red-500': form.errors.name }"
                placeholder="cth: Flash Sale 15% OFF"
                required
              />
              <p v-if="form.errors.name" class="text-xs text-red-400 mt-1">{{ form.errors.name }}</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label for="promo-code" class="lbl">Kode Promo *</label>
                <input
                  id="promo-code"
                  :value="form.code"
                  @input="form.code = $event.target.value.toUpperCase()"
                  class="inp font-mono uppercase"
                  :class="{ '!border-red-500': form.errors.code }"
                  placeholder="cth: NAPIRIPU15"
                  required
                />
                <p v-if="form.errors.code" class="text-xs text-red-400 mt-1">{{ form.errors.code }}</p>
              </div>
              <div>
                <label for="promo-type" class="lbl">Tipe Promosi</label>
                <select
                  id="promo-type"
                  v-model="form.type"
                  class="inp"
                  :class="{ '!border-red-500': form.errors.type }"
                >
                  <option value="percentage">Diskon Persentase (%)</option>
                  <option value="fixed">Diskon Nominal (Rp)</option>
                  <option value="free_shipping">Gratis Ongkir</option>
                  <option value="bundle">Bundle Deal (Rp)</option>
                </select>
                <p v-if="form.errors.type" class="text-xs text-red-400 mt-1">{{ form.errors.type }}</p>
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label for="promo-val" class="lbl">{{ valueFieldLabel }}</label>
                <input
                  id="promo-val"
                  v-model.number="form.value"
                  type="number"
                  class="inp"
                  :class="{ '!border-red-500': form.errors.value }"
                  :min="form.type === 'free_shipping' ? 0 : 1"
                  :max="form.type === 'percentage' ? 100 : undefined"
                  :required="form.type !== 'free_shipping'"
                />
                <p v-if="form.errors.value" class="text-xs text-red-400 mt-1">{{ form.errors.value }}</p>
              </div>
              <div v-if="form.type === 'percentage'">
                <label for="promo-max-discount" class="lbl">Maks. Potongan (Rp, opsional)</label>
                <input
                  id="promo-max-discount"
                  v-model="form.max_discount"
                  type="number"
                  class="inp"
                  :class="{ '!border-red-500': form.errors.max_discount }"
                  min="0"
                  placeholder="Kosong = tanpa batas"
                />
                <p v-if="form.errors.max_discount" class="text-xs text-red-400 mt-1">{{ form.errors.max_discount }}</p>
              </div>
              <div>
                <label for="promo-usage-limit" class="lbl">Kuota Pemakaian (opsional)</label>
                <input
                  id="promo-usage-limit"
                  v-model="form.usage_limit"
                  type="number"
                  class="inp"
                  :class="{ '!border-red-500': form.errors.usage_limit }"
                  min="1"
                  placeholder="Kosong = tanpa batas"
                />
                <p v-if="form.errors.usage_limit" class="text-xs text-red-400 mt-1">{{ form.errors.usage_limit }}</p>
              </div>
              <div>
                <label for="promo-min-purchase" class="lbl">Min. Belanja (Rp)</label>
                <input
                  id="promo-min-purchase"
                  v-model="form.min_purchase"
                  type="number"
                  class="inp"
                  :class="{ '!border-red-500': form.errors.min_purchase }"
                  min="0"
                  placeholder="0"
                />
                <p v-if="form.errors.min_purchase" class="text-xs text-red-400 mt-1">{{ form.errors.min_purchase }}</p>
              </div>
              <div>
                <label for="promo-per-user" class="lbl">Batas per Akun</label>
                <input
                  id="promo-per-user"
                  v-model="form.per_user_limit"
                  type="number"
                  class="inp"
                  :class="{ '!border-red-500': form.errors.per_user_limit }"
                  min="1"
                  placeholder="1"
                />
                <p v-if="form.errors.per_user_limit" class="text-xs text-red-400 mt-1">
                  {{ form.errors.per_user_limit }}
                </p>
              </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
              <div>
                <label for="promo-start" class="lbl">Mulai</label>
                <input
                  id="promo-start"
                  v-model="form.starts_at"
                  type="date"
                  class="inp"
                  :class="{ '!border-red-500': form.errors.starts_at }"
                />
                <p v-if="form.errors.starts_at" class="text-xs text-red-400 mt-1">{{ form.errors.starts_at }}</p>
              </div>
              <div>
                <label for="promo-end" class="lbl">Berakhir</label>
                <input
                  id="promo-end"
                  v-model="form.ends_at"
                  type="date"
                  class="inp"
                  :class="{ '!border-red-500': form.errors.ends_at }"
                />
                <p v-if="form.errors.ends_at" class="text-xs text-red-400 mt-1">{{ form.errors.ends_at }}</p>
              </div>
            </div>

            <div>
              <label for="promo-desc" class="lbl">Produk / Scope / Deskripsi</label>
              <input
                id="promo-desc"
                v-model="form.description"
                class="inp"
                :class="{ '!border-red-500': form.errors.description }"
                placeholder="Semua Produk / Minimal belanja Rp 100.000"
              />
              <p v-if="form.errors.description" class="text-xs text-red-400 mt-1">{{ form.errors.description }}</p>
            </div>

            <label
              class="inline-flex items-center gap-2 text-xs sm:text-sm text-gray-300 cursor-pointer pt-1"
            >
              <input type="checkbox" v-model="form.is_active" class="rounded border-white/20" />
              <span>Aktifkan promosi segera</span>
            </label>

            <div class="flex gap-2 pt-3">
              <button
                type="submit"
                class="btn-r flex-1 justify-center disabled:opacity-50"
                :disabled="form.processing"
              >
                {{ form.processing ? 'Menyimpan...' : (editingPromo ? 'Update Promosi' : 'Simpan') }}
              </button>
              <button type="button" class="btn-g flex-1 justify-center" @click="closeModal">
                Batal
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import AdminPagination from '@/Components/AdminPagination.vue';
import AdminEmptyState from '@/Components/AdminEmptyState.vue';
import {
  PauseCircleIcon,
  PencilSquareIcon,
  PlayCircleIcon,
  PlusIcon,
  ReceiptPercentIcon,
  TagIcon,
  TrashIcon,
  TruckIcon,
  XMarkIcon,
} from '@heroicons/vue/24/outline';
import { useEscapeKey } from '@/composables/useEscapeKey';
import { formatPriceOrZero as formatPrice } from '@/utils/format';

const props = defineProps({
  promotions: Object,
  activeCount: Number,
});

const showModal = ref(false);
const editingPromo = ref(null);

const inputDate = new Intl.DateTimeFormat('sv-SE', { timeZone: 'Asia/Jakarta' });
const displayDate = new Intl.DateTimeFormat('id-ID', {
  timeZone: 'Asia/Jakarta', day: 'numeric', month: 'short', year: 'numeric',
});

const toDateInput = (value) => {
  if (!value) return '';
  const date = new Date(value);
  if (Number.isNaN(date.getTime())) return '';
  return inputDate.format(date);
};

const form = useForm(() => ({
  name: '',
  code: '',
  type: 'percentage',
  value: 15,
  min_purchase: 0,
  max_discount: '',
  usage_limit: '',
  per_user_limit: 1,
  starts_at: toDateInput(new Date()),
  ends_at: '',
  description: '',
  is_active: true,
}));

const closeModal = () => {
  showModal.value = false;
  editingPromo.value = null;
  form.clearErrors();
};

useEscapeKey(() => showModal.value, closeModal);

const resolvedActiveCount = computed(() => {
  if (typeof props.activeCount === 'number') return props.activeCount;
  return (props.promotions?.data || []).filter((p) => p.is_active).length;
});

const valueFieldLabel = computed(() => {
  const map = {
    percentage: 'Persentase Diskon (%) *',
    fixed: 'Nominal Potongan (Rp) *',
    free_shipping: 'Maks. Subsidi Ongkir (Rp, 0 = Penuh)',
    bundle: 'Potongan Bundle (Rp) *',
  };
  return map[form.type] || 'Nilai Diskon';
});

const formatDate = (value) => displayDate.format(new Date(value));

const formatPeriod = (start, end) => {
  if (!start && !end) return 'Berlaku seterusnya';
  if (start && !end) return `Mulai ${formatDate(start)}`;
  if (!start && end) return `Sampai ${formatDate(end)}`;
  return `${formatDate(start)} - ${formatDate(end)}`;
};

const formatType = (tp) => {
  const map = {
    percentage: 'DISKON',
    fixed: 'POTONGAN',
    free_shipping: 'GRATIS ONGKIR',
    bundle: 'BUNDLE DEAL',
  };
  return map[tp] || tp?.toUpperCase();
};

const openCreateModal = () => {
  editingPromo.value = null;
  form.resetAndClearErrors();
  showModal.value = true;
};

const openEditModal = (p) => {
  editingPromo.value = p;
  form.clearErrors();
  form.name = p.name || '';
  form.code = p.code || '';
  form.type = p.type || 'percentage';
  form.value = p.value ?? 0;
  form.min_purchase = p.min_purchase ?? 0;
  form.max_discount = p.max_discount ?? '';
  form.usage_limit = p.usage_limit ?? '';
  form.per_user_limit = p.per_user_limit ?? 1;
  form.starts_at = toDateInput(p.starts_at);
  form.ends_at = toDateInput(p.ends_at);
  form.description = p.description || '';
  form.is_active = Boolean(p.is_active);
  showModal.value = true;
};

const submitPromo = () => {
  const options = {
    preserveScroll: true,
    onSuccess: () => {
      closeModal();
    },
  };

  if (editingPromo.value) {
    form.put(route('admin.promotions.update', editingPromo.value.id), options);
  } else {
    form.post(route('admin.promotions.store'), options);
  }
};

const toggleActive = (p) => {
  router.put(
    route('admin.promotions.update', p.id),
    {
      toggle_active: true,
    },
    { preserveScroll: true },
  );
};

const deletePromo = (p) => {
  if (confirm(`Hapus promosi "${p.name}"?`)) {
    router.delete(route('admin.promotions.destroy', p.id), { preserveScroll: true });
  }
};
</script>

<style scoped>
.report-toolbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 14px;
  flex-wrap: wrap;
}
</style>
