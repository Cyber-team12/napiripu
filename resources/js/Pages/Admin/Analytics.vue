<template>
  <AdminLayout title="Analisis Penjualan">
    <Head title="Analisis Penjualan" />

    <!-- Toolbar -->
    <div class="report-toolbar mb-4">
      <div>
        <h3 class="report-heading">Analisis Penjualan</h3>
        <p class="report-subtitle">Pantau performa penjualan dan tren produk.</p>
      </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-4">
      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Pendapatan Total</p>
        <p class="font-display text-xl font-bold mt-1" style="color:var(--pk)">{{ rp(stats.total_revenue) }}</p>
      </div>
      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Transaksi</p>
        <p class="font-display text-xl font-bold mt-1" style="color:var(--bl)">{{ stats.total_orders }}</p>
      </div>
      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Avg. Transaksi</p>
        <p class="font-display text-xl font-bold mt-1" style="color:var(--inf,#38bdf8)">{{ rp(stats.avg_transaction) }}</p>
      </div>
      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Produk Terjual</p>
        <p class="font-display text-xl font-bold mt-1" style="color:#4ade80">{{ stats.total_sold?.toLocaleString('id-ID') }}</p>
      </div>
    </div>

    <!-- Performance Charts -->
    <div class="grid lg:grid-cols-2 gap-4 mb-4">
      <!-- By Group -->
      <div class="card">
        <p class="section-kicker mb-3">Performa Grup K-Pop</p>
        <div class="space-y-3">
          <div v-for="g in byGroup" :key="g.name" class="flex items-center gap-3">
            <span class="text-xs flex-shrink-0 w-28 truncate" style="color:var(--wh)">{{ g.name }}</span>
            <div class="flex-1 h-3 rounded-full" style="background:rgba(255,255,255,.06)">
              <div class="h-full rounded-full transition-all duration-500"
                :style="{ width: barWidth(g.value, maxGroupVal) + '%', background: 'linear-gradient(90deg, #FF85A1, #89CFF0)' }"></div>
            </div>
            <span class="text-xs font-mono flex-shrink-0 w-28 text-right" style="color:var(--pk)">{{ rp(g.value) }}</span>
          </div>
        </div>
      </div>

      <!-- By Category -->
      <div class="card">
        <p class="section-kicker mb-3">Performa Kategori</p>
        <div class="space-y-3">
          <div v-for="c in byCategory" :key="c.name" class="flex items-center gap-3">
            <span class="text-xs flex-shrink-0 w-28 truncate" style="color:var(--wh)">{{ c.name }}</span>
            <div class="flex-1 h-3 rounded-full" style="background:rgba(255,255,255,.06)">
              <div class="h-full rounded-full transition-all duration-500"
                :style="{ width: barWidth(c.value, maxCatVal) + '%', background: 'linear-gradient(90deg, #89CFF0, #FF85A1)' }"></div>
            </div>
            <span class="text-xs font-mono flex-shrink-0 w-28 text-right" style="color:var(--bl)">{{ rp(c.value) }}</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Top Products Table -->
    <div class="card">
      <p class="section-kicker mb-2">Produk Terlaris</p>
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
            <tr v-for="(p, idx) in topProducts" :key="p.id">
              <td class="font-mono">{{ idx + 1 }}</td>
              <td class="font-semibold" style="color:var(--wh)">{{ p.name }}</td>
              <td>{{ p.category?.name || '-' }}</td>
              <td class="font-mono">{{ p.sold_count }}</td>
              <td class="font-mono font-bold" style="color:var(--pk)">{{ rp(p.price * p.sold_count) }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { computed } from 'vue';
import { Head } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
  stats: Object,
  byGroup: Array,
  byCategory: Array,
  topProducts: Array,
  weeklySales: Array,
});

const rp = (v) => 'Rp ' + (v || 0).toLocaleString('id-ID');

const maxGroupVal = computed(() => Math.max(...(props.byGroup || []).map(g => g.value), 1));
const maxCatVal = computed(() => Math.max(...(props.byCategory || []).map(c => c.value), 1));

const barWidth = (val, max) => Math.round((val / max) * 100);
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
  font-weight: 700;
  font-size: 1.1rem;
  text-transform: uppercase;
  color: var(--wh, #fff);
}
.report-subtitle {
  font-size: 0.75rem;
  color: var(--ow, #c8cdd3);
  margin-top: 2px;
}
</style>
