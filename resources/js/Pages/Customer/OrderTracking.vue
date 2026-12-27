<template>
  <CustomerLayout>
    <Head title="Lacak Pesanan" />
    <section class="py-8 px-4">
      <div class="max-w-2xl mx-auto">
        <Link
          :href="route('orders.show', order.id)"
          class="text-sm font-medium hover:underline mb-4 inline-flex items-center gap-1.5"
          style="color:var(--accent-bl);"
        >
          <svg
            aria-hidden="true"
            class="w-4 h-4"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            viewBox="0 0 24 24"
          >
            <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" />
          </svg>
          Kembali ke Detail
        </Link>

        <div class="glass rounded-2xl p-6 mb-6">
          <div class="flex items-start justify-between gap-3 flex-wrap">
            <div>
              <h1 class="text-xl font-bold font-display text-white mb-1 flex items-center gap-2">
                <svg
                  aria-hidden="true"
                  class="w-5 h-5"
                  style="color:var(--accent-bl);"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"
                  /><circle cx="12" cy="10" r="3"/>
                </svg>
                Lacak Pesanan
              </h1>
              <p class="text-sm font-mono tabular-nums text-gray-400">{{ order.order_number }}</p>
            </div>
            <div class="flex items-center gap-2 flex-wrap">
              <span
                v-if="canTrackOrderShipment(order) && order.shipment"
                class="text-xs px-3 py-1 rounded-full font-semibold bg-[#89CFF0]/15 text-[#89CFF0]"
              >
                {{ shipmentStatusLabel(order.shipment.status) }}
              </span>
              <button
                v-if="canTrackOrderShipment(order) && canRefreshTracking"
                type="button"
                @click="refreshLiveTracking"
                :disabled="refreshing || retrySeconds > 0"
                class="text-xs px-3 py-1 rounded-full font-semibold border border-[#89CFF0]/40 hover:bg-[#89CFF0]/15 transition disabled:opacity-50"
                style="color:var(--accent-bl);"
              >
                <template v-if="retrySeconds">Coba lagi dalam {{ retrySeconds }} detik</template>
                <template v-else>{{ refreshing ? 'Menyegarkan...' : 'Refresh Tracking' }}</template>
              </button>
            </div>
          </div>
          <p v-if="trackingFeedback" class="mt-3 text-xs text-gray-300">{{ trackingFeedback }}</p>
        </div>

        <div class="glass rounded-2xl p-6 space-y-6">
          <div
            v-if="canTrackOrderShipment(order) && order.shipment"
            class="grid sm:grid-cols-2 gap-4 pb-5 border-b border-white/10 text-sm"
          >
            <div class="space-y-1.5">
              <p class="text-xs uppercase tracking-wider text-gray-400">Ekspedisi &amp; Berat</p>
              <p class="text-white font-semibold">
                {{ order.shipment.courier_name || order.shipment.courier_code?.toUpperCase() }}
                <span
                  v-if="order.shipment.courier_service"
                  class="font-mono text-xs text-gray-400">({{ order.shipment.courier_service }})</span>
              </p>
              <p class="text-xs text-gray-400">
                Berat Paket: <span class="text-white font-mono tabular-nums">{{ order.shipment.weight || 250 }} g</span>
                <span v-if="order.shipment.estimated_days" class="ml-2">· Est. {{ order.shipment.estimated_days }} hari</span>
              </p>
            </div>
            <div class="space-y-1.5">
              <p class="text-xs uppercase tracking-wider text-gray-400">Nomor Resi</p>
              <div class="flex items-center gap-2">
                <span
                  class="font-mono tabular-nums font-semibold"
                  :style="order.shipment.tracking_number ? { color: 'var(--accent-bl)' } : {}"
                >
                  {{ order.shipment.tracking_number || 'Menunggu nomor resi' }}
                </span>
                <button
                  v-if="order.shipment.tracking_number"
                  type="button"
                  @click="copyResi"
                  class="px-2 py-0.5 rounded-md text-[11px] border border-white/15 hover:bg-white/10 transition text-gray-300"
                >
                  {{ copied ? 'Disalin' : 'Salin' }}
                </button>
              </div>
              <p class="text-xs text-gray-400 truncate">
                Tujuan: {{ order.shipping_city }}, {{ order.shipping_province }} {{ order.shipping_postal_code }}
              </p>
              <a
                v-if="order.shipment.tracking_url"
                :href="order.shipment.tracking_url"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center gap-1 text-xs font-semibold hover:underline"
                style="color:var(--accent-bl);"
              >
                Buka Halaman Lacak Kurir
                <svg
                  aria-hidden="true"
                  class="w-3.5 h-3.5"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6M15 3h6v6M10 14L21 3"
                  />
                </svg>
              </a>
            </div>
          </div>

          <div v-else class="pb-5 border-b border-white/10 text-sm text-gray-400">
            {{ isOrderPaymentFailed(order)
              ? 'Pesanan ini dibatalkan atau pembayaran gagal/kedaluwarsa, sehingga tidak memiliki data pengiriman.'
              : 'Data resi pengiriman belum tersedia — akan muncul setelah pembayaran dikonfirmasi dan paket diproses.' }}
          </div>

          <div v-if="canTrackOrderShipment(order)" class="relative pl-8 space-y-6">
            <div v-for="(step, i) in trackingSteps" :key="i" class="relative">
              <div
                class="absolute -left-8 top-0.5 w-5 h-5 rounded-full border-2 flex items-center justify-center"
                :class="i <= currentStep ? 'border-[#89CFF0] bg-[#89CFF0]/20' : 'border-gray-500/60 bg-transparent'"
              >
                <div
                  v-if="i <= currentStep"
                  class="w-2 h-2 rounded-full"
                  style="background:var(--accent-bl);"
                ></div>
              </div>
              <div
                v-if="i < trackingSteps.length - 1"
                class="absolute -left-[18px] top-6 w-0.5 h-full"
                :style="{ background: i < currentStep ? 'var(--accent-bl)' : 'rgba(148,163,184,0.35)' }"
              ></div>
              <div>
                <p class="text-sm font-semibold" :class="i <= currentStep ? 'text-white' : 'text-gray-500'">
                  {{ step.label }}
                </p>
                <p class="text-xs text-gray-400">{{ step.desc }}</p>
              </div>
            </div>
          </div>
          <div v-else class="text-center py-4">
            <Link :href="route('orders.show', order.id)" class="btn-kpop inline-block !w-auto px-5 text-xs">
              Kembali ke Detail Pesanan
            </Link>
          </div>

          <div v-if="order.shipment?.tracking_history?.length" class="pt-5 border-t border-white/10">
            <h2 class="text-sm font-bold uppercase tracking-wider text-white mb-3">Riwayat Perjalanan Paket</h2>
            <div class="space-y-2.5">
              <div
                v-for="(log, idx) in [...order.shipment.tracking_history].reverse()"
                :key="idx"
                class="p-3 rounded-xl bg-white/5 border border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs"
              >
                <div>
                  <p class="font-semibold text-white">
                    {{ log.label || shipmentStatusLabel(log.status) }}
                    <span
                      v-if="log.location"
                      class="font-mono text-[11px] ml-1.5"
                      style="color:var(--accent-bl);">· {{ log.location }}</span>
                  </p>
                  <p class="text-gray-300 mt-0.5">{{ log.note }}</p>
                </div>
                <span class="font-mono text-[11px] text-gray-400 whitespace-nowrap shrink-0">
                  {{ formatShipmentTimestamp(log.updated_at) }}
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </CustomerLayout>
</template>

