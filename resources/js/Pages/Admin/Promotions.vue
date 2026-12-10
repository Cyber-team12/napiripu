<template>
  <AdminLayout title="Promosi">
    <Head title="Admin - Promosi" />

    <!-- Toolbar -->
    <div class="report-toolbar mb-5">
      <p class="text-sm font-medium text-gray-300">
        <span class="font-mono font-bold adm-num">{{ activeCount }}</span> promosi aktif
      </p>
      <button type="button" class="btn-r" @click="showModal = true">
        <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Promosi
      </button>
    </div>

    <!-- Promo Cards Grid -->
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
      <div v-for="p in promotions.data" :key="p.id" class="card relative">
        <div class="flex items-start justify-between mb-3">
          <span class="bdg" :class="p.is_active ? 'bdg-ok' : 'bdg-er'">
            {{ p.is_active ? 'Active' : 'Inactive' }}
          </span>
          <div class="flex items-center gap-1.5">
            <button type="button" class="btn-i" @click="toggleActive(p)" :title="p.is_active ? 'Nonaktifkan' : 'Aktifkan'" :aria-label="(p.is_active ? 'Nonaktifkan promosi ' : 'Aktifkan promosi ') + p.name">
              <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path v-if="p.is_active" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
              </svg>
            </button>
            <button type="button" class="btn-i" @click="deletePromo(p)" title="Hapus" :aria-label="'Hapus promosi ' + p.name">
              <svg aria-hidden="true" class="w-4 h-4 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
          </div>
        </div>

        <p class="font-semibold text-base text-white">{{ p.name }}</p>
        <p class="text-sm mt-1.5 font-medium text-gray-300">
          {{ formatType(p.type) }}
          <span v-if="p.value" class="font-mono font-bold adm-num">
            — {{ p.type === 'percentage' ? p.value + '% off' : 'Rp ' + formatPrice(p.value) }}
          </span>
        </p>
        <p class="text-xs sm:text-sm mt-1.5 text-gray-400">
          {{ formatDate(p.starts_at) }} - {{ formatDate(p.ends_at) }}
        </p>
        <p class="text-xs sm:text-sm mt-1.5 text-gray-400">
          Kode: <span class="font-mono text-white font-bold">{{ p.code }}</span>
          <span v-if="p.description"> · {{ p.description }}</span>
        </p>
      </div>

      <div v-if="!promotions.data || promotions.data.length === 0" class="card sm:col-span-2 lg:col-span-3 py-12 text-center text-gray-400">
        Belum ada promosi dibuat
      </div>
    </div>

    <AdminPagination v-if="promotions.links?.length > 3" :paginator="promotions" />

    <!-- Add Promo Modal -->
    <div v-if="showModal" class="modal-overlay open" @click.self="showModal = false">
      <div role="dialog" aria-modal="true" aria-labelledby="admPromoModalTitle" class="modal-box max-w-md">
        <div class="p-6">
          <div class="flex items-center justify-between mb-4">
            <h3 id="admPromoModalTitle" class="font-display text-base font-bold uppercase text-white">Tambah Promosi</h3>
            <button type="button" class="text-gray-400 hover:text-white p-1.5 rounded-lg" aria-label="Tutup modal promosi" @click="showModal = false">
              <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
          </div>

          <form @submit.prevent="submitPromo" class="space-y-3">
            <div>
              <label for="promo-name" class="lbl">Nama Promosi *</label>
              <input id="promo-name" v-model="form.name" class="inp" :class="{ '!border-red-500': form.errors.name }" placeholder="cth: Flash Sale 40% OFF" required />
              <p v-if="form.errors.name" class="text-xs text-red-400 mt-1">{{ form.errors.name }}</p>
            </div>
            <div>
              <label for="promo-code" class="lbl">Kode Promo *</label>
              <input id="promo-code" v-model="form.code" class="inp" :class="{ '!border-red-500': form.errors.code }" placeholder="cth: NAPIRIPU40" required />
              <p v-if="form.errors.code" class="text-xs text-red-400 mt-1">{{ form.errors.code }}</p>
            </div>
            <div>
              <label for="promo-type" class="lbl">Tipe Promosi</label>
              <select id="promo-type" v-model="form.type" class="inp">
                <option value="percentage">Diskon Persentase (%)</option>
                <option value="fixed">Diskon Nominal (Rp)</option>
                <option value="free_shipping">Gratis Ongkir</option>
              </select>
            </div>
            <div>
              <label for="promo-val" class="lbl">Nilai Diskon</label>
              <input id="promo-val" v-model.number="form.value" type="number" class="inp" min="0" required />
            </div>
            <div class="grid grid-cols-2 gap-2">
              <div>
                <label for="promo-start" class="lbl">Mulai</label>
                <input id="promo-start" v-model="form.starts_at" type="date" class="inp" />
              </div>
              <div>
                <label for="promo-end" class="lbl">Berakhir</label>
                <input id="promo-end" v-model="form.ends_at" type="date" class="inp" />
              </div>
            </div>
            <div>
              <label for="promo-desc" class="lbl">Produk / Scope / Deskripsi</label>
              <input id="promo-desc" v-model="form.description" class="inp" placeholder="Semua Produk / Minimal Rp 150.000" />
            </div>

            <div class="flex gap-2 pt-4">
              <button type="submit" class="btn-r flex-1 justify-center" :disabled="form.processing">
                Simpan
              </button>
              <button type="button" class="btn-g flex-1 justify-center" @click="showModal = false">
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
import { useEscapeKey } from '@/composables/useEscapeKey';

const props = defineProps({
  promotions: Object,
});

const showModal = ref(false);
useEscapeKey(() => showModal.value, () => { showModal.value = false; });

const activeCount = computed(() => {
  return (props.promotions?.data || []).filter(p => p.is_active).length;
});

const formatPrice = (p) => new Intl.NumberFormat('id-ID').format(p || 0);

const formatDate = (d) => {
  if (!d) return 'Seterusnya';
  return new Date(d).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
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

const form = useForm({
  name: '',
  code: '',
  type: 'percentage',
  value: 15,
  starts_at: new Date().toISOString().slice(0, 10),
  ends_at: '2026-12-31',
  description: 'Semua Produk',
  is_active: true,
});

const submitPromo = () => {
  form.post(route('admin.promotions.store'), {
    onSuccess: () => {
      showModal.value = false;
      form.reset();
    },
  });
};

const toggleActive = (p) => {
  router.put(route('admin.promotions.update', p.id), {
    toggle_active: true,
  }, { preserveScroll: true });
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
