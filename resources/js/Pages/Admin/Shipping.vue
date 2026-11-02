<template>
  <AdminLayout title="Pengiriman">
    <Head title="Admin - Pengiriman" />

    <!-- Toolbar -->
    <div class="report-toolbar mb-4">
      <div>
        <h3 class="report-heading">Pengiriman</h3>
        <p class="report-subtitle">Kelola ekspedisi, no. resi, dan status pengiriman pesanan.</p>
      </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-4">
      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Siap Kirim</p>
        <p class="font-display text-xl font-bold mt-1" style="color:var(--wa, #f59e0b)">{{ stats.ready }}</p>
      </div>
      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Dalam Pengiriman</p>
        <p class="font-display text-xl font-bold mt-1" style="color:var(--inf, #3b82f6)">{{ stats.shipped }}</p>
      </div>
      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Terkirim</p>
        <p class="font-display text-xl font-bold mt-1" style="color:var(--bl)">{{ stats.delivered }}</p>
      </div>
      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Belum Verifikasi</p>
        <p class="font-display text-xl font-bold mt-1" style="color:var(--rh, #FF2D55)">{{ stats.unpaid }}</p>
      </div>
    </div>

    <!-- Table Card -->
    <div class="card overflow-x-auto">
      <p class="section-kicker mb-3">Daftar Pengiriman</p>
      <table class="tbl">
        <thead>
          <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Ekspedisi</th>
            <th>No. Resi</th>
            <th>Ongkir</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="ship in shipments.data" :key="ship.id">
            <td class="font-mono font-bold" style="color:var(--pk)">{{ ship.order?.order_number }}</td>
            <td class="font-semibold text-white">{{ ship.order?.user?.name || '-' }}</td>
            <td>{{ ship.courier_code?.toUpperCase() || 'JNE' }}</td>
            <td class="font-mono" :style="{ color: ship.tracking_number ? 'var(--bl)' : 'var(--wa, #f59e0b)' }">
              {{ ship.tracking_number || 'Belum ada' }}
            </td>
            <td class="font-mono">
              {{ ship.shipping_cost === 0 ? 'GRATIS' : 'Rp ' + formatPrice(ship.shipping_cost) }}
            </td>
            <td>
              <span class="bdg" :class="shipStatusClass(ship.status)">
                {{ ship.status }}
              </span>
            </td>
            <td>
              <button class="btn-i" @click="openModal(ship)" title="Update Pengiriman">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
              </button>
            </td>
          </tr>
          <tr v-if="!shipments.data || shipments.data.length === 0">
            <td colspan="7" class="py-8 text-center text-gray-500">Belum ada data pengiriman</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Update Modal -->
    <div v-if="selectedShipment" class="modal-overlay open" @click.self="selectedShipment = null">
      <div class="modal-box max-w-md">
        <div class="p-6">
          <h3 class="font-display text-base font-bold uppercase mb-4 text-white">Update Pengiriman</h3>
          <p class="text-xs mb-3" style="color:var(--ow)">
            Order: <strong style="color:var(--pk)">{{ selectedShipment.order?.order_number }}</strong> — {{ selectedShipment.order?.user?.name }}
          </p>

          <form @submit.prevent="saveShipment" class="space-y-3">
            <div>
              <label class="lbl">Ekspedisi</label>
              <select v-model="form.courier_code" class="inp">
                <option value="jne">JNE</option>
                <option value="sicepat">SiCepat</option>
                <option value="jnt">J&T</option>
                <option value="anteraja">AnterAja</option>
                <option value="pos">POS Indonesia</option>
                <option value="gosend">GoSend</option>
              </select>
            </div>
            <div>
              <label class="lbl">No. Resi</label>
              <input v-model="form.tracking_number" class="inp" placeholder="Masukkan nomor resi pengiriman" />
            </div>
            <div>
              <label class="lbl">Status Pengiriman</label>
              <select v-model="form.status" class="inp">
                <option value="pending">Pending</option>
                <option value="picked_up">Picked Up</option>
                <option value="in_transit">In Transit (Dalam Pengiriman)</option>
                <option value="delivered">Delivered (Terkirim)</option>
                <option value="returned">Returned (Dikembalikan)</option>
              </select>
            </div>

            <div class="flex gap-2 pt-4">
              <button type="submit" class="btn-r flex-1 justify-center" :disabled="form.processing">
                Simpan
              </button>
              <button type="button" class="btn-g flex-1 justify-center" @click="selectedShipment = null">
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
import { ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
  shipments: Object,
  stats: Object,
  filters: Object,
});

const formatPrice = (p) => new Intl.NumberFormat('id-ID').format(p || 0);

const shipStatusClass = (s) => {
  if (s === 'delivered') return 'bdg-ok';
  if (s === 'in_transit' || s === 'picked_up') return 'bdg-pu';
  return 'bdg-wa';
};

const selectedShipment = ref(null);
const form = useForm({
  courier_code: 'jne',
  tracking_number: '',
  status: 'pending',
});

const openModal = (ship) => {
  selectedShipment.value = ship;
  form.courier_code = ship.courier_code || 'jne';
  form.tracking_number = ship.tracking_number || '';
  form.status = ship.status || 'pending';
};

const saveShipment = () => {
  form.patch(route('admin.shipping.update', selectedShipment.value.id), {
    onSuccess: () => { selectedShipment.value = null; },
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
.report-heading {
  font-family: 'Oswald', sans-serif;
  font-size: 22px;
  font-weight: 750;
  letter-spacing: -.02em;
  background: linear-gradient(135deg, var(--bl), var(--pk));
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}
.report-subtitle {
  font-size: 12px;
  color: var(--ow, #c8cdd3);
  margin-top: 5px;
}
</style>
