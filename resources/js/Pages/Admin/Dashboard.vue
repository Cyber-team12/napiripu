<template>
  <AdminLayout title="Dashboard">
    <Head title="Admin Dashboard" />

    <!-- Stat Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Total Penjualan</p>
        <p class="font-display text-2xl sm:text-3xl font-bold mt-1.5 adm-num">Rp {{ formatPrice(stats.total_revenue) }}</p>
      </div>
      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Total Pesanan</p>
        <p class="font-display text-2xl sm:text-3xl font-bold mt-1.5 adm-num">{{ stats.total_orders }}</p>
      </div>
      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Pesanan Pending</p>
        <p class="font-display text-2xl sm:text-3xl font-bold mt-1.5 adm-num">{{ stats.pending_orders }}</p>
      </div>
      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Stok Menipis</p>
        <p class="font-display text-2xl sm:text-3xl font-bold mt-1.5 adm-num">{{ stats.low_stock }}</p>
      </div>
    </div>

    <!-- Chart + Low Stock Grid -->
    <div class="grid lg:grid-cols-3 gap-4 mb-5">
      <!-- Sales Chart (7 Days) -->
      <div class="card lg:col-span-2">
        <p class="section-kicker">Grafik Penjualan (7 Hari)</p>
        <div class="w-full relative h-[180px]">
          <svg class="w-full h-full overflow-visible" viewBox="0 0 500 170" preserveAspectRatio="none">
            <defs>
              <linearGradient id="salesGrad" x1="0" y1="0" x2="1" y2="0">
                <stop offset="0%" stop-color="#89CFF0" />
                <stop offset="100%" stop-color="#FF85A1" />
              </linearGradient>
              <linearGradient id="fillGrad" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#89CFF0" stop-opacity="0.22" />
                <stop offset="100%" stop-color="#89CFF0" stop-opacity="0.0" />
              </linearGradient>
            </defs>
            <!-- Grid Lines -->
            <line v-for="i in 4" :key="i" x1="40" :y1="20 + (i - 1) * 35" x2="490" :y2="20 + (i - 1) * 35" stroke="var(--adm-chart-grid)" stroke-width="1" />
            
            <!-- Area & Line Path -->
            <path :d="areaPath" fill="url(#fillGrad)" />
            <path :d="linePath" fill="none" stroke="url(#salesGrad)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
            
            <!-- Data Points -->
            <circle v-for="(p, i) in chartPoints" :key="i" :cx="p.x" :cy="p.y" r="4.5" fill="var(--adm-num)" stroke="var(--adm-chart-dot-stroke)" stroke-width="2" />
          </svg>
        </div>
        <!-- Labels -->
        <div class="flex justify-between pl-10 pr-2 mt-2 text-xs sm:text-sm text-gray-400 font-mono">
          <span v-for="item in weeklySales" :key="item.day">{{ item.day }}</span>
        </div>
      </div>

      <!-- Low Stock Widget -->
      <div class="card">
        <p class="section-kicker">Stok Menipis</p>
        <div class="space-y-2.5 mt-2">
          <div v-for="item in lowStockList" :key="item.id" class="flex justify-between items-center text-sm py-1.5 border-b border-white/5 last:border-0">
            <span class="truncate flex-1 mr-3 text-white font-medium">{{ item.name }}</span>
            <span class="font-mono font-bold adm-num">{{ item.stock }}</span>
          </div>
          <div v-if="!lowStockList || lowStockList.length === 0" class="text-sm text-gray-400 py-4 text-center">
            Semua stok aman
          </div>
        </div>
      </div>
    </div>

    <!-- Top Products Table -->
    <div class="card mb-5">
      <div class="flex items-center justify-between mb-3">
        <p class="section-kicker !mb-0">Produk Terlaris</p>
        <Link :href="route('admin.products.index')" class="text-sm font-medium adm-num hover:underline inline-flex items-center gap-1">
          Kelola Produk
          <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/></svg>
        </Link>
      </div>
      <div class="overflow-x-auto">
        <table class="tbl">
          <thead>
            <tr>
              <th>#</th>
              <th>Produk</th>
              <th>Kategori</th>
              <th>Terjual</th>
              <th>Pendapatan</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(p, i) in topProducts" :key="p.id">
              <td class="font-mono adm-num font-semibold">{{ i + 1 }}</td>
              <td class="font-semibold text-white">{{ p.name }}</td>
              <td>{{ p.category?.name || 'SEVENTEEN' }}</td>
              <td class="font-mono font-semibold adm-num">{{ p.sold_count }}</td>
              <td class="font-mono font-bold adm-num">Rp {{ formatPrice(p.price * p.sold_count) }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Recent Orders Table -->
    <div class="card">
      <div class="flex items-center justify-between mb-3">
        <p class="section-kicker !mb-0">Pesanan Terbaru</p>
        <Link :href="route('admin.orders.index')" class="text-sm font-medium adm-num hover:underline inline-flex items-center gap-1">
          Lihat Semua Pesanan
          <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/></svg>
        </Link>
      </div>
      <div class="overflow-x-auto">
        <table class="tbl">
          <thead>
            <tr>
              <th>Order ID</th>
              <th>Customer</th>
              <th>Total</th>
              <th>Pembayaran</th>
              <th>Status</th>
              <th>Tanggal</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="order in recentOrders" :key="order.id">
              <td class="font-mono font-bold text-white">{{ order.order_number }}</td>
              <td class="font-semibold text-white">{{ order.user?.name || '-' }}</td>
              <td class="font-mono font-bold adm-num">Rp {{ formatPrice(order.total) }}</td>
              <td>{{ order.payment_method || 'BCA VA' }}</td>
              <td>
                <span class="bdg" :class="statusBadge(order.status)">{{ order.status }}</span>
              </td>
              <td class="text-sm text-gray-400">{{ formatDate(order.created_at) }}</td>
              <td>
                <Link :href="route('admin.orders.show', order.id)" class="btn-i" title="Detail pesanan" aria-label="Detail pesanan">
                  <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </Link>
              </td>
            </tr>
            <tr v-if="!recentOrders || recentOrders.length === 0">
              <td colspan="7" class="py-6 text-center text-gray-400">Belum ada pesanan terbaru</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
  stats: Object,
  recentOrders: Array,
  weeklySales: Array,
  lowStockList: Array,
  topProducts: Array,
});

const formatPrice = (p) => new Intl.NumberFormat('id-ID').format(p || 0);
const formatDate = (d) => new Date(d).toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });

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

// SVG Chart calculation
const chartPoints = computed(() => {
  const sales = props.weeklySales || [];
  if (sales.length === 0) return [];
  const max = Math.max(...sales.map(s => s.amount), 100000) * 1.15;
  const pL = 50, pR = 20, pT = 20, pB = 30;
  const cw = 500 - pL - pR;
  const ch = 170 - pT - pB;

  return sales.map((item, i) => {
    const x = pL + (i * cw) / (sales.length - 1);
    const y = pT + ch * (1 - item.amount / max);
    return { x, y };
  });
});

const linePath = computed(() => {
  const pts = chartPoints.value;
  if (pts.length === 0) return '';
  return pts.map((p, i) => `${i === 0 ? 'M' : 'L'} ${p.x} ${p.y}`).join(' ');
});

const areaPath = computed(() => {
  const pts = chartPoints.value;
  if (pts.length === 0) return '';
  const first = pts[0];
  const last = pts[pts.length - 1];
  return `${linePath.value} L ${last.x} 150 L ${first.x} 150 Z`;
});
</script>
