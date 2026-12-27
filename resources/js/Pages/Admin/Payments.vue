<template>
  <AdminLayout title="Verifikasi Pembayaran">
    <Head title="Admin - Pembayaran" />

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-5">
      <AdminStatCard
        label="Menunggu Verifikasi"
        :value="stats.pending"
        :icon="ClockIcon"
        tone="wa"
      />
      <AdminStatCard
        label="Terverifikasi"
        :value="stats.verified"
        :icon="CheckBadgeIcon"
        tone="ok"
      />
      <AdminStatCard
        label="Total Transaksi"
        :value="'Rp ' + formatPrice(stats.total_amount)"
        :icon="BanknotesIcon"
        tone="bl"
        class="sm:col-span-2 lg:col-span-1"
      />
    </div>

    <div class="card overflow-x-auto">
      <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <AdminSectionHeading title="Daftar Pembayaran" :icon="CreditCardIcon" tone="bl" />
        <div class="inp-icon-wrap w-full sm:w-52">
          <span class="inp-icon-left">
            <FunnelIcon aria-hidden="true" class="w-4 h-4" />
          </span>
          <label for="adm-pay-status" class="sr-only">Filter status pembayaran</label>
          <select
            id="adm-pay-status"
            v-model="filterStatus"
            @change="applyFilter"
            class="inp inp-icon !w-full h-[42px] whitespace-nowrap"
          >
            <option value="">Semua Status</option>
            <option value="pending">Pending</option>
            <option value="paid">Verified / Paid</option>
            <option value="failed">Failed</option>
            <option value="expired">Expired</option>
          </select>
        </div>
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
            <td>{{ paymentMethodLabel(pay.payment_method) }}</td>
            <td class="font-mono font-bold adm-num">Rp {{ formatPrice(pay.amount) }}</td>
            <td>
              <span
                class="bdg"
                :class="pay.status === 'paid' ? 'bdg-ok' : (pay.status === 'pending' ? 'bdg-wa' : 'bdg-er')"
              >
                {{ pay.status === 'paid' ? 'Verified' : pay.status }}
              </span>
              <p
                v-if="pay.status === 'paid' && pay.order?.status === 'cancelled'"
                class="mt-1 text-xs text-amber-500"
              >
                Pesanan dibatalkan. Periksa pembayaran ini.
              </p>
            </td>
            <td class="text-sm text-gray-400">{{ formatDate(pay.created_at) }}</td>
            <td>
              <div v-if="pay.status === 'pending'" class="flex items-center gap-2">
                <button
                  type="button"
                  class="btn-r !py-1.5 !px-3 !text-xs inline-flex items-center gap-1"
                  @click="verifyPayment(pay, 'paid')"
                >
                  <CheckIcon aria-hidden="true" class="w-3.5 h-3.5" />
                  <span>Verify</span>
                </button>
                <button
                  type="button"
                  class="btn-g !py-1.5 !px-3 !text-xs text-red-500 inline-flex items-center gap-1"
                  @click="verifyPayment(pay, 'failed')"
                >
                  <XMarkIcon aria-hidden="true" class="w-3.5 h-3.5" />
                  <span>Reject</span>
                </button>
              </div>
              <span
                v-else-if="pay.status === 'paid'"
                class="inline-flex items-center gap-1 text-emerald-500 text-xs font-medium"
                title="Terverifikasi"
                aria-label="Terverifikasi"
              >
                <CheckCircleIcon aria-hidden="true" class="w-4 h-4" />
              </span>
              <span v-else class="text-sm text-gray-400">-</span>
            </td>
          </tr>
          <tr v-if="!payments.data || payments.data.length === 0">
            <td colspan="7">
              <AdminEmptyState :icon="CreditCardIcon" message="Tidak ada data pembayaran" />
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <AdminPagination v-if="payments.links?.length > 3" :paginator="payments" />
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import AdminPagination from '@/Components/AdminPagination.vue';
import AdminStatCard from '@/Components/AdminStatCard.vue';
import AdminSectionHeading from '@/Components/AdminSectionHeading.vue';
import AdminEmptyState from '@/Components/AdminEmptyState.vue';
import { paymentMethodLabel } from '@/utils/paymentMethod';
import {
  BanknotesIcon,
  CheckBadgeIcon,
  CheckCircleIcon,
  CheckIcon,
  ClockIcon,
  CreditCardIcon,
  FunnelIcon,
  XMarkIcon,
} from '@heroicons/vue/24/outline';
import { formatPriceOrZero as formatPrice, formatDate } from '@/utils/format';

const props = defineProps({
  payments: Object,
  stats: Object,
  filters: Object,
});

const filterStatus = ref(props.filters?.status || '');

const applyFilter = () => {
  router.get(
    route('admin.payments.index'),
    {
      status: filterStatus.value || undefined,
    },
    { preserveState: true },
  );
};

const verifyPayment = (payment, status) => {
  router.patch(route('admin.payments.verify', payment.id), { status });
};
</script>
