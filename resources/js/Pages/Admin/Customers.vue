<template>
  <AdminLayout title="Customer">
    <Head title="Admin - Customer" />

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-4">
      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Total Customer</p>
        <p class="font-display text-xl font-bold mt-1" style="color:var(--bl)">{{ stats.total_customers }}</p>
      </div>
      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Total Revenue</p>
        <p class="font-display text-xl font-bold mt-1" style="color:var(--pk)">Rp {{ formatPrice(stats.total_revenue) }}</p>
      </div>
      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Avg. per Customer</p>
        <p class="font-display text-xl font-bold mt-1" style="color:var(--inf, #38bdf8)">Rp {{ formatPrice(stats.avg_spent) }}</p>
      </div>
    </div>

    <!-- Toolbar -->
    <div class="report-toolbar mb-4">
      <input v-model="search" @input="debounceFilter" type="text" class="inp" placeholder="Cari nama, email, no. telepon..." style="max-width:280px" />
    </div>

    <!-- Customer Table Card -->
    <div class="card overflow-x-auto">
      <p class="section-kicker mb-3">Daftar Customer</p>
      <table class="tbl">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Telepon</th>
            <th>Pesanan</th>
            <th>Total Belanja</th>
            <th>Bergabung</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="cu in customers.data" :key="cu.id">
            <td class="font-mono">{{ cu.id }}</td>
            <td class="font-semibold text-white">
              <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-full bg-gradient-to-r from-[#89CFF0] to-[#FF85A1] flex items-center justify-center text-xs font-bold text-[#060d17]">
                  {{ cu.name?.charAt(0)?.toUpperCase() }}
                </div>
                <span>{{ cu.name }}</span>
              </div>
            </td>
            <td>{{ cu.email }}</td>
            <td>{{ cu.phone || '-' }}</td>
            <td class="font-mono">{{ cu.orders_count || 0 }}</td>
            <td class="font-mono font-bold" style="color:var(--pk)">
              Rp {{ formatPrice(cu.total_spent) }}
            </td>
            <td class="text-xs text-gray-400">{{ formatDate(cu.created_at) }}</td>
            <td>
              <button class="btn-i" @click="selectedCustomer = cu" title="Detail Customer">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
              </button>
            </td>
          </tr>
          <tr v-if="!customers.data || customers.data.length === 0">
            <td colspan="8" class="py-8 text-center text-gray-500">Tidak ada customer ditemukan</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div v-if="customers.links?.length > 3" class="flex justify-center gap-1.5 mt-4">
      <template v-for="(link, i) in customers.links" :key="i">
        <Link v-if="link.url" :href="link.url" class="px-3 py-1.5 rounded-lg text-xs transition"
          :class="link.active ? 'bg-gradient-to-r from-[#89CFF0] to-[#FF85A1] text-[#060d17] font-bold' : 'bg-white/5 text-gray-300 hover:bg-white/10'"
          v-html="link.label" />
        <span v-else class="px-3 py-1.5 text-xs text-gray-600" v-html="link.label"></span>
      </template>
    </div>

    <!-- Detail Modal -->
    <div v-if="selectedCustomer" class="modal-overlay open" @click.self="selectedCustomer = null">
      <div class="modal-box max-w-lg">
        <div class="p-6">
          <h3 class="font-display text-base font-bold uppercase mb-4 text-white">Detail Customer</h3>
          
          <div class="grid sm:grid-cols-2 gap-3 mb-4 text-xs">
            <div>
              <p class="lbl">Nama Lengkap</p>
              <p class="font-semibold text-white text-sm">{{ selectedCustomer.name }}</p>
            </div>
            <div>
              <p class="lbl">Email</p>
              <p class="text-gray-300">{{ selectedCustomer.email }}</p>
            </div>
            <div>
              <p class="lbl">Telepon</p>
              <p class="text-gray-300">{{ selectedCustomer.phone || '-' }}</p>
            </div>
            <div>
              <p class="lbl">Bergabung Sejak</p>
              <p class="text-gray-300">{{ formatDate(selectedCustomer.created_at) }}</p>
            </div>
          </div>

          <p class="lbl mb-2">Riwayat Pesanan Terbaru</p>
          <div class="space-y-1.5 mb-4">
            <div v-for="ord in selectedCustomer.orders" :key="ord.id"
              class="flex justify-between items-center text-xs p-2.5 rounded-lg"
              style="background:var(--nv, #0b1929)">
              <div>
                <p class="font-mono font-bold" style="color:var(--pk)">{{ ord.order_number }}</p>
                <p class="text-[10px] text-gray-400">{{ formatDate(ord.created_at) }}</p>
              </div>
              <div class="text-right">
                <p class="font-mono font-bold">Rp {{ formatPrice(ord.total) }}</p>
                <span class="bdg bdg-ok text-[9px]">{{ ord.status }}</span>
              </div>
            </div>
            <p v-if="!selectedCustomer.orders || selectedCustomer.orders.length === 0" class="text-xs text-gray-500 py-3 text-center">
              Belum ada riwayat pesanan
            </p>
          </div>

          <button class="btn-g w-full justify-center" @click="selectedCustomer = null">Tutup</button>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
  customers: Object,
  stats: Object,
  filters: Object,
});

const search = ref(props.filters?.search || '');
const selectedCustomer = ref(null);

let timeout = null;
const debounceFilter = () => {
  clearTimeout(timeout);
  timeout = setTimeout(() => {
    router.get(route('admin.customers.index'), { search: search.value || undefined }, { preserveState: true, replace: true });
  }, 300);
};

const formatPrice = (p) => new Intl.NumberFormat('id-ID').format(p || 0);
const formatDate = (d) => new Date(d).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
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
