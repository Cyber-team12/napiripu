<template>
  <AdminLayout title="Analisis Penjualan">
    <Head title="Analisis Penjualan" />

    <div class="report-toolbar mb-5">
      <form @submit.prevent="applyFilter" class="flex items-center gap-2.5 flex-wrap w-full lg:w-auto">
        <div class="flex items-center gap-2 flex-wrap">
          <div class="inp-icon-wrap">
            <span class="inp-icon-left">
              <CalendarDaysIcon aria-hidden="true" class="w-4 h-4" />
            </span>
            <label for="analytics-start-date" class="sr-only">Tanggal mulai laporan</label>
            <input
              id="analytics-start-date"
              v-model="startDate"
              type="date"
              class="inp inp-icon h-[42px] text-xs sm:text-sm"
            />
          </div>
          <span class="text-xs text-gray-400 font-medium">s/d</span>
          <div class="inp-icon-wrap">
            <span class="inp-icon-left">
              <CalendarDaysIcon aria-hidden="true" class="w-4 h-4" />
            </span>
            <label for="analytics-end-date" class="sr-only">Tanggal akhir laporan</label>
            <input
              id="analytics-end-date"
              v-model="endDate"
              type="date"
              class="inp inp-icon h-[42px] text-xs sm:text-sm"
            />
          </div>
        </div>

        <div class="flex items-center gap-2">
          <button
            type="submit"
            :disabled="hasInvalidRange"
            class="btn-g h-[42px] disabled:opacity-50 disabled:cursor-not-allowed"
          >
            <FunnelIcon aria-hidden="true" class="w-4 h-4" />
            <span>Terapkan</span>
          </button>
          <button
            v-if="hasActiveFilter"
            type="button"
            @click="resetFilter"
            class="btn-g h-[42px]"
          >
            <ArrowPathIcon aria-hidden="true" class="w-4 h-4" />
            <span>Reset</span>
          </button>
        </div>
      </form>

      <div class="report-actions">
        <div
          class="inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-white/5 border border-white/10 text-xs text-gray-300"
        >
          <CalendarDaysIcon aria-hidden="true" class="w-4 h-4 adm-num shrink-0" />
          <span>Periode: <strong class="text-white">{{ period?.label || 'Semua Periode' }}</strong></span>
        </div>

        <a
          v-if="!hasInvalidRange"
          :href="exportPdfUrl"
          class="btn-r h-[42px] no-underline"
        >
          <DocumentArrowDownIcon aria-hidden="true" class="w-4 h-4 shrink-0" />
          <span>Export Laporan PDF</span>
        </a>
        <button
          v-else
          type="button"
          disabled
          class="btn-r h-[42px] opacity-50 cursor-not-allowed"
        >
          <DocumentArrowDownIcon aria-hidden="true" class="w-4 h-4 shrink-0" />
          <span>Export Laporan PDF</span>
        </button>
      </div>
    </div>

    <div
      v-if="hasInvalidRange"
      role="alert"
      class="mb-4 rounded-xl border border-red-500/40 bg-red-500/15 px-4 py-2.5 text-xs text-red-300"
    >
      Tanggal mulai tidak boleh lebih besar dari tanggal akhir laporan.
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
      <AdminStatCard
        label="Total Omset Penjualan"
        :value="idr(stats.total_revenue)"
        value-class="text-xl sm:text-2xl text-white truncate"
        :icon="BanknotesIcon"
        tone="pk"
      >
        <template #hint>
          Dari <span class="font-mono font-bold adm-num">{{ num(stats.paid_orders_count) }}</span> pesanan terkonfirmasi (termasuk ongkir)
        </template>
      </AdminStatCard>

      <AdminStatCard
        label="Omset Bersih Produk"
        :value="idr(stats.net_product_revenue)"
        value-class="text-xl sm:text-2xl text-white truncate"
        :icon="ShoppingBagIcon"
        tone="ok"
      >
        <template #hint>
          Diskon <span class="font-mono font-bold adm-num">{{ idr(stats.total_discount) }}</span> &middot; Ongkir <span class="font-mono font-bold adm-num">{{ idr(stats.total_shipping) }}</span>
        </template>
      </AdminStatCard>

      <AdminStatCard
        label="Rata-rata per Order"
        :value="idr(stats.average_order_value)"
        value-class="text-xl sm:text-2xl text-white truncate"
        :icon="ReceiptPercentIcon"
        tone="bl"
      >
        <template #hint>
          <span class="font-mono font-bold adm-num">
            {{ num(stats.paid_units_sold) }}
          </span> unit terjual pada transaksi lunas
        </template>
      </AdminStatCard>

      <AdminStatCard
        label="Status Pesanan Periode"
        :value="`${num(stats.paid_orders_count)} Lunas`"
        value-class="text-xl sm:text-2xl text-white truncate"
        :icon="ClipboardDocumentCheckIcon"
        tone="pu"
      >
        <template #hint>
          Pending <span class="font-mono font-bold adm-num">{{ num(stats.pending_orders_count) }}</span> &middot; Batal <span class="font-mono font-bold adm-num">{{ num(stats.cancelled_orders_count) }}</span>
        </template>
      </AdminStatCard>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
      <AdminStatCard
        label="Produk Paling Laris"
        :value="stats.top_product_name"
        value-class="text-lg sm:text-xl text-white truncate"
        :title="stats.top_product_name"
        :icon="FireIcon"
        tone="pk"
      >
        <template #hint>
          <span class="font-mono font-bold adm-num">{{ num(stats.top_product_sold) }}</span> terjual &middot; Stok:
          <span class="font-mono font-bold adm-num">{{ num(stats.top_product_stock) }}</span>
        </template>
      </AdminStatCard>

      <AdminStatCard
        label="Kategori Paling Laris"
        :value="stats.top_category_name"
        value-class="text-xl sm:text-2xl text-white truncate"
        :icon="TagIcon"
        tone="bl"
      >
        <template #hint>
          <span class="font-mono font-bold adm-num">{{ num(stats.top_category_sold) }}</span> terjual &middot; Stok:
          <span class="font-mono font-bold adm-num">{{ num(stats.top_category_stock) }}</span>
        </template>
      </AdminStatCard>

      <AdminStatCard
        label="Total Unit Terjual"
        :value="num(stats.total_sold)"
        :icon="ArrowTrendingUpIcon"
        tone="ok"
      >
        <template #hint>
          Dari <span class="font-mono font-bold adm-num">{{ num(stats.total_sku) }}</span> SKU produk
        </template>
      </AdminStatCard>

      <AdminStatCard
        label="Total Sisa Stok"
        :value="num(stats.total_stock)"
        hint="Total stok seluruh katalog"
        :icon="ArchiveBoxIcon"
        tone="pu"
      />
    </div>

    <div class="grid lg:grid-cols-2 gap-4 mb-5">
      <div class="card">
        <AdminSectionHeading title="Top 5 Produk Paling Laris" :icon="ChartBarIcon" tone="pk" class="mb-4" />
        <div class="space-y-3.5">
          <div v-for="p in topFiveProducts" :key="p.id" class="flex items-center gap-3">
            <span class="text-sm font-medium flex-shrink-0 w-32 sm:w-36 truncate text-white" :title="p.name">
              {{ p.name }}
            </span>
            <div class="flex-1 h-3 rounded-full" style="background:var(--adm-track)">
              <div
                class="h-full rounded-full transition-all duration-500"
                :style="{ width: barWidth(p.revenue || p.sold_count, maxProductMetric) + '%', background: 'linear-gradient(90deg, #FF85A1, #89CFF0)' }"
              ></div>
            </div>
            <span
              class="text-xs font-mono font-bold flex-shrink-0 text-right whitespace-nowrap text-gray-400"
            >
              <span class="adm-num">{{ num(p.paid_units ?? p.sold_count) }}</span> terjual &middot; {{ idr(p.revenue) }}
            </span>
          </div>
          <AdminEmptyState
            v-if="!topFiveProducts.length"
            :icon="ChartBarIcon"
            message="Belum ada data produk terlaris"
          />
        </div>
      </div>

      <div class="card">
        <AdminSectionHeading
          title="Penjualan &amp; Omset per Kategori"
          :icon="ChartPieIcon"
          tone="bl"
          class="mb-4"
        />
        <div class="space-y-3.5">
          <div v-for="c in byCategory" :key="c.name" class="flex items-center gap-3">
            <span class="text-sm font-medium flex-shrink-0 w-32 sm:w-36 truncate text-white">{{ c.name }}</span>
            <div class="flex-1 h-3 rounded-full" style="background:var(--adm-track)">
              <div
                class="h-full rounded-full transition-all duration-500"
                :style="{ width: barWidth(c.revenue || c.sold, maxCatMetric) + '%', background: 'linear-gradient(90deg, #89CFF0, #FF85A1)' }"
              ></div>
            </div>
            <span
              class="text-xs font-mono font-bold flex-shrink-0 text-right whitespace-nowrap text-gray-400"
            >
              <span class="adm-num">{{ num(c.paid_units ?? c.sold) }}</span> terjual &middot; {{ idr(c.revenue) }}
            </span>
          </div>
          <AdminEmptyState
            v-if="!byCategory?.length"
            :icon="ChartPieIcon"
            message="Belum ada data kategori"
          />
        </div>
      </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-4 mb-5">
      <div class="card">
        <AdminSectionHeading title="Omset Metode Pembayaran" :icon="CreditCardIcon" tone="pk" class="mb-4" />
        <div v-if="byPaymentMethod?.length" class="space-y-3">
          <div
            v-for="pm in byPaymentMethod"
            :key="pm.method"
            class="adm-subcard p-3.5 rounded-xl flex items-center justify-between gap-3"
          >
            <div>
              <p class="text-sm font-semibold text-white">{{ pm.label }}</p>
              <p class="text-xs text-gray-400 mt-0.5 tabular-nums">{{ num(pm.orders_count) }} pesanan lunas</p>
            </div>
            <span class="font-mono text-sm font-bold adm-num whitespace-nowrap">{{ idr(pm.revenue) }}</span>
          </div>
        </div>
        <AdminEmptyState
          v-else
          :icon="CreditCardIcon"
          message="Belum ada pembayaran terkonfirmasi"
        />
      </div>

      <div class="card lg:col-span-2">
        <div class="flex items-center justify-between gap-2 mb-4">
          <AdminSectionHeading title="Daftar Stok &amp; Omset Produk" :icon="CubeIcon" tone="ok" />
          <Link
            :href="route('admin.inventory.index')"
            class="text-sm font-medium adm-num hover:underline inline-flex items-center gap-1 shrink-0"
          >
            Kelola Inventory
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
                <th>Omset</th>
                <th>Sisa Stok</th>
                <th>Status Stok</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(p, idx) in topProducts" :key="p.id">
                <td class="font-mono font-semibold adm-num">{{ idx + 1 }}</td>
                <td class="font-semibold text-white">{{ p.name }}</td>
                <td>{{ p.category?.name || '-' }}</td>
                <td class="font-mono font-semibold adm-num">{{ num(p.paid_units ?? p.sold_count) }}</td>
                <td class="font-mono font-semibold adm-num whitespace-nowrap">{{ idr(p.revenue) }}</td>
                <td class="font-mono font-semibold adm-num">{{ num(p.stock) }}</td>
                <td><span class="bdg" :class="stockBadgeClass(p)">{{ stockStatusLabel(p) }}</span></td>
              </tr>
              <tr v-if="!topProducts?.length">
                <td colspan="7">
                  <AdminEmptyState :icon="CubeIcon" message="Belum ada data produk" />
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="flex items-center justify-between gap-2 mb-4 flex-wrap">
        <AdminSectionHeading title="Rincian Transaksi Penjualan (Omset)" :icon="BanknotesIcon" tone="bl" />
        <span class="text-xs text-gray-400 tabular-nums">
          Menampilkan <strong class="text-white font-mono">{{ num(transactions?.length || 0) }}</strong> dari <strong class="text-white font-mono">{{ num(stats.paid_orders_count) }}</strong> transaksi lunas
        </span>
      </div>
      <div class="overflow-x-auto">
        <table class="tbl">
          <thead>
            <tr>
              <th>No. Order</th>
              <th>Tanggal (WIB)</th>
              <th>Customer</th>
              <th>Metode</th>
              <th>Subtotal</th>
              <th>Ongkir</th>
              <th>Total</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="trx in transactions" :key="trx.id">
              <td class="font-mono font-bold text-white">
                <Link :href="route('admin.orders.show', trx.id)" class="hover:underline adm-num">
                  {{ trx.order_number }}
                </Link>
              </td>
              <td class="text-xs text-gray-400 whitespace-nowrap">{{ trx.date }}</td>
              <td class="font-medium text-white">{{ trx.customer_name }}</td>
              <td class="text-xs whitespace-nowrap">{{ trx.payment_label }}</td>
              <td class="font-mono text-xs whitespace-nowrap">{{ idr(trx.subtotal) }}</td>
              <td class="font-mono text-xs whitespace-nowrap">{{ idr(trx.shipping_cost) }}</td>
              <td class="font-mono font-bold adm-num whitespace-nowrap">{{ idr(trx.total) }}</td>
              <td><span class="bdg" :class="orderStatusBadgeClass(trx.status)">{{ trx.status_label }}</span></td>
            </tr>
            <tr v-if="!transactions?.length">
              <td colspan="8">
                <AdminEmptyState
                  :icon="BanknotesIcon"
                  message="Belum ada transaksi penjualan terkonfirmasi pada periode ini"
                />
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { computed, ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import AdminStatCard from '@/Components/AdminStatCard.vue';
import AdminSectionHeading from '@/Components/AdminSectionHeading.vue';
import AdminEmptyState from '@/Components/AdminEmptyState.vue';
import {
  ArchiveBoxIcon,
  ArrowPathIcon,
  ArrowTrendingUpIcon,
  BanknotesIcon,
  CalendarDaysIcon,
  ChartBarIcon,
  ChartPieIcon,
  ChevronRightIcon,
  ClipboardDocumentCheckIcon,
  CreditCardIcon,
  CubeIcon,
  DocumentArrowDownIcon,
  FireIcon,
  FunnelIcon,
  ReceiptPercentIcon,
  ShoppingBagIcon,
  TagIcon,
} from '@heroicons/vue/24/outline';
import { stockBadgeClass, stockStatusLabel } from '@/utils/stockStatus';
import { orderStatusBadgeClass } from '@/utils/orderStatus';

const props = defineProps({
  stats: Object,
  byCategory: Array,
  topProducts: Array,
  byPaymentMethod: Array,
  transactions: Array,
  period: Object,
  filters: Object,
});

const startDate = ref(props.filters?.start_date || '');
const endDate = ref(props.filters?.end_date || '');

const hasActiveFilter = computed(() => Boolean(props.filters?.start_date || props.filters?.end_date));
const hasInvalidRange = computed(() =>
  Boolean(startDate.value && endDate.value && startDate.value > endDate.value),
);

const queryParams = () => {
  const params = {};
  if (startDate.value) params.start_date = startDate.value;
  if (endDate.value) params.end_date = endDate.value;
  return params;
};

const exportPdfUrl = computed(() => route('admin.analytics.export-pdf', queryParams()));

const applyFilter = () => {
  if (hasInvalidRange.value) return;
  router.get(route('admin.analytics.index'), queryParams(), {
    preserveState: true,
    replace: true,
  });
};

const resetFilter = () => {
  startDate.value = '';
  endDate.value = '';
  router.get(
    route('admin.analytics.index'),
    {},
    {
      preserveState: true,
      replace: true,
    },
  );
};

const num = (v) => Number(v || 0).toLocaleString('id-ID');
const idr = (v) => 'Rp ' + num(v);

const topFiveProducts = computed(() => (props.topProducts || []).slice(0, 5));
const maxProductMetric = computed(() =>
  Math.max(...topFiveProducts.value.map((p) => Number(p.revenue || p.sold_count || 0)), 1),
);
const maxCatMetric = computed(() =>
  Math.max(...(props.byCategory || []).map((c) => Number(c.revenue || c.sold || 0)), 1),
);

const barWidth = (val, max) => Math.round((Number(val || 0) / max) * 100);
</script>
