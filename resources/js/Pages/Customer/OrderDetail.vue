<template>
  <CustomerLayout>
    <Head title="Detail Pesanan" />
    <section class="py-8 px-4">
      <div class="max-w-4xl mx-auto">
        <Link
          :href="route('orders.index')"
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
          Kembali ke Pesanan
        </Link>

        <div class="glass rounded-2xl p-6 mb-6">
          <div class="flex items-center justify-between mb-3 gap-3 flex-wrap">
            <h1 class="text-xl font-bold font-display tabular-nums text-white">{{ order.order_number }}</h1>
            <span
              class="text-xs font-semibold px-3 py-1 rounded-full"
              :class="statusClass(order.status)"
            >
              {{ statusLabel(order.status) }}
            </span>
          </div>
          <p class="text-sm text-gray-400">{{ formatDate(order.created_at) }}</p>
        </div>

        <div
          v-if="isPendingPayment"
          class="glass rounded-2xl p-6 mb-6 border border-[#89CFF0]/40"
        >
          <div
            class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 mb-5 border-b border-white/10"
          >
            <div>
              <h2 class="text-lg font-bold text-white">
                {{ isPendingBcaVa ? 'Pembayaran BCA Virtual Account' : 'Pembayaran QRIS' }}
              </h2>
              <p class="text-xs text-gray-400 mt-0.5">
                {{ isPendingBcaVa
                  ? 'Selesaikan transfer ke nomor Virtual Account BCA di bawah sebelum batas waktu berakhir.'
                  : 'Scan kode QR di bawah sebelum batas waktu berakhir.' }}
              </p>
            </div>
            <div
              class="px-3.5 py-2 rounded-xl border text-center"
              :class="remainingSeconds <= 120 ? 'border-red-500/50 bg-red-500/15 text-red-400' : 'border-[#89CFF0]/40 bg-[#89CFF0]/10'"
              :style="remainingSeconds > 120 ? { color: 'var(--accent-bl)' } : {}"
            >
              <p class="text-[11px] uppercase tracking-wider font-semibold">Sisa Waktu</p>
              <p class="text-xl font-mono tabular-nums font-bold leading-tight">{{ formattedCountdown }}</p>
            </div>
          </div>

          <div v-if="isPendingQris" class="flex flex-col md:flex-row items-center gap-6">
            <div class="bg-white p-3.5 rounded-xl border border-slate-200 shadow-sm shrink-0">
              <img
                v-if="qrCodeUrl"
                :src="qrCodeUrl"
                alt="Kode QRIS Pembayaran"
                class="w-52 h-52 object-contain"
              />
              <div
                v-else
                class="w-52 h-52 flex items-center justify-center text-center text-xs text-slate-600 p-4"
              >
                QR Code belum tersedia. Periksa konfigurasi Midtrans.
              </div>
            </div>

            <div class="flex-1 space-y-3 text-sm text-center md:text-left">
              <div>
                <p class="text-xs text-gray-400 uppercase tracking-wider">Total Pembayaran</p>
                <p
                  class="text-2xl font-bold font-mono tabular-nums"
                  style="color:var(--accent-pk);">Rp {{ formatPrice(order.total) }}</p>
              </div>
              <p class="text-xs text-gray-300 leading-relaxed">
                Gunakan aplikasi <strong>GoPay, OVO, DANA, ShopeePay, LinkAja</strong>, atau <strong>Mobile Banking</strong> berlogo QRIS. Setelah dibayar, status pesanan akan terkonfirmasi otomatis. Jika melewati <strong>20 menit</strong>, pesanan dibatalkan otomatis dan stok kembali.
              </p>
              <p v-if="order.payment?.expired_at" class="text-xs text-gray-400">
                Batas bayar: <span class="text-white font-mono tabular-nums">{{ formatDateTime(order.payment.expired_at) }}</span>
              </p>

              <div class="pt-1 flex flex-wrap items-center justify-center md:justify-start gap-3">
                <button
                  type="button"
                  class="btn-kpop !w-auto px-4 py-2 text-xs font-semibold"
                  :disabled="checkingStatus || retrySeconds > 0"
                  @click="checkPaymentStatus(true)"
                >
                  {{ checkLabel }}
                </button>
                <button
                  v-if="qrCodeUrl"
                  type="button"
                  class="px-3.5 py-2 rounded-lg text-xs font-semibold border border-white/15 bg-white/5 text-gray-200 hover:bg-white/10 transition-colors duration-150 inline-flex items-center gap-1.5"
                  @click="copyQrUrl"
                >
                  <svg
                    v-if="copiedQr"
                    aria-hidden="true"
                    class="w-3.5 h-3.5 text-emerald-400"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2.2"
                    viewBox="0 0 24 24"
                  >
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                  </svg>
                  {{ copiedQr ? 'Link QR Disalin' : 'Salin Link QR' }}
                </button>
                <span v-if="statusNotice" class="text-xs font-medium" style="color:var(--accent-bl);">
                  {{ statusNotice }}
                </span>
              </div>
            </div>
          </div>

          <div v-else class="space-y-5">
            <div class="grid sm:grid-cols-2 gap-4">
              <div class="p-4 rounded-xl border border-[#89CFF0]/30 bg-[#89CFF0]/5">
                <p class="text-[11px] uppercase tracking-wider text-gray-400 mb-1">Nomor BCA Virtual Account</p>
                <div class="flex items-center justify-between gap-2 flex-wrap">
                  <p class="text-xl sm:text-2xl font-mono font-bold tracking-wider text-white tabular-nums">
                    {{ bcaVaNumber || 'Belum tersedia' }}
                  </p>
                  <button
                    v-if="bcaVaNumber"
                    type="button"
                    class="px-3 py-1.5 rounded-lg text-xs font-semibold border border-[#89CFF0]/40 bg-[#89CFF0]/15 hover:bg-[#89CFF0]/25 transition inline-flex items-center gap-1.5"
                    style="color:var(--accent-bl);"
                    @click="copyVaNumber"
                  >
                    <svg
                      v-if="copiedVa"
                      aria-hidden="true"
                      class="w-3.5 h-3.5 text-emerald-400"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2.2"
                      viewBox="0 0 24 24"
                    >
                      <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    {{ copiedVa ? 'Nomor VA Disalin' : 'Salin No. VA' }}
                  </button>
                </div>
              </div>

              <div class="p-4 rounded-xl border border-white/10 bg-white/5">
                <p class="text-[11px] uppercase tracking-wider text-gray-400 mb-1">Total Pembayaran</p>
                <p
                  class="text-xl sm:text-2xl font-bold font-mono tabular-nums"
                  style="color:var(--accent-pk);"
                >
                  Rp {{ formatPrice(order.total) }}
                </p>
                <p v-if="order.payment?.expired_at" class="text-xs text-gray-400 mt-1">
                  Batas bayar: <span class="text-white font-mono tabular-nums">{{ formatDateTime(order.payment.expired_at) }}</span>
                </p>
              </div>
            </div>

            <div
              class="p-4 rounded-xl border border-white/10 bg-white/5 text-xs text-gray-300 space-y-1.5 leading-relaxed"
            >
              <p class="font-semibold text-white">Panduan Transfer BCA Virtual Account:</p>
              <p>1. Buka <strong>myBCA / BCA mobile</strong> (menu <em>m-Transfer &gt; BCA Virtual Account</em>), <strong>KlikBCA</strong>, atau <strong>ATM BCA</strong>.</p>
              <p>2. Masukkan nomor Virtual Account <strong class="font-mono text-white">{{ bcaVaNumber || '-' }}</strong> dan pastikan nominal sesuai tagihan.</p>
              <p>3. Selesaikan pembayaran sebelum batas waktu <strong>20 menit</strong> — status pesanan terkonfirmasi otomatis setelah transfer berhasil (jika melewati batas waktu, pesanan dibatalkan otomatis dan stok produk kembali).</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
              <button
                type="button"
                class="btn-kpop !w-auto px-4 py-2 text-xs font-semibold"
                :disabled="checkingStatus || retrySeconds > 0"
                @click="checkPaymentStatus(true)"
              >
                {{ checkLabel }}
              </button>
              <span v-if="statusNotice" class="text-xs font-medium" style="color:var(--accent-bl);">
                {{ statusNotice }}
              </span>
            </div>
          </div>
        </div>

        <div
          v-else-if="order.status === 'cancelled' && order.payment?.status === 'paid'"
          role="status"
          class="mb-6 rounded-xl border border-amber-400/40 bg-amber-500/10 p-4 text-sm text-amber-300"
        >
          Pembayaran diterima untuk pesanan yang sudah dibatalkan. Hubungi admin dengan nomor pesanan ini.
        </div>

        <div
          v-else-if="order.payment?.status === 'expired' || (order.status === 'cancelled' && order.payment?.status !== 'paid')"
          class="mb-6 rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-400"
        >
          Batas waktu pembayaran telah berakhir atau pesanan dibatalkan. Stok produk pada pesanan ini telah dikembalikan otomatis.
        </div>

        <div class="glass rounded-2xl p-6 mb-6">
          <h2 class="text-lg font-semibold text-white mb-4">Produk</h2>
          <div class="space-y-3">
            <div
              v-for="item in order.items"
              :key="item.id"
              class="flex items-center gap-4 py-3 border-b border-white/10 last:border-0"
            >
              <img
                :src="itemImage(item)"
                :alt="item.product_name || 'Produk'"
                class="w-16 h-16 rounded-lg object-cover border border-white/10"
              />
              <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-white truncate">{{ item.product_name }}</p>
                <p class="text-xs text-gray-400 font-mono tabular-nums">{{ item.quantity }}x @ Rp {{ formatPrice(item.price) }}</p>
              </div>
              <span class="text-sm font-bold text-white font-mono tabular-nums">Rp {{ formatPrice(item.subtotal) }}</span>
            </div>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div class="glass rounded-2xl p-6 flex flex-col justify-between">
            <div>
              <h2 class="text-lg font-semibold text-white mb-4">Pengiriman</h2>
              <div class="text-sm text-gray-300 space-y-1">
                <p><strong>{{ order.shipping_name }}</strong></p>
                <p class="font-mono tabular-nums">{{ order.shipping_phone }}</p>
                <p>{{ order.shipping_address }}</p>
                <p>{{ order.shipping_city }}, {{ order.shipping_province }} {{ order.shipping_postal_code }}</p>
                <p class="mt-2 font-medium" style="color:var(--accent-bl);">
                  {{ order.shipment?.courier_name || order.shipping_courier?.toUpperCase() }} — {{ order.shipment?.courier_service || order.shipping_service }}
                </p>
                <p v-if="canTrackOrderShipment(order) && order.shipment" class="text-xs text-gray-400">
                  Resi:
                  <span class="font-mono text-white font-semibold">
                    {{ order.shipment.tracking_number || 'Menunggu nomor resi' }}
                  </span>
                  <span v-if="order.shipment.weight" class="ml-2">· {{ order.shipment.weight }} g</span>
                </p>
              </div>
            </div>
            <div class="mt-4 pt-3 border-t border-white/10">
              <Link
                v-if="canTrackOrderShipment(order)"
                :href="route('orders.track', order.id)"
                class="text-xs font-semibold hover:underline inline-flex items-center gap-1.5"
                style="color:var(--accent-bl);"
              >
                Lacak Pengiriman &amp; Riwayat Paket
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
              <p v-else-if="isOrderPaymentFailed(order)" class="text-xs text-red-400">
                Tidak ada pengiriman — pesanan dibatalkan atau tidak dibayar.
              </p>
              <p v-else class="text-xs text-gray-400">
                Lacak pengiriman tersedia setelah pembayaran berhasil.
              </p>
            </div>
          </div>
          <div class="glass rounded-2xl p-6">
            <h2 class="text-lg font-semibold text-white mb-4">Pembayaran</h2>
            <div class="text-sm space-y-2">
              <div class="flex justify-between text-gray-400">
                <span>Metode</span><span class="text-white font-semibold">{{ paymentMethodLabel(order.payment?.payment_method) }}</span>
              </div>
              <div class="flex justify-between text-gray-400">
                <span>Subtotal</span><span class="font-mono tabular-nums">Rp {{ formatPrice(order.subtotal) }}</span>
              </div>
              <div
                v-if="order.discount_amount"
                class="flex justify-between text-emerald-400"
              >
                <span>Diskon</span><span class="font-mono tabular-nums">-Rp {{ formatPrice(order.discount_amount) }}</span>
              </div>
              <div class="flex justify-between text-gray-400">
                <span>Ongkir</span><span class="font-mono tabular-nums">Rp {{ formatPrice(order.shipping_cost) }}</span>
              </div>
              <div class="flex justify-between text-white font-bold text-lg pt-2 border-t border-white/10">
                <span>Total</span><span class="font-mono tabular-nums" style="color:var(--accent-pk);">Rp {{ formatPrice(order.total) }}</span>
              </div>
              <p class="mt-2 text-xs font-semibold" :class="paymentTextClass(order.payment?.status)">
                Status: {{ paymentStatusLabel(order.payment?.status) }}
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>
  </CustomerLayout>
