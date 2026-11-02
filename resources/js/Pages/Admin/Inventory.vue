<template>
  <AdminLayout title="Inventory">
    <Head title="Inventory" />

    <!-- Stat Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-4">
      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Total Stok</p>
        <p class="font-display text-xl font-bold mt-1" style="color:var(--bl)">{{ stats.total_stock?.toLocaleString('id-ID') }}</p>
      </div>
      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Stok Menipis</p>
        <p class="font-display text-xl font-bold mt-1" style="color:var(--wa,#f59e0b)">{{ stats.low_stock }}</p>
      </div>
      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Stok Habis</p>
        <p class="font-display text-xl font-bold mt-1" style="color:var(--rh,#ef4444)">{{ stats.out_of_stock }}</p>
      </div>
      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Total SKU</p>
        <p class="font-display text-xl font-bold mt-1" style="color:var(--inf,#38bdf8)">{{ stats.total_sku }}</p>
      </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-3">
      <!-- Stock Table -->
      <div class="card">
        <p class="section-kicker mb-2">Stok Produk</p>
        <div class="overflow-x-auto">
          <table class="tbl">
            <thead>
              <tr>
                <th>Produk</th>
                <th>Stok</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="p in products" :key="p.id">
                <td class="font-semibold" style="color:var(--wh)">{{ p.name }}</td>
                <td class="font-mono" :style="{ color: stockColor(p) }">{{ p.stock }}</td>
                <td><span class="bdg" :class="stockBadge(p)">{{ stockLabel(p) }}</span></td>
                <td>
                  <button class="btn-r" style="padding:4px 9px;font-size:.65rem" @click="openAdjust(p)">Adjust</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Inventory Log -->
      <div class="card">
        <p class="section-kicker mb-2">Riwayat Perubahan</p>
        <div class="overflow-x-auto">
          <table class="tbl">
            <thead>
              <tr>
                <th>Tgl</th>
                <th>Produk</th>
                <th>Tipe</th>
                <th>Qty</th>
                <th>Note</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(log, idx) in inventoryLog" :key="idx">
                <td>{{ formatDate(log.date) }}</td>
                <td>{{ log.product_name }}</td>
                <td><span class="bdg" :class="log.type === 'in' ? 'bdg-ok' : 'bdg-er'">{{ log.type === 'in' ? 'Masuk' : 'Keluar' }}</span></td>
                <td class="font-mono">{{ log.qty }}</td>
                <td>{{ log.note }}</td>
              </tr>
              <tr v-if="!inventoryLog.length">
                <td colspan="5" class="text-center" style="color:var(--ow);opacity:.4">Belum ada riwayat</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Adjust Modal -->
    <div v-if="adjustProduct" class="modal-overlay open" @click.self="adjustProduct = null">
      <div class="modal-box">
        <div class="p-5">
          <h3 class="font-display text-base font-bold uppercase mb-4" style="color:var(--wh)">Adjust Stok: {{ adjustProduct.name }}</h3>
          <p class="text-xs mb-3" style="color:var(--ow)">Stok saat ini: <strong style="color:var(--wh)">{{ adjustProduct.stock }}</strong></p>
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="lbl">Tipe</label>
              <select v-model="adjustForm.type" class="inp">
                <option value="in">Stok Masuk</option>
                <option value="out">Stok Keluar</option>
              </select>
            </div>
            <div>
              <label class="lbl">Jumlah</label>
              <input v-model.number="adjustForm.quantity" type="number" min="1" class="inp" />
            </div>
            <div class="col-span-2">
              <label class="lbl">Catatan</label>
              <input v-model="adjustForm.note" class="inp" placeholder="Alasan perubahan" />
            </div>
          </div>
          <div class="flex gap-2 mt-4">
            <button class="btn-r flex-1" @click="saveAdjust" :disabled="adjustForm.processing">Simpan</button>
            <button class="btn-g flex-1" @click="adjustProduct = null">Batal</button>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
  products: Array,
  stats: Object,
  inventoryLog: Array,
});

const adjustProduct = ref(null);
const adjustForm = useForm({
  type: 'in',
  quantity: 1,
  note: '',
});

const stockColor = (p) => p.stock === 0 ? 'var(--rh,#ef4444)' : p.stock <= (p.low_stock_threshold || 15) ? 'var(--wa,#f59e0b)' : '#4ade80';
const stockBadge = (p) => p.stock === 0 ? 'bdg-er' : p.stock <= (p.low_stock_threshold || 15) ? 'bdg-wa' : 'bdg-ok';
const stockLabel = (p) => p.stock === 0 ? 'Habis' : p.stock <= (p.low_stock_threshold || 15) ? 'Menipis' : 'Aman';

const formatDate = (d) => {
  if (!d) return '-';
  return new Date(d).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
};

const openAdjust = (p) => {
  adjustProduct.value = p;
  adjustForm.reset();
};

const saveAdjust = () => {
  adjustForm.patch(route('admin.inventory.adjust', adjustProduct.value.id), {
    onSuccess: () => { adjustProduct.value = null; },
  });
};
</script>

<style scoped>
.stat-label {
  font-size: 9px;
  font-weight: 700;
  letter-spacing: 0.1em;
  text-transform: uppercase;
  color: var(--ow, #c8cdd3);
}
.section-kicker {
  font-size: 10px;
  font-weight: 700;
  letter-spacing: 0.1em;
  text-transform: uppercase;
  color: var(--ow, #c8cdd3);
}
.modal-overlay {
  position: fixed;
  inset: 0;
  z-index: 100;
  display: flex;
  align-items: center;
  justify-content: center;
  background: rgba(0,0,0,0.6);
  backdrop-filter: blur(4px);
}
.modal-box {
  background: var(--nv2, #13243f);
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 1rem;
  max-width: 420px;
  width: 100%;
}
</style>
