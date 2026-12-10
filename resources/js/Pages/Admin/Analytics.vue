<template>
  <AdminLayout title="Analisis Penjualan">
    <Head title="Analisis Penjualan" />

    <!-- Stat Cards: Fokus Info Stok & Produk Paling Laris -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Produk Paling Laris</p>
        <p class="font-display text-lg sm:text-xl font-bold mt-1.5 text-white truncate" :title="stats.top_product_name">
          {{ stats.top_product_name }}
        </p>
        <p class="text-xs text-gray-400 mt-1.5">
          <span class="font-mono font-bold adm-num">{{ num(stats.top_product_sold) }}</span> terjual · Stok:
          <span class="font-mono font-bold adm-num">{{ num(stats.top_product_stock) }}</span>
        </p>
      </div>

      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Kategori Paling Laris</p>
        <p class="font-display text-2xl sm:text-3xl font-bold mt-1.5 text-white truncate">{{ stats.top_category_name }}</p>
        <p class="text-xs text-gray-400 mt-1.5">
          <span class="font-mono font-bold adm-num">{{ num(stats.top_category_sold) }}</span> terjual · Stok:
          <span class="font-mono font-bold adm-num">{{ num(stats.top_category_stock) }}</span>
        </p>
      </div>

      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Total Produk Terjual</p>
        <p class="font-display text-2xl sm:text-3xl font-bold mt-1.5 adm-num">{{ num(stats.total_sold) }}</p>
        <p class="text-xs text-gray-400 mt-1.5">
          Dari <span class="font-mono font-bold adm-num">{{ num(stats.total_sku) }}</span> SKU produk
        </p>
      </div>

      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Total Sisa Stok</p>
        <p class="font-display text-2xl sm:text-3xl font-bold mt-1.5 adm-num">{{ num(stats.total_stock) }}</p>
        <p class="text-xs text-gray-400 mt-1.5">Total stok seluruh katalog</p>
      </div>
    </div>

    <!-- Performance Charts: Stok Paling Laris -->
    <div class="grid lg:grid-cols-2 gap-4 mb-5">
      <!-- Top 5 Best-Selling Products & Stock -->
      <div class="card">
        <p class="section-kicker">Top 5 Produk Paling Laris</p>
        <div class="space-y-3.5">
          <div v-for="p in topFiveProducts" :key="p.id" class="flex items-center gap-3">
            <span class="text-sm font-medium flex-shrink-0 w-32 sm:w-36 truncate text-white" :title="p.name">{{ p.name }}</span>
            <div class="flex-1 h-3 rounded-full" style="background:var(--adm-track)">
              <div class="h-full rounded-full transition-all duration-500"
                :style="{ width: barWidth(p.sold_count, maxProductSold) + '%', background: 'linear-gradient(90deg, #FF85A1, #89CFF0)' }"></div>
            </div>
            <span class="text-xs sm:text-sm font-mono font-bold flex-shrink-0 text-right whitespace-nowrap text-gray-400">
              <span class="adm-num">{{ num(p.sold_count) }}</span> terjual · Stok <span class="adm-num">{{ num(p.stock) }}</span>
            </span>
          </div>
        </div>
      </div>

      <!-- Best-Selling Categories -->
      <div class="card">
        <p class="section-kicker">Stok Terlaris per Kategori</p>
        <div class="space-y-3.5">
          <div v-for="c in byCategory" :key="c.name" class="flex items-center gap-3">
            <span class="text-sm font-medium flex-shrink-0 w-32 sm:w-36 truncate text-white">{{ c.name }}</span>
            <div class="flex-1 h-3 rounded-full" style="background:var(--adm-track)">
              <div class="h-full rounded-full transition-all duration-500"
                :style="{ width: barWidth(c.sold, maxCatSold) + '%', background: 'linear-gradient(90deg, #89CFF0, #FF85A1)' }"></div>
            </div>
            <span class="text-xs sm:text-sm font-mono font-bold flex-shrink-0 text-right whitespace-nowrap text-gray-400">
              <span class="adm-num">{{ num(c.sold) }}</span> terjual · Stok <span class="adm-num">{{ num(c.stock) }}</span>
            </span>
          </div>
        </div>
      </div>
    </div>

    <!-- Top Products Stock Table -->
    <div class="card">
      <div class="flex items-center justify-between gap-2 mb-3">
        <p class="section-kicker !mb-0">Daftar Stok Produk Paling Laris</p>
        <Link :href="route('admin.inventory.index')" class="text-sm font-medium adm-num hover:underline inline-flex items-center gap-1">
          Kelola Inventory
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
              <th>Sisa Stok</th>
              <th>Status Stok</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(p, idx) in topProducts" :key="p.id">
              <td class="font-mono font-semibold adm-num">{{ idx + 1 }}</td>
              <td class="font-semibold text-white">{{ p.name }}</td>
              <td>{{ p.category?.name || '-' }}</td>
              <td class="font-mono font-semibold adm-num">{{ num(p.sold_count) }}</td>
              <td class="font-mono font-semibold adm-num">{{ num(p.stock) }}</td>
              <td><span class="bdg" :class="stockBadgeClass(p)">{{ stockStatusLabel(p) }}</span></td>
            </tr>
            <tr v-if="!topProducts?.length">
              <td colspan="6" class="text-center text-gray-400 py-6">Belum ada data produk</td>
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
import { stockBadgeClass, stockStatusLabel } from '@/utils/stockStatus';

const props = defineProps({
  stats: Object,
  byCategory: Array,
  topProducts: Array,
});

const num = (v) => Number(v || 0).toLocaleString('id-ID');

const topFiveProducts = computed(() => (props.topProducts || []).slice(0, 5));
const maxProductSold = computed(() => Math.max(...topFiveProducts.value.map(p => Number(p.sold_count || 0)), 1));
const maxCatSold = computed(() => Math.max(...(props.byCategory || []).map(c => Number(c.sold || 0)), 1));

const barWidth = (val, max) => Math.round((Number(val || 0) / max) * 100);
</script>
