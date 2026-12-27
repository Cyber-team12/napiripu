<template>
  <AdminLayout title="Dashboard">
    <Head title="Admin Dashboard" />

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
      <AdminStatCard
        label="Total Penjualan"
        :value="'Rp ' + formatPrice(stats.total_revenue)"
        :icon="BanknotesIcon"
        tone="ok"
      />
      <AdminStatCard
        label="Total Pesanan"
        :value="stats.total_orders"
        :icon="ShoppingBagIcon"
        tone="bl"
      />
      <AdminStatCard
        label="Pesanan Pending"
        :value="stats.pending_orders"
        :icon="ClockIcon"
        tone="wa"
      />
      <AdminStatCard
        label="Stok Menipis"
        :value="stats.low_stock"
        :icon="ExclamationTriangleIcon"
        tone="er"
      />
    </div>

    <div
      v-if="stats.pending_commissions > 0"
      class="card mb-5 flex flex-wrap items-center justify-between gap-3 border-l-4 border-[#FF85A1]"
    >
      <div class="flex items-center gap-3">
        <span class="w-9 h-9 rounded-xl bdg-pk flex items-center justify-center shrink-0">
          <PaintBrushIcon aria-hidden="true" class="w-5 h-5" />
        </span>
        <div>
          <p class="text-sm font-bold text-white">
            <span class="font-mono adm-num">{{ stats.pending_commissions }}</span> Pengajuan Commission Menunggu Review
          </p>
          <p class="text-xs text-gray-400">Periksa detail spesifikasi, gambar referensi, dan tetapkan harga/deadline untuk pelanggan.</p>
        </div>
      </div>
      <Link :href="route('admin.commissions.index', { status: 'pending' })" class="btn-r !text-xs shrink-0">
        Tinjau Commission
      </Link>
    </div>

    <div class="grid lg:grid-cols-3 gap-4 mb-5">
      <div class="card lg:col-span-2">
        <AdminSectionHeading
          title="Grafik Penjualan (7 Hari)"
          :icon="PresentationChartLineIcon"
          tone="bl"
          class="mb-4"
        />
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
            <line
              v-for="i in 4"
              :key="i"
              x1="40"
              :y1="20 + (i - 1) * 35"
              x2="490"
              :y2="20 + (i - 1) * 35"
              stroke="var(--adm-chart-grid)"
              stroke-width="1"
            />

            <path :d="areaPath" fill="url(#fillGrad)" />
            <path
              :d="linePath"
              fill="none"
              stroke="url(#salesGrad)"
              stroke-width="3"
              stroke-linecap="round"
              stroke-linejoin="round"
            />

            <circle
              v-for="(p, i) in chartPoints"
              :key="i"
              :cx="p.x"
              :cy="p.y"
              r="4.5"
              fill="var(--adm-num)"
              stroke="var(--adm-chart-dot-stroke)"
              stroke-width="2"
            />
          </svg>
        </div>
        <div class="flex justify-between pl-10 pr-2 mt-2 text-xs sm:text-sm text-gray-400 font-mono">
          <span v-for="item in weeklySales" :key="item.day">{{ item.day }}</span>
        </div>
      </div>

      <div class="card">
        <AdminSectionHeading
          title="Stok Menipis"
          :icon="ExclamationTriangleIcon"
          tone="wa"
          class="mb-3"
        />
        <div class="space-y-2.5 mt-2">
          <div
            v-for="item in lowStockList"
            :key="item.id"
            class="flex justify-between items-center text-sm py-1.5 border-b border-white/5 last:border-0"
          >
            <span class="truncate flex-1 mr-3 text-white font-medium">{{ item.name }}</span>
            <span class="font-mono font-bold adm-num">{{ item.stock }}</span>
          </div>
          <Link
            v-if="stats.out_of_stock"
            :href="route('admin.inventory.index')"
            class="block text-sm text-red-400 hover:underline"
          >
            Stok habis untuk {{ stats.out_of_stock }} produk
          </Link>
          <AdminEmptyState
            v-else-if="!lowStockList || lowStockList.length === 0"
            :icon="CheckCircleIcon"
            message="Semua stok aman"
          />
        </div>
      </div>
    </div>

    <div class="card mb-5">
      <div class="flex items-center justify-between gap-3 mb-4">
        <AdminSectionHeading title="Produk Terlaris" :icon="SparklesIcon" tone="pk" />
        <Link
          :href="route('admin.products.index')"
          class="text-sm font-medium adm-num hover:underline inline-flex items-center gap-1 shrink-0"
        >
          Kelola Produk
          <ChevronRightIcon aria-hidden="true" class="w-4 h-4" />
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
              <td>{{ p.category?.name || '-' }}</td>
              <td class="font-mono font-semibold adm-num">{{ p.sold_count }}</td>
              <td class="font-mono font-bold adm-num">Rp {{ formatPrice(p.revenue) }}</td>
            </tr>
            <tr v-if="!topProducts || topProducts.length === 0">
              <td colspan="5">
                <AdminEmptyState :icon="SparklesIcon" message="Belum ada data penjualan produk" />
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <div class="card">
      <div class="flex items-center justify-between gap-3 mb-4">
        <AdminSectionHeading title="Pesanan Terbaru" :icon="ClipboardDocumentListIcon" tone="bl" />
        <Link
          :href="route('admin.orders.index')"
          class="text-sm font-medium adm-num hover:underline inline-flex items-center gap-1 shrink-0"
        >
          Lihat Semua Pesanan
          <ChevronRightIcon aria-hidden="true" class="w-4 h-4" />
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
              <td>{{ paymentMethodLabel(order.payment?.payment_method || order.payment_method) }}</td>
              <td>
                <span class="bdg" :class="statusBadge(order.status)">{{ order.status }}</span>
              </td>
              <td class="text-sm text-gray-400">{{ formatDate(order.created_at) }}</td>
              <td>
                <Link
                  :href="route('admin.orders.show', order.id)"
                  class="btn-i"
                  title="Detail pesanan"
                  aria-label="Detail pesanan"
                >
                  <EyeIcon aria-hidden="true" class="w-4 h-4" />
                </Link>
              </td>
            </tr>
            <tr v-if="!recentOrders || recentOrders.length === 0">
              <td colspan="7">
                <AdminEmptyState :icon="InboxIcon" message="Belum ada pesanan terbaru" />
              </td>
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
import { paymentMethodLabel } from '@/utils/paymentMethod';
import AdminStatCard from '@/Components/AdminStatCard.vue';
import AdminSectionHeading from '@/Components/AdminSectionHeading.vue';
import AdminEmptyState from '@/Components/AdminEmptyState.vue';
import {
  BanknotesIcon,
  CheckCircleIcon,
  ChevronRightIcon,
  ClipboardDocumentListIcon,
  ClockIcon,
  ExclamationTriangleIcon,
  EyeIcon,
  InboxIcon,
  PaintBrushIcon,
  PresentationChartLineIcon,
  ShoppingBagIcon,
  SparklesIcon,
} from '@heroicons/vue/24/outline';
import { formatPriceOrZero as formatPrice } from '@/utils/format';

const props = defineProps({
  stats: Object,
  recentOrders: Array,
  weeklySales: Array,
  lowStockList: Array,
  topProducts: Array,
});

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

const chartPoints = computed(() => {
  const sales = props.weeklySales || [];
  if (sales.length === 0) return [];
  const max = Math.max(...sales.map((s) => s.amount), 100000) * 1.15;
  const pL = 50,
    pR = 20,
    pT = 20,
    pB = 30;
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