<script setup>
import axios from 'axios';
import { computed, onUnmounted, ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import CustomerLayout from '@/Layouts/CustomerLayout.vue';
import { useRetryAfter } from '@/composables/useRetryAfter';
import {
  shipmentStatusLabel,
  formatShipmentTimestamp,
  canTrackOrderShipment,
  isOrderPaymentFailed,
} from '@/utils/shipmentStatus';

const props = defineProps({
  order: Object,
  biteshipConfigured: Boolean,
});
const copied = ref(false);
const refreshing = ref(false);
const trackingFeedback = ref('');
const { retrySeconds, handleRateLimit } = useRetryAfter();
const refreshController = new AbortController();
onUnmounted(() => refreshController.abort());

const canRefreshTracking = computed(() => {
  const s = props.order?.shipment;
  return Boolean(
    props.biteshipConfigured && s && (s.biteship_order_id || s.biteship_tracking_id || s.tracking_number),
  );
});

const refreshLiveTracking = async () => {
  if (refreshing.value || retrySeconds.value) return;
  refreshing.value = true;
  trackingFeedback.value = '';
  try {
    await axios.post(route('orders.refresh-tracking', props.order.id), null, {
      signal: refreshController.signal,
    });
    router.reload({ only: ['order'] });
    trackingFeedback.value = 'Status tracking diperbarui dari Biteship.';
  } catch (err) {
    if (!refreshController.signal.aborted && !handleRateLimit(err.response)) {
      trackingFeedback.value = err.response?.data?.message || 'Gagal menyegarkan tracking Biteship.';
    }
  } finally {
    refreshing.value = false;
  }
};

const copyResi = async () => {
  const tracking = props.order?.shipment?.tracking_number;
  if (!tracking) return;
  try {
    await navigator.clipboard.writeText(tracking);
    copied.value = true;
    setTimeout(() => {
      copied.value = false;
    }, 2000);
  } catch (e) {}
};

const trackingSteps = [
  { label: 'Pesanan Dibuat', desc: 'Pesanan sedang menunggu konfirmasi' },
  { label: 'Dikonfirmasi', desc: 'Pembayaran telah diverifikasi' },
  { label: 'Diproses', desc: 'Pesanan sedang dikemas' },
  { label: 'Dikirim', desc: 'Paket dalam perjalanan' },
  { label: 'Diterima', desc: 'Paket telah sampai tujuan' },
];

const statusMap = { pending: 0, confirmed: 1, processing: 2, shipped: 3, delivered: 4, completed: 4 };
const currentStep = computed(() => statusMap[props.order.status] ?? 0);
</script>
