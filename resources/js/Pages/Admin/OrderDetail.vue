<template>
  <AdminLayout title="Rincian Pesanan">
    <Head :title="'Rincian Pesanan ' + order.order_number" />
    <Link
      :href="route('admin.orders.index')"
      class="text-sm font-medium adm-num hover:underline mb-4 inline-flex items-center gap-1.5"
    >
      <ArrowLeftIcon aria-hidden="true" class="w-4 h-4" />
      Kembali ke Daftar Pesanan
    </Link>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <div class="lg:col-span-2 space-y-6">
        <div class="card">
          <div class="flex items-start justify-between gap-4 flex-wrap">
            <div>
              <div class="flex items-center gap-3 flex-wrap">
                <h2 class="text-2xl font-bold font-display text-white">{{ order.order_number }}</h2>
                <span class="bdg" :class="orderStatusBadgeClass(order.status)">{{ order.status }}</span>
              </div>
              <p class="text-sm text-gray-400 mt-1.5">{{ formatDate(order.created_at) }}</p>
            </div>
          </div>

          <div v-if="allowedStatuses.length" class="mt-4 pt-4 border-t border-white/10 flex flex-wrap items-center justify-between gap-3">
            <label
              for="orderStatusSelect"
              class="text-xs font-bold uppercase tracking-wider text-gray-400 whitespace-nowrap"
            >
              Update Status
            </label>
            <div class="flex items-center gap-2.5">
              <select
                id="orderStatusSelect"
                v-model="selectedStatus"
                class="inp adm-select-compact"
              >
                <option :value="order.status">{{ order.status }}</option>
                <option v-for="s in allowedStatuses" :key="s" :value="s">{{ s }}</option>
              </select>
              <button
                type="button"
                class="btn-r adm-update-btn shrink-0 whitespace-nowrap inline-flex items-center gap-1.5"
                @click="updateStatus"
                :disabled="updating || selectedStatus === order.status"
              >
                <CheckCircleIcon aria-hidden="true" class="w-4 h-4" />
                <span>{{ updating ? 'Menyimpan...' : 'Update Status' }}</span>
              </button>
            </div>
          </div>
          <p v-if="order.status === 'pending' && order.payment?.status === 'pending'" class="mt-3 text-sm text-gray-400">
            Pesanan dikonfirmasi setelah pembayaran terverifikasi.
            <Link :href="route('admin.payments.index', { status: 'pending' })" class="underline">Lihat pembayaran</Link>
          </p>
        </div>

        <div class="card">
          <AdminSectionHeading
            :title="'Produk (' + (order.items?.length || 0) + ')'"
            :icon="CubeIcon"
            tone="bl"
            class="mb-4"
          />
          <div class="space-y-3">
            <div
              v-for="item in order.items"
              :key="item.id"
              class="flex items-center gap-4 py-3 border-b border-white/5 last:border-0"
            >
              <img
                :src="itemImage(item)"
                :alt="item.product_name || 'Produk'"
                class="w-14 h-14 rounded-lg object-cover border border-white/10"
              />
              <div class="flex-1">
                <p class="text-base font-semibold text-white">{{ item.product_name }}</p>
                <p class="text-sm text-gray-400"><span class="font-mono adm-num">{{ item.quantity }}x</span> @ <span class="font-mono adm-num">Rp {{ formatPrice(item.price) }}</span></p>
              </div>
              <span class="text-base font-bold font-mono adm-num">Rp {{ formatPrice(item.subtotal) }}</span>
            </div>
          </div>
        </div>

        <div class="card">
          <AdminSectionHeading title="Alamat Pengiriman" :icon="MapPinIcon" tone="pk" class="mb-4" />
          <div class="text-sm sm:text-base text-gray-300 space-y-1.5">
            <p class="font-semibold text-white">{{ order.shipping_name }}</p>
            <p class="font-mono adm-num">{{ order.shipping_phone }}</p>
            <p>{{ order.shipping_address }}</p>
            <p>{{ order.shipping_city }}, {{ order.shipping_province }} <span class="font-mono adm-num">{{ order.shipping_postal_code }}</span></p>
            <p class="mt-2 font-medium adm-num">{{ order.shipping_courier?.toUpperCase() }} — {{ order.shipping_service }}</p>
          </div>
        </div>
      </div>

      <div class="space-y-6">
        <div class="card">
          <AdminSectionHeading title="Customer" :icon="UserIcon" tone="bl" class="mb-4" />
          <div class="flex items-center gap-3">
            <div
              class="w-11 h-11 rounded-full bg-gradient-to-r from-[#89CFF0] to-[#FF85A1] text-[#060d17] keep-dark-text flex items-center justify-center text-base font-bold shrink-0 shadow"
            >
              {{ order.user?.name?.charAt(0)?.toUpperCase() }}
            </div>
            <div>
              <p class="text-base font-semibold text-white">{{ order.user?.name }}</p>
              <p class="text-sm text-gray-400">{{ order.user?.email }}</p>
            </div>
          </div>
        </div>

        <div class="card">
          <AdminSectionHeading title="Pembayaran" :icon="CreditCardIcon" tone="ok" class="mb-4" />
          <div class="text-sm sm:text-base space-y-2.5">
            <div class="flex justify-between">
              <span class="text-gray-400">Subtotal</span><span class="font-mono font-semibold adm-num">Rp {{ formatPrice(order.subtotal) }}</span>
            </div>
            <div
              v-if="order.discount_amount"
              class="flex justify-between"
            >
              <span class="text-gray-400">Diskon</span><span class="font-mono font-semibold adm-num">-Rp {{ formatPrice(order.discount_amount) }}</span>
            </div>
            <div class="flex justify-between">
              <span class="text-gray-400">Ongkir</span><span class="font-mono font-semibold adm-num">Rp {{ formatPrice(order.shipping_cost) }}</span>
            </div>
            <div class="flex justify-between pt-3 border-t border-white/10 font-bold text-lg">
              <span class="text-white">Total</span><span class="font-mono adm-num">Rp {{ formatPrice(order.total) }}</span>
            </div>
          </div>
          <div class="mt-4 pt-3 border-t border-white/10 space-y-1">
            <p class="text-sm text-gray-400">Metode: <span class="text-white font-medium">{{ paymentMethodLabel(order.payment?.payment_method) }}</span></p>
            <p class="text-sm flex items-center gap-2">
              <span class="text-gray-400">Status:</span>
              <span
                class="bdg"
                :class="order.payment?.status === 'paid' ? 'bdg-ok' : (['failed', 'expired'].includes(order.payment?.status) ? 'bdg-er' : 'bdg-wa')"
              >
                {{ order.payment?.status || 'pending' }}
              </span>
            </p>
          </div>
        </div>

        <div class="card">
          <div class="flex items-center justify-between gap-2 mb-4">
            <AdminSectionHeading title="Pengiriman" :icon="TruckIcon" tone="in" />
            <button
              v-if="canManageShipment && order.shipment"
              type="button"
              class="btn-g !py-1 !px-2.5 !text-xs inline-flex items-center gap-1 shrink-0"
              @click="openShipmentModal"
            >
              <PencilSquareIcon aria-hidden="true" class="w-3.5 h-3.5" />
              <span>Kelola</span>
            </button>
            <button
              v-else-if="canManageShipment"
              type="button"
              class="btn-r !py-1 !px-2.5 !text-xs inline-flex items-center gap-1 shrink-0"
              @click="openShipmentModal"
            >
              <PlusIcon aria-hidden="true" class="w-3.5 h-3.5" />
              <span>Buat Pengiriman</span>
            </button>
          </div>

          <div v-if="order.shipment" class="text-sm space-y-2">
            <p class="text-white font-semibold">
              {{ order.shipment.courier_name || order.shipment.courier_code?.toUpperCase() }}
              <span class="font-mono text-xs text-gray-400">({{ order.shipment.courier_service || 'REG' }})</span>
            </p>
            <p class="text-gray-400">
              Resi:
              <span
                class="font-mono font-semibold"
                :class="order.shipment.tracking_number ? 'text-white' : 'text-amber-400'"
              >
                {{ order.shipment.tracking_number || 'Belum ada' }}
              </span>
            </p>
            <p v-if="order.shipment.biteship_order_id" class="text-xs text-gray-400 font-mono">
              Biteship ID: <span class="text-emerald-400">{{ order.shipment.biteship_order_id }}</span>
            </p>
            <p class="text-gray-400">
              Berat: <span class="text-white font-mono adm-num">{{ order.shipment.weight || defaultWeight }} g</span>
              <span v-if="order.shipment.estimated_days" class="ml-2">
                · Est. <span class="text-white font-mono adm-num">{{ order.shipment.estimated_days }}</span> hari
              </span>
            </p>
            <p class="text-gray-400 flex items-center gap-2">
              <span>Status:</span>
              <span class="bdg" :class="shipmentStatusBadgeClass(order.shipment.status)">
                {{ shipmentStatusLabel(order.shipment.status) }}
              </span>
            </p>
            <p v-if="order.shipment.notes" class="text-xs text-gray-400">
              Catatan: <span class="text-gray-300">{{ order.shipment.notes }}</span>
            </p>

            <div v-if="biteshipConfigured" class="pt-2 flex flex-wrap items-center gap-2">
              <button
                v-if="canManageShipment && !order.shipment.biteship_order_id"
                type="button"
                class="btn-r !py-1 !px-2.5 !text-xs inline-flex items-center gap-1"
                :disabled="biteshipBusy"
                @click="bookOrderWithBiteship"
              >
                <TruckIcon aria-hidden="true" class="w-3.5 h-3.5" />
                <span>{{ biteshipBusy ? 'Memproses...' : 'Booking ke Biteship' }}</span>
              </button>
              <button
                v-else-if="order.shipment.biteship_tracking_id || order.shipment.biteship_order_id || (order.shipment.tracking_number && order.shipment.courier_code)"
                type="button"
                class="btn-g !py-1 !px-2.5 !text-xs inline-flex items-center gap-1"
                :disabled="biteshipBusy"
                @click="syncOrderTrackingBiteship"
              >
                <ArrowPathIcon aria-hidden="true" class="w-3.5 h-3.5" />
                <span>{{ biteshipBusy ? 'Menyinkronkan...' : 'Sync Status Biteship' }}</span>
              </button>
              <a
                v-if="order.shipment.tracking_url"
                :href="order.shipment.tracking_url"
                target="_blank"
                rel="noopener noreferrer"
                class="btn-g !py-1 !px-2.5 !text-xs inline-flex items-center gap-1"
              >
                <ArrowTopRightOnSquareIcon aria-hidden="true" class="w-3.5 h-3.5" />
                <span>Link Tracking</span>
              </a>
            </div>

            <div
              v-if="order.shipment.tracking_history?.length"
              class="pt-3 mt-2 border-t border-white/10 space-y-1.5"
            >
              <p class="lbl !mb-1">Timeline Terbaru</p>
              <div
                v-for="(log, idx) in [...order.shipment.tracking_history].reverse().slice(0, 3)"
                :key="idx"
                class="text-xs text-gray-300"
              >
                <span class="font-semibold text-white">{{ log.label || shipmentStatusLabel(log.status) }}</span>
                <span class="text-gray-400"> — {{ log.note }}</span>
              </div>
            </div>
          </div>
          <p v-else-if="canManageShipment" class="text-sm text-gray-400">Belum ada data pengiriman. Klik “Buat Pengiriman” untuk membuat resi.</p>
          <p v-else-if="['cancelled', 'refunded'].includes(order.status)" class="text-sm text-gray-400">Pesanan ini sudah ditutup.</p>
          <p v-else class="text-sm text-gray-400">Menunggu konfirmasi pembayaran sebelum pengiriman dibuat.</p>
        </div>

        <div v-if="order.notes" class="card">
          <AdminSectionHeading title="Catatan" :icon="DocumentTextIcon" tone="wa" class="mb-3" />
          <p class="text-sm text-gray-300">{{ order.notes }}</p>
        </div>
      </div>
    </div>

    <div v-if="showShipmentModal" class="modal-overlay open" @click.self="showShipmentModal = false">
      <div
        role="dialog"
        aria-modal="true"
        aria-labelledby="ordDetailShipModalTitle"
        class="modal-box max-w-md"
      >
        <div class="p-6">
          <div class="flex items-center justify-between mb-3">
            <h3 id="ordDetailShipModalTitle" class="font-display text-lg font-bold uppercase text-white">
              {{ order.shipment ? 'Kelola Pengiriman' : 'Buat Pengiriman' }}
            </h3>
            <button
              type="button"
              class="text-gray-400 hover:text-white p-1.5 rounded-lg"
              aria-label="Tutup modal pengiriman"
              @click="showShipmentModal = false"
            >
              <XMarkIcon aria-hidden="true" class="w-4 h-4" />
            </button>
          </div>
          <p class="text-xs text-gray-400 mb-4">
            Order <strong class="font-mono text-white">{{ order.order_number }}</strong> — {{ order.shipping_city }}, {{ order.shipping_province }}
          </p>

          <form @submit.prevent="submitShipment" class="space-y-3">
            <div class="grid grid-cols-2 gap-3">
              <div>
                <label for="od-ship-courier" class="lbl">Ekspedisi</label>
                <select id="od-ship-courier" v-model="shipmentForm.courier_code" class="inp">
                  <option v-for="c in courierOptions" :key="c.code" :value="c.code">{{ c.name }}</option>
                </select>
              </div>
              <div>
                <label for="od-ship-service" class="lbl">Layanan</label>
                <input
                  id="od-ship-service"
                  v-model="shipmentForm.courier_service"
                  class="inp"
                  placeholder="REG / EZ / YES"
                />
              </div>
              <div>
                <label for="od-ship-weight" class="lbl">Berat (gram)</label>
                <input
                  id="od-ship-weight"
                  v-model.number="shipmentForm.weight"
                  type="number"
                  min="1"
                  class="inp"
                />
              </div>
              <div>
                <label for="od-ship-eta" class="lbl">Estimasi (hari)</label>
                <input
                  id="od-ship-eta"
                  v-model.number="shipmentForm.estimated_days"
                  type="number"
                  min="1"
                  max="60"
                  class="inp"
                  placeholder="cth: 2"
                />
              </div>
            </div>

            <div>
              <label for="od-ship-resi" class="lbl">No. Resi</label>
              <input
                id="od-ship-resi"
                v-model="shipmentForm.tracking_number"
                class="inp"
                placeholder="Masukkan nomor resi pengiriman"
              />
            </div>

            <div>
              <label for="od-ship-status" class="lbl">Status Pengiriman</label>
              <select id="od-ship-status" v-model="shipmentForm.status" class="inp">
                <option v-for="st in shipmentStatuses" :key="st.value" :value="st.value">{{ st.label }}</option>
              </select>
            </div>

            <div>
              <label for="od-ship-note" class="lbl">Catatan</label>
              <input
                id="od-ship-note"
                v-model="shipmentForm.notes"
                class="inp"
                placeholder="Catatan pengiriman (opsional)"
              />
            </div>

            <label
              v-if="!order.shipment && biteshipConfigured"
              class="flex items-center gap-2.5 text-xs text-gray-300 cursor-pointer select-none pt-1"
            >
              <input
                v-model="shipmentForm.book_with_biteship"
                type="checkbox"
                class="rounded border-white/20 bg-transparent text-[#89CFF0]"
              />
              <span>Langsung booking kurir &amp; resi via Biteship API</span>
            </label>

            <div class="flex gap-2 pt-3">
              <button type="submit" class="btn-r flex-1 justify-center" :disabled="shipmentForm.processing">
                {{ shipmentForm.processing ? 'Menyimpan...' : 'Simpan Pengiriman' }}
              </button>
              <button type="button" class="btn-g flex-1 justify-center" @click="showShipmentModal = false">Batal</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, watch } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import AdminSectionHeading from '@/Components/AdminSectionHeading.vue';