</template>

<script setup>
import axios from 'axios';
import { computed, ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import CustomerLayout from '@/Layouts/CustomerLayout.vue';
import { usePaymentPolling } from '@/composables/usePaymentPolling';
import { canTrackOrderShipment, isOrderPaymentFailed } from '@/utils/shipmentStatus';
import { paymentMethodLabel } from '@/utils/paymentMethod';
import {
  customerOrderStatusBadgeClass as statusClass,
  customerOrderStatusLabel as statusLabel,
} from '@/utils/orderStatus';
import { formatPrice } from '@/utils/format';
import { itemImage } from '@/utils/productImage';

const props = defineProps({
  order: Object,
  qrCodeUrl: String,
  qrString: String,
  bcaVaNumber: String,
  midtransConfigured: Boolean,
});

const copiedQr = ref(false);
const copiedVa = ref(false);

const copyQrUrl = async () => {
  if (!props.qrCodeUrl) return;
  try {
    await navigator.clipboard.writeText(props.qrCodeUrl);
    copiedQr.value = true;
    setTimeout(() => {
      copiedQr.value = false;
    }, 2000);
  } catch (e) {
    statusNotice.value = props.qrCodeUrl;
  }
};

const copyVaNumber = async () => {
  if (!props.bcaVaNumber) return;
  try {
    await navigator.clipboard.writeText(props.bcaVaNumber);
    copiedVa.value = true;
    setTimeout(() => {
      copiedVa.value = false;
    }, 2000);
  } catch (e) {
    statusNotice.value = props.bcaVaNumber;
  }
};

const isPendingBcaVa = computed(
  () =>
    props.order.status === 'pending' &&
    props.order.payment?.status === 'pending' &&
    props.order.payment?.payment_method === 'bca_va',
);

const isPendingQris = computed(
  () =>
    props.order.status === 'pending' &&
    props.order.payment?.status === 'pending' &&
    props.order.payment?.payment_method === 'qris',
);

const isPendingPayment = computed(() => isPendingQris.value || isPendingBcaVa.value);

const { remainingSeconds, checkingStatus, retrySeconds, statusNotice, checkPaymentStatus } =
  usePaymentPolling(
    isPendingPayment,
    () => props.order.payment?.expired_at,
    async (signal) => {
      const { data } = await axios.post(route('orders.check-payment', props.order.id), null, { signal });
      const changed =
        data.order_status !== props.order.status || data.payment_status !== props.order.payment?.status;
      if (changed && !signal.aborted) router.reload({ preserveScroll: true });
      return changed;
    },
  );

const checkLabel = computed(() => {
  if (retrySeconds.value) return `Coba lagi dalam ${retrySeconds.value} detik`;
  return checkingStatus.value ? 'Memeriksa...' : 'Cek Status Pembayaran';
});

const formattedCountdown = computed(() => {
  const total = remainingSeconds.value;
  const hours = Math.floor(total / 3600);
  const mins = Math.floor((total % 3600) / 60);
  const secs = total % 60;
  if (hours > 0) {
    return `${String(hours).padStart(2, '0')}:${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
  }
  return `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
});

const formatDate = (d) =>
  new Date(d).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
const formatDateTime = (d) =>
  new Date(d).toLocaleString('id-ID', {
    day: 'numeric',
    month: 'short',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  });

const paymentStatusLabel = (s) =>
  ({
    paid: 'Sudah Dibayar',
    expired: 'Kedaluwarsa',
    failed: 'Gagal / Ditolak',
    refunded: 'Refund',
    pending: 'Menunggu Pembayaran',
  })[s] || 'Menunggu Pembayaran';
const paymentTextClass = (s) =>
  ({ paid: 'text-green-400', expired: 'text-red-400', failed: 'text-red-400' })[s] || 'text-yellow-400';
</script>
