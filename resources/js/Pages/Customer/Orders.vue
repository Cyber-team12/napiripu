<template>
  <CustomerLayout>
    <Head title="Pesanan Saya" />
    <section class="py-8 px-4">
      <div class="max-w-5xl mx-auto">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
          <div>
            <h1 class="text-2xl sm:text-3xl font-bold font-display text-white">Pesanan Saya</h1>
            <p class="text-xs sm:text-sm text-gray-400 mt-1">Riwayat pembelian merchandise reguler maupun pengajuan Custom Commission.</p>
          </div>

          <div class="flex flex-wrap gap-2">
            <button
              type="button"
              @click="activeTab = 'orders'"
              class="px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-wider border transition-colors duration-150"
              :class="activeTab === 'orders'
                ? 'bg-[#89CFF0] text-[#060d17] keep-dark-text border-transparent'
                : 'bg-white/5 text-gray-300 border-white/15 hover:bg-white/10'"
            >
              Pesanan Merch ({{ orders.total ?? orders.data.length }})
            </button>
            <button
              type="button"
              @click="activeTab = 'commissions'"
              class="px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-wider border transition-colors duration-150"
              :class="activeTab === 'commissions'
                ? 'bg-[#FF85A1] text-[#060d17] keep-dark-text border-transparent'
                : 'bg-white/5 text-gray-300 border-white/15 hover:bg-white/10'"
            >
              Custom Commission ({{ commissions.length }})
            </button>
          </div>
        </div>

        <div v-if="activeTab === 'orders'">
          <div v-if="orders.data.length > 0" class="space-y-4">
            <div
              v-for="order in orders.data"
              :key="order.id"
              class="glass rounded-2xl p-5 transition-colors duration-150 hover:border-[#89CFF0]/40"
            >
              <div class="flex items-center justify-between mb-3 gap-2 flex-wrap">
                <div>
                  <span
                    class="text-sm font-mono tabular-nums font-semibold"
                    style="color:var(--accent-bl);"
                  >
                    {{ order.order_number }}
                  </span>
                  <span class="text-xs text-gray-400 ml-3">{{ formatDate(order.created_at) }}</span>
                </div>
                <span
                  class="text-xs font-semibold px-2.5 py-1 rounded-full"
                  :class="statusClass(order.status)"
                >
                  {{ statusLabel(order.status) }}
                </span>
              </div>
              <div class="flex items-center gap-3 mb-3">
                <div
                  v-for="item in order.items?.slice(0, 3)"
                  :key="item.id"
                  class="w-14 h-14 rounded-lg bg-white/10 overflow-hidden border border-white/10"
                >
                  <img
                    :src="itemImage(item)"
                    :alt="item.product?.name || 'Produk pesanan'"
                    class="w-full h-full object-cover"
                  />
                </div>
                <span
                  v-if="order.items?.length > 3"
                  class="text-xs text-gray-400 tabular-nums">+{{ order.items.length - 3 }} lainnya</span>
              </div>
              <div class="flex items-center justify-between">
                <span class="text-sm text-gray-400">Total: <span class="text-white font-bold font-mono tabular-nums">Rp {{ formatPrice(order.total) }}</span></span>
                <Link
                  :href="route('orders.show', order.id)"
                  class="text-sm font-medium hover:underline inline-flex items-center gap-1"
                  style="color:var(--accent-bl);"
                >
                  Detail
                  <svg
                    aria-hidden="true"
                    class="w-3.5 h-3.5"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewBox="0 0 24 24"
                  >
                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6" />
                  </svg>
                </Link>
              </div>
            </div>

            <AdminPagination
              v-if="orders.links?.length > 3"
              :paginator="orders"
              variant="customer"
              class="mt-8"
            />
          </div>

          <div v-else class="text-center py-20 space-y-4">
            <div class="w-14 h-14 mx-auto rounded-xl glass flex items-center justify-center">
              <svg
                aria-hidden="true"
                class="w-7 h-7"
                style="color:var(--accent-bl);"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"
                />
              </svg>
            </div>
            <p class="text-lg text-gray-400">Belum ada pesanan merch</p>
            <Link href="/#catalog" class="btn-kpop !rounded-lg inline-block !w-auto px-6">Mulai Belanja</Link>
          </div>
        </div>

        <div v-else>
          <div v-if="commissions.length > 0" class="space-y-4">
            <div
              v-for="comm in commissions"
              :key="comm.id"
              class="glass rounded-2xl p-5 border border-white/10 space-y-3"
            >
              <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex flex-wrap items-center gap-2.5">
                  <span class="text-sm font-mono tabular-nums font-bold text-[#89CFF0]">
                    {{ comm.commission_number }}
                  </span>
                  <span class="text-xs text-gray-400">{{ formatDate(comm.created_at) }}</span>
                  <span
                    v-if="comm.is_rush"
                    class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#FF85A1]/20 text-[#FF85A1]">IN RUSH</span>
                </div>
                <span
                  class="text-xs font-semibold px-2.5 py-1 rounded-full"
                  :class="customerCommissionStatusBadgeClass(comm.status)"
                >
                  {{ commissionStatusLabel(comm.status) }}
                </span>
              </div>

              <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                  <p class="text-sm font-semibold text-white">
                    {{ commissionTypeLabel(comm.type) }} — {{ commissionStyleLabel(comm.style) }} ({{ comm.person_count }} karakter)
                  </p>
                  <p class="text-xs text-gray-400 mt-0.5">
                    Kebutuhan: {{ commissionServiceLabel(comm.service_type) }} · Revisi {{ comm.revision_count }}/{{ comm.max_revisions }}
                  </p>
                </div>
                <div class="text-right">
                  <span class="text-xs text-gray-400 block">
                    {{ comm.status === 'pending' ? 'Estimasi' : 'Harga Final' }}
                  </span>
                  <span class="text-base font-bold font-mono tabular-nums text-[#FF85A1]">Rp {{ formatPrice(comm.total_price) }}</span>
                </div>
              </div>

              <p
                v-if="comm.admin_notes"
                class="text-xs text-gray-200 bg-[#89CFF0]/10 border border-[#89CFF0]/25 rounded-lg px-3 py-2"
              >
                <strong class="text-[#89CFF0]">Catatan Admin:</strong> {{ comm.admin_notes }}
              </p>

              <div class="flex justify-end pt-1">
                <Link
                  :href="route('commission.index', { tab: 'history' })"
                  class="text-xs font-semibold text-[#89CFF0] hover:underline inline-flex items-center gap-1"
                >
                  Lihat Detail, Hasil &amp; Ajukan Revisi
                  <svg
                    aria-hidden="true"
                    class="w-3.5 h-3.5"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewBox="0 0 24 24"
                  >
                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6" />
                  </svg>
                </Link>
              </div>
            </div>
          </div>

          <div v-else class="text-center py-20 space-y-4">
            <p class="text-lg text-gray-400">Belum ada pengajuan commission</p>
            <Link
              :href="route('commission.index') + '#commission-form'"
              class="btn-kpop !rounded-lg inline-block !w-auto px-6"
            >
              Ajukan Commission Sekarang
            </Link>
          </div>
        </div>
      </div>
    </section>
  </CustomerLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import CustomerLayout from '@/Layouts/CustomerLayout.vue';
import AdminPagination from '@/Components/AdminPagination.vue';
import {
  customerOrderStatusBadgeClass as statusClass,
  customerOrderStatusLabel as statusLabel,
} from '@/utils/orderStatus';
import {
  commissionStatusLabel,
  customerCommissionStatusBadgeClass,
  commissionTypeLabel,
  commissionStyleLabel,
  commissionServiceLabel,
} from '@/utils/commissionStatus';
import { formatPrice, formatDate } from '@/utils/format';
import { itemImage } from '@/utils/productImage';

const props = defineProps({
  orders: Object,
  commissions: {
    type: Array,
    default: () => [],
  },
});

const initialTab =
  typeof window !== 'undefined' && new URLSearchParams(window.location.search).get('tab') === 'commissions'
    ? 'commissions'
    : 'orders';
const activeTab = ref(initialTab);
</script>
