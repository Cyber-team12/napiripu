<template>
  <AdminLayout title="Inventory">
    <Head title="Inventory" />

    <!-- Stat Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Total Stok</p>
        <p class="font-display text-2xl sm:text-3xl font-bold mt-1.5 adm-num">{{ stats.total_stock?.toLocaleString('id-ID') }}</p>
      </div>
      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Stok Menipis</p>
        <p class="font-display text-2xl sm:text-3xl font-bold mt-1.5 adm-num">{{ stats.low_stock }}</p>
      </div>
      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Stok Habis</p>
        <p class="font-display text-2xl sm:text-3xl font-bold mt-1.5 adm-num">{{ stats.out_of_stock }}</p>
      </div>
      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Total SKU</p>
        <p class="font-display text-2xl sm:text-3xl font-bold mt-1.5 adm-num">{{ stats.total_sku }}</p>
      </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-4">
      <!-- Stock Table -->
      <div class="card flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between gap-2 mb-3.5">
            <p class="section-kicker !mb-0">Stok Produk</p>
            <span v-if="products.total" class="text-xs text-gray-400">
              Hal. <span class="font-mono font-bold adm-num">{{ products.current_page }}</span> /
              <span class="font-mono font-bold adm-num">{{ products.last_page }}</span>
            </span>
          </div>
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
                <tr v-for="p in products.data" :key="p.id">
                  <td class="font-semibold text-white">{{ p.name }}</td>
                  <td class="font-mono font-semibold adm-num">{{ p.stock }}</td>
                  <td><span class="bdg" :class="stockBadgeClass(p)">{{ stockStatusLabel(p) }}</span></td>
                  <td>
                    <button type="button" class="btn-r !py-1.5 !px-3 !text-xs" @click="openAdjust(p)">Adjust</button>
                  </td>
                </tr>
                <tr v-if="!products.data?.length">
                  <td colspan="4" class="text-center text-gray-400 py-6">Tidak ada data produk</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <AdminPagination :paginator="products" />
      </div>

      <!-- Inventory Log -->
      <div class="card flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between gap-2 mb-3.5">
            <p class="section-kicker !mb-0">Riwayat Perubahan</p>
            <span v-if="inventoryLog.total" class="text-xs text-gray-400">
              Hal. <span class="font-mono font-bold adm-num">{{ inventoryLog.current_page }}</span> /
              <span class="font-mono font-bold adm-num">{{ inventoryLog.last_page }}</span>
            </span>
          </div>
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
                <tr v-for="(log, idx) in inventoryLog.data" :key="idx">
                  <td>{{ formatDate(log.date) }}</td>
                  <td class="font-medium text-white">{{ log.product_name }}</td>
                  <td><span class="bdg" :class="log.type === 'in' ? 'bdg-ok' : 'bdg-er'">{{ log.type === 'in' ? 'Masuk' : 'Keluar' }}</span></td>
                  <td class="font-mono font-semibold adm-num">{{ log.qty }}</td>
                  <td>{{ log.note }}</td>
                </tr>
                <tr v-if="!inventoryLog.data?.length">
                  <td colspan="5" class="text-center text-gray-400 py-6">Belum ada riwayat</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <AdminPagination :paginator="inventoryLog" />
      </div>
    </div>

    <!-- Adjust Modal -->
    <div v-if="adjustProduct" class="modal-overlay open" @click.self="adjustProduct = null">
      <div role="dialog" aria-modal="true" aria-labelledby="admInvAdjustTitle" class="modal-box max-w-md">
        <div class="p-6">
          <div class="flex items-center justify-between mb-3">
            <h3 id="admInvAdjustTitle" class="font-display text-lg font-bold uppercase text-white">Adjust Stok: {{ adjustProduct.name }}</h3>
            <button type="button" class="text-gray-400 hover:text-white p-1.5 rounded-lg" aria-label="Tutup modal adjust stok" @click="adjustProduct = null">
              <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
          </div>
          <p class="text-sm mb-4 text-gray-300">Stok saat ini: <strong class="font-mono adm-num">{{ adjustProduct.stock }}</strong></p>
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label for="inv-adj-type" class="lbl">Tipe</label>
              <select id="inv-adj-type" v-model="adjustForm.type" class="inp">
                <option value="in">Stok Masuk</option>
                <option value="out">Stok Keluar</option>
              </select>
            </div>
            <div>
              <label for="inv-adj-qty" class="lbl">Jumlah</label>
              <input id="inv-adj-qty" v-model.number="adjustForm.quantity" type="number" min="1" class="inp" />
            </div>
            <div class="col-span-2">
              <label for="inv-adj-note" class="lbl">Catatan</label>
              <input id="inv-adj-note" v-model="adjustForm.note" class="inp" placeholder="Alasan perubahan" />
            </div>
          </div>
          <div class="flex gap-2 mt-5">
            <button type="button" class="btn-r flex-1 justify-center" @click="saveAdjust" :disabled="adjustForm.processing">Simpan</button>
            <button type="button" class="btn-g flex-1 justify-center" @click="adjustProduct = null">Batal</button>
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
import AdminPagination from '@/Components/AdminPagination.vue';
import { stockBadgeClass, stockStatusLabel } from '@/utils/stockStatus';
import { useEscapeKey } from '@/composables/useEscapeKey';

const props = defineProps({
  products: Object,
  stats: Object,
  inventoryLog: Object,
});

const adjustProduct = ref(null);
useEscapeKey(() => !!adjustProduct.value, () => { adjustProduct.value = null; });
const adjustForm = useForm({
  type: 'in',
  quantity: 1,
  note: '',
});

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