import {
  ArrowLeftIcon,
  ArrowPathIcon,
  ArrowTopRightOnSquareIcon,
  CheckCircleIcon,
  CreditCardIcon,
  CubeIcon,
  DocumentTextIcon,
  MapPinIcon,
  PencilSquareIcon,
  PlusIcon,
  TruckIcon,
  UserIcon,
  XMarkIcon,
} from '@heroicons/vue/24/outline';
import { orderStatusBadgeClass } from '@/utils/orderStatus';
import { paymentMethodLabel } from '@/utils/paymentMethod';
import { useEscapeKey } from '@/composables/useEscapeKey';
import { SHIPMENT_STATUSES, shipmentStatusBadgeClass, shipmentStatusLabel } from '@/utils/shipmentStatus';
import { formatPrice } from '@/utils/format';

const props = defineProps({
  order: Object,
  allowedStatuses: {
    type: Array,
    default: () => [],
  },
  canManageShipment: Boolean,
  courierOptions: {
    type: Array,
    default: () => [],
  },
  defaultWeight: {
    type: Number,
    default: 250,
  },
  biteshipConfigured: Boolean,
  biteshipTestMode: Boolean,
});

const shipmentStatuses = SHIPMENT_STATUSES;
const selectedStatus = ref(props.order.status);
const updating = ref(false);
const showShipmentModal = ref(false);
const biteshipBusy = ref(false);

