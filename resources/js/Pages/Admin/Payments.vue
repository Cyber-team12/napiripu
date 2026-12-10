<template>
  <AdminLayout title="Verifikasi Pembayaran">
    <Head title="Admin - Pembayaran" />

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-5">
      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Menunggu Verifikasi</p>
        <p class="font-display text-2xl sm:text-3xl font-bold mt-1.5 adm-num">{{ stats.pending }}</p>
      </div>
      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Terverifikasi</p>
        <p class="font-display text-2xl sm:text-3xl font-bold mt-1.5 adm-num">{{ stats.verified }}</p>
      </div>
      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Total Transaksi</p>
        <p class="font-display text-2xl sm:text-3xl font-bold mt-1.5 adm-num">Rp {{ formatPrice(stats.total_amount) }}</p>
      </div>
    </div>

    <!-- Payments Table Card -->
    <div class="card overflow-x-auto">
      <div class="flex items-center justify-between mb-4">
        <p class="section-kicker !mb-0">Daftar Pembayaran</p>
        <select v-model="filterStatus" @change="applyFilter" class="inp" style="max-width:200px">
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
            <td class="font-mono font-bold text-white">{{ pay.order?.order_number }}</td>
            <td class="font-semibold text-white">{{ pay.order?.user?.name || '-' }}</td>
            <td>{{ pay.payment_method }}</td>
            <td class="font-mono font-bold adm-num">Rp {{ formatPrice(pay.amount) }}</td>
            <td>
              <span class="bdg" :class="pay.status === 'paid' ? 'bdg-ok' : (pay.status === 'pending' ? 'bdg-wa' : 'bdg-er')">
                {{ pay.status === 'paid' ? 'Verified' : pay.status }}
              </span>
            </td>
            <td class="text-sm text-gray-400">{{ formatDate(pay.created_at) }}</td>
            <td>
              <div v-if="pay.status === 'pending'" class="flex items-center gap-2">
                <button type="button" class="btn-r !py-1.5 !px-3 !text-xs" @click="verifyPayment(pay, 'paid')">
                  Verify
                </button>
                <button type="button" class="btn-g !py-1.5 !px-3 !text-xs text-red-500" @click="verifyPayment(pay, 'failed')">
                  Reject
                </button>
              </div>
              <span v-else-if="pay.status === 'paid'" class="inline-flex items-center text-emerald-500" title="Terverifikasi" aria-label="Terverifikasi">
                <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
              </span>
              <span v-else class="text-sm text-gray-400">-</span>
            </td>
          </tr>
          <tr v-if="!payments.data || payments.data.length === 0">
            <td colspan="7" class="py-8 text-center text-gray-400">Tidak ada data pembayaran</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <AdminPagination v-if="payments.links?.length > 3" :paginator="payments" />
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import AdminPagination from '@/Components/AdminPagination.vue';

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
