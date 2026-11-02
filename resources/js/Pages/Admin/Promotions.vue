<template>
  <AdminLayout title="Promosi">
    <Head title="Admin - Promosi" />

    <!-- Toolbar -->
    <div class="report-toolbar mb-4">
      <p class="text-xs" style="color:var(--ow)">{{ activeCount }} promosi aktif</p>
      <button class="btn-r" @click="showModal = true">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Promosi
      </button>
    </div>

    <!-- Promo Cards Grid -->
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3 mb-6">
      <div v-for="p in promotions.data" :key="p.id" class="card relative">
        <div class="flex items-start justify-between mb-2">
          <span class="bdg" :class="p.is_active ? 'bdg-ok' : 'bdg-er'">
            {{ p.is_active ? 'Active' : 'Inactive' }}
          </span>
          <div class="flex items-center gap-1">
            <button class="btn-i" @click="toggleActive(p)" style="width:24px;height:24px" :title="p.is_active ? 'Nonaktifkan' : 'Aktifkan'">
              <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path v-if="p.is_active" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
              </svg>
            </button>
            <button class="btn-i" @click="deletePromo(p)" style="width:24px;height:24px" title="Hapus">
              <svg class="w-3 h-3 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
          </div>
        </div>

        <p class="font-semibold text-sm text-white">{{ p.name }}</p>
        <p class="text-[10px] mt-1" style="color:var(--pk)">
          {{ formatType(p.type) }} {{ p.value ? '— ' + (p.type === 'percentage' ? p.value + '% off' : 'Rp ' + formatPrice(p.value)) : '' }}
        </p>
        <p class="text-[10px] mt-1" style="color:var(--ow);opacity:.6">
          {{ formatDate(p.starts_at) }} → {{ formatDate(p.ends_at) }}
        </p>
        <p class="text-[10px] mt-1 text-gray-400">
          Kode: <span class="font-mono text-[#89CFF0] font-bold">{{ p.code }}</span>
          <span v-if="p.description"> · {{ p.description }}</span>
        </p>
      </div>

      <div v-if="!promotions.data || promotions.data.length === 0" class="card sm:col-span-2 lg:col-span-3 py-12 text-center text-gray-500">
        Belum ada promosi dibuat
      </div>
    </div>

    <!-- Add Promo Modal -->
    <div v-if="showModal" class="modal-overlay open" @click.self="showModal = false">
      <div class="modal-box max-w-md">
        <div class="p-6">
          <h3 class="font-display text-base font-bold uppercase mb-4 text-white">Tambah Promosi</h3>

          <form @submit.prevent="submitPromo" class="space-y-3">
            <div>
              <label class="lbl">Nama Promosi *</label>
              <input v-model="form.name" class="inp" placeholder="cth: Flash Sale 40% OFF" required />
            </div>
            <div>
              <label class="lbl">Kode Promo *</label>
              <input v-model="form.code" class="inp" placeholder="cth: NAPIRIPU40" required />
            </div>
            <div>
              <label class="lbl">Tipe Promosi</label>
              <select v-model="form.type" class="inp">
                <option value="percentage">Diskon Persentase (%)</option>
                <option value="fixed">Diskon Nominal (Rp)</option>
                <option value="free_shipping">Gratis Ongkir</option>
              </select>
            </div>
            <div>
              <label class="lbl">Nilai Diskon</label>
              <input v-model.number="form.value" type="number" class="inp" min="0" required />
            </div>
            <div class="grid grid-cols-2 gap-2">
              <div>
                <label class="lbl">Mulai</label>
                <input v-model="form.starts_at" type="date" class="inp" />
              </div>
              <div>
                <label class="lbl">Berakhir</label>
                <input v-model="form.ends_at" type="date" class="inp" />
              </div>
            </div>
            <div>
              <label class="lbl">Produk / Scope / Deskripsi</label>
              <input v-model="form.description" class="inp" placeholder="Semua Produk / Minimal Rp 150.000" />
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

const props = defineProps({
  promotions: Object,
});

const showModal = ref(false);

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