useEscapeKey(
  () => showShipmentModal.value,
  () => {
    showShipmentModal.value = false;
  },
);

const shipmentForm = useForm({
  order_id: props.order.id,
  courier_code: props.order.shipping_courier || 'jne',
  courier_service: props.order.shipping_service || 'REG',
  tracking_number: '',
  weight: props.defaultWeight || 250,
  estimated_days: '',
  status: 'pending',
  notes: '',
  book_with_biteship: false,
});

const openShipmentModal = () => {
  const s = props.order.shipment;
  shipmentForm.order_id = props.order.id;
  shipmentForm.courier_code = s?.courier_code || props.order.shipping_courier || 'jne';
  shipmentForm.courier_service = s?.courier_service || props.order.shipping_service || 'REG';
  shipmentForm.tracking_number = s?.tracking_number || '';
  shipmentForm.weight = s?.weight || props.defaultWeight || 250;
  shipmentForm.estimated_days = s?.estimated_days || '';
  shipmentForm.status = s?.status || 'pending';
  shipmentForm.notes = s?.notes || '';
  shipmentForm.book_with_biteship = false;
  showShipmentModal.value = true;
};

const submitShipment = () => {
  if (props.order.shipment) {
    shipmentForm.patch(route('admin.shipping.update', props.order.shipment.id), {
      preserveScroll: true,
      onSuccess: () => {
        showShipmentModal.value = false;
      },
    });
  } else {
    shipmentForm.post(route('admin.shipping.store'), {
      preserveScroll: true,
      onSuccess: () => {
        showShipmentModal.value = false;
      },
    });
  }
};

