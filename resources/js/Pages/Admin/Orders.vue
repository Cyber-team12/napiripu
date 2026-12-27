<template>
  <AdminLayout title="Pesanan">
    <Head title="Admin - Pesanan" />

    <div class="report-toolbar mb-4">
      <div class="flex items-center gap-2.5 flex-wrap w-full sm:w-auto">
        <div class="inp-icon-wrap w-full sm:w-64">
          <span class="inp-icon-left">
            <MagnifyingGlassIcon aria-hidden="true" class="w-4 h-4" />
          </span>
          <label for="adm-orders-search" class="sr-only">Cari pesanan atau customer</label>
          <input
            id="adm-orders-search"
            v-model="search"
            @input="debounceFilter"
            type="text"
            class="inp inp-icon !w-full h-[42px]"
            placeholder="Cari pesanan / customer..."
          />
        </div>
        <div class="inp-icon-wrap w-full sm:w-48">
          <span class="inp-icon-left">
            <FunnelIcon aria-hidden="true" class="w-4 h-4" />
          </span>
          <label for="adm-orders-status" class="sr-only">Filter status pesanan</label>
          <select
            id="adm-orders-status"
            v-model="filterStatus"
            @change="applyFilter"
            class="inp inp-icon !w-full h-[42px] whitespace-nowrap"
          >
            <option value="">Semua Status</option>
            <option v-for="s in statuses" :key="s" :value="s">{{ s.toUpperCase() }}</option>
          </select>
        </div>
      </div>

      <div
        class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-white/5 border border-white/10 text-xs sm:text-sm text-gray-300"
      >
        <ClipboardDocumentListIcon aria-hidden="true" class="w-4 h-4 adm-num shrink-0" />
        <span>Total: <strong class="font-mono adm-num">{{ orders.total ?? (orders.data?.length || 0) }}</strong> pesanan</span>
      </div>
    </div>

    <div class="card overflow-x-auto mb-6">
      <AdminSectionHeading
        title="Daftar Pesanan"
        :icon="ClipboardDocumentListIcon"
        tone="bl"
        class="mb-4"
      />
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
              <Link
                :href="route('admin.orders.show', order.id)"
                class="btn-g !py-1.5 !px-3 !text-xs inline-flex items-center gap-1.5 whitespace-nowrap"
                title="Lihat Rincian Pesanan"
              >
                <EyeIcon aria-hidden="true" class="w-4 h-4" />
                <span>Rincian</span>
              </Link>
            </td>
          </tr>
          <tr v-if="!orders.data || orders.data.length === 0">
            <td colspan="6">
              <AdminEmptyState
                :icon="ClipboardDocumentListIcon"
                message="Tidak ada pesanan ditemukan"
                hint="Coba ubah kata kunci pencarian atau filter status."
              />
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <AdminPagination :paginator="orders" />
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import AdminPagination from '@/Components/AdminPagination.vue';
import AdminSectionHeading from '@/Components/AdminSectionHeading.vue';
import AdminEmptyState from '@/Components/AdminEmptyState.vue';
import {
  ClipboardDocumentListIcon,
  EyeIcon,
  FunnelIcon,
  MagnifyingGlassIcon,
} from '@heroicons/vue/24/outline';
import { ORDER_STATUSES, orderStatusBadgeClass } from '@/utils/orderStatus';
import { debounce } from '@/utils/debounce';
import { formatPriceOrZero as formatPrice, formatDate } from '@/utils/format';

const props = defineProps({
  orders: Object,
  filters: Object,
});

const search = ref(props.filters?.search || '');
const filterStatus = ref(props.filters?.status || '');
const statuses = ORDER_STATUSES;

const applyFilter = () => {
  router.get(
    route('admin.orders.index'),
    {
      search: search.value || undefined,
      status: filterStatus.value || undefined,
    },
    { preserveState: true, replace: true },
  );
};

const debounceFilter = debounce(applyFilter, 300);
</script>
