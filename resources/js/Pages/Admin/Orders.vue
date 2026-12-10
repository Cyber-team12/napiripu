<template>
  <AdminLayout title="Pesanan">
    <Head title="Admin - Pesanan" />

    <!-- Toolbar -->
    <div class="report-toolbar mb-4">
      <div class="flex items-center gap-2 flex-wrap">
        <label for="adm-orders-search" class="sr-only">Cari pesanan atau customer</label>
        <input id="adm-orders-search" v-model="search" @input="debounceFilter" type="text" class="inp" placeholder="Cari pesanan / customer..." style="max-width:260px" />
        <label for="adm-orders-status" class="sr-only">Filter status pesanan</label>
        <select id="adm-orders-status" v-model="filterStatus" @change="applyFilter" class="inp" style="max-width:180px">
          <option value="">Semua Status</option>
          <option v-for="s in statuses" :key="s" :value="s">{{ s.toUpperCase() }}</option>
        </select>
      </div>
    </div>

    <!-- Orders Table Card -->
    <div class="card overflow-x-auto mb-6">
      <table class="tbl">
        <thead>
          <tr>
            <th>Order ID</th>
            <th>Tanggal</th>
            <th>Customer</th>
            <th>Total</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="order in orders.data" :key="order.id">
            <td class="font-mono font-bold text-white">{{ order.order_number }}</td>
            <td class="text-sm text-gray-400">{{ formatDate(order.created_at) }}</td>
            <td class="font-semibold text-white">{{ order.user?.name || '-' }}</td>
            <td class="font-mono font-bold adm-num">Rp {{ formatPrice(order.total) }}</td>
            <td>
              <span class="bdg" :class="orderStatusBadgeClass(order.status)">{{ order.status }}</span>
            </td>
            <td>
              <Link :href="route('admin.orders.show', order.id)" class="btn-g !py-1.5 !px-3 !text-xs inline-flex items-center gap-1.5 whitespace-nowrap" title="Lihat Rincian Pesanan">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                <span>Rincian</span>
              </Link>
            </td>
          </tr>
          <tr v-if="!orders.data || orders.data.length === 0">
            <td colspan="6" class="py-8 text-center text-gray-400">Tidak ada pesanan ditemukan</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <AdminPagination :paginator="orders" />
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import AdminPagination from '@/Components/AdminPagination.vue';
import { ORDER_STATUSES, orderStatusBadgeClass } from '@/utils/orderStatus';

const props = defineProps({
  orders: Object,
  filters: Object,
});

const search = ref(props.filters?.search || '');
const filterStatus = ref(props.filters?.status || '');
const statuses = ORDER_STATUSES;

let timeout = null;
const debounceFilter = () => {
  clearTimeout(timeout);
  timeout = setTimeout(applyFilter, 300);
};

const applyFilter = () => {
  router.get(route('admin.orders.index'), {
    search: search.value || undefined,
    status: filterStatus.value || undefined,
  }, { preserveState: true, replace: true });
};

const formatPrice = (p) => new Intl.NumberFormat('id-ID').format(p || 0);
const formatDate = (d) => new Date(d).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
</script>