watch(
  () => props.order.status,
  (val) => {
    selectedStatus.value = val;
  },
);

const formatDate = (d) =>
  new Date(d).toLocaleDateString('id-ID', {
    day: 'numeric',
    month: 'long',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  });
const itemImage = (item) => {
  if (item.product?.images) {
    const imgs =
      typeof item.product.images === 'string' ? JSON.parse(item.product.images) : item.product.images;
    if (Array.isArray(imgs) && imgs.length > 0) return '/' + imgs[0];
  }
  if (item.product?.thumbnail) {
    return item.product.thumbnail.startsWith('http') ? item.product.thumbnail : '/' + item.product.thumbnail;
  }
  return 'https://placehold.co/60x60/13243f/89CFF0?text=Item';
};

const updateStatus = () => {
  if (updating.value || !props.allowedStatuses.includes(selectedStatus.value)) return;
  updating.value = true;
  router.patch(
    route('admin.orders.status', props.order.id),
    {
      status: selectedStatus.value,
      expected_status: props.order.status,
    },
    {
      preserveScroll: true,
      onFinish: () => {
        updating.value = false;
      },
    },
  );
};

const bookOrderWithBiteship = () => {
  if (!props.order.shipment || biteshipBusy.value) return;
  biteshipBusy.value = true;
  router.post(
    route('admin.shipping.book-biteship', props.order.shipment.id),
    {},
    {
      preserveScroll: true,
      onFinish: () => {
        biteshipBusy.value = false;
      },
    },
  );
};

const syncOrderTrackingBiteship = () => {
  if (!props.order.shipment || biteshipBusy.value) return;
  biteshipBusy.value = true;
  router.post(
    route('admin.shipping.sync-biteship', props.order.shipment.id),
    {},
    {
      preserveScroll: true,
      onFinish: () => {
        biteshipBusy.value = false;
      },
    },
  );
};
</script>
