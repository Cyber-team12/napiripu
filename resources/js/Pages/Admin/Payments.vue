<template>
  <AdminLayout title="Verifikasi Pembayaran">
    <Head title="Admin - Pembayaran" />

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-4">
      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Menunggu Verifikasi</p>
        <p class="font-display text-xl font-bold mt-1" style="color:var(--wa, #f59e0b)">{{ stats.pending }}</p>
      </div>
      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Terverifikasi</p>
        <p class="font-display text-xl font-bold mt-1" style="color:var(--bl)">{{ stats.verified }}</p>
      </div>
      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Total Transaksi</p>
        <p class="font-display text-xl font-bold mt-1" style="color:var(--pk)">Rp {{ formatPrice(stats.total_amount) }}</p>
      </div>
    </div>

    <!-- Payments Table Card -->
    <div class="card overflow-x-auto">
      <div class="flex items-center justify-between mb-3">
        <p class="section-kicker">Daftar Pembayaran</p>
        <select v-model="filterStatus" @change="applyFilter" class="inp" style="max-width:180px">
          <option value="">Semua Status</option>
          <option value="pending">Pending</option>
          <option value="paid">Verified / Paid</option>
          <option value="failed">Failed</option>
          <option value="expired">Expired</option>
        </select>
      </div>

      <table class="tbl">
        <thead>
          <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Metode</th>
            <th>Total</th>
            <th>Status</th>
            <th>Tanggal</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="pay in payments.data" :key="pay.id">
            <td class="font-mono font-bold" style="color:var(--pk)">{{ pay.order?.order_number }}</td>
            <td class="font-semibold text-white">{{ pay.order?.user?.name || '-' }}</td>
            <td>{{ pay.payment_method }}</td>
            <td class="font-mono font-bold">Rp {{ formatPrice(pay.amount) }}</td>
            <td>
              <span class="bdg" :class="pay.status === 'paid' ? 'bdg-ok' : (pay.status === 'pending' ? 'bdg-wa' : 'bdg-er')">
                {{ pay.status === 'paid' ? 'Verified' : pay.status }}
              </span>
            </td>
            <td class="text-xs text-gray-400">{{ formatDate(pay.created_at) }}</td>
            <td>
              <div v-if="pay.status === 'pending'" class="flex items-center gap-1.5">
                <button class="btn-r" style="padding:4px 10px;font-size:.65rem" @click="verifyPayment(pay, 'paid')">
                  Verify
                </button>
                <button class="btn-g" style="padding:4px 8px;font-size:.65rem;color:var(--rh,#ef4444)" @click="verifyPayment(pay, 'failed')">
                  Reject
                </button>
              </div>
              <span v-else-if="pay.status === 'paid'" class="text-sm font-bold" style="color:var(--bl)">✓</span>
              <span v-else class="text-xs text-gray-500">-</span>
            </td>
          </tr>
          <tr v-if="!payments.data || payments.data.length === 0">
            <td colspan="7" class="py-8 text-center text-gray-500">Tidak ada data pembayaran</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div v-if="payments.links?.length > 3" class="flex justify-center gap-1.5 mt-4">
      <template v-for="(link, i) in payments.links" :key="i">
        <Link v-if="link.url" :href="link.url" class="px-3 py-1.5 rounded-lg text-xs transition"
          :class="link.active ? 'bg-gradient-to-r from-[#89CFF0] to-[#FF85A1] text-[#060d17] font-bold' : 'bg-white/5 text-gray-300 hover:bg-white/10'"
          v-html="link.label" />
        <span v-else class="px-3 py-1.5 text-xs text-gray-600" v-html="link.label"></span>
      </template>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
  payments: Object,
  stats: Object,
  filters: Object,
});

const filterStatus = ref(props.filters?.status || '');

const formatPrice = (p) => new Intl.NumberFormat('id-ID').format(p || 0);
const formatDate = (d) => new Date(d).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });

const applyFilter = () => {
  router.get(route('admin.payments.index'), {
    status: filterStatus.value || undefined,
  }, { preserveState: true });
};

const verifyPayment = (payment, status) => {
  router.patch(route('admin.payments.verify', payment.id), { status });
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
</style>
