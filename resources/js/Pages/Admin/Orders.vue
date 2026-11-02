<template>
  <AdminLayout title="Pesanan">
    <Head title="Admin - Pesanan" />

    <!-- Toolbar -->
    <div class="report-toolbar mb-4">
      <div class="flex items-center gap-2 flex-wrap">
        <input v-model="search" @input="debounceFilter" type="text" class="inp" placeholder="Cari pesanan / customer..." style="max-width:260px" />
        <select v-model="filterStatus" @change="applyFilter" class="inp" style="max-width:180px">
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
            <th>Update Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="order in orders.data" :key="order.id">
            <td class="font-mono font-bold" style="color:var(--pk)">{{ order.order_number }}</td>
            <td class="text-xs text-gray-400">{{ formatDate(order.created_at) }}</td>
            <td class="font-semibold text-white">{{ order.user?.name || '-' }}</td>
            <td class="font-mono font-bold">Rp {{ formatPrice(order.total) }}</td>
            <td>
              <span class="bdg" :class="statusBadge(order.status)">{{ order.status }}</span>
            </td>
            <td>
              <select :value="order.status" @change="updateStatus(order, $event.target.value)" class="inp text-xs py-1" style="max-width:140px">
                <option v-for="s in statuses" :key="s" :value="s">{{ s }}</option>
              </select>
            </td>
            <td>
              <Link :href="route('admin.orders.show', order.id)" class="btn-i" title="Lihat Detail">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
              </Link>
            </td>
          </tr>
          <tr v-if="!orders.data || orders.data.length === 0">
            <td colspan="7" class="py-8 text-center text-gray-500">Tidak ada pesanan ditemukan</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div v-if="orders.links?.length > 3" class="flex justify-center gap-1.5 mt-4">
      <template v-for="(link, i) in orders.links" :key="i">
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
  orders: Object,
  filters: Object,
});

const search = ref(props.filters?.search || '');
const filterStatus = ref(props.filters?.status || '');
const statuses = ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'completed', 'cancelled'];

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

const statusBadge = (s) => {
  const map = {
    pending: 'bdg-wa',
    processing: 'bdg-in',
    shipped: 'bdg-pu',
    delivered: 'bdg-ok',
    completed: 'bdg-ok',
    cancelled: 'bdg-er',
  };
  return map[s] || 'bdg-wa';
};

const updateStatus = (order, status) => {
  router.patch(route('admin.orders.status', order.id), { status }, { preserveScroll: true });
};
</script>
