<template>
  <AdminLayout title="Pengiriman">
    <Head title="Admin - Pengiriman" />

    <!-- Toolbar -->
    <div class="report-toolbar mb-4">
      <div>
        <h3 class="report-heading">Pengiriman</h3>
        <p class="report-subtitle">Kelola ekspedisi, nomor resi, berat paket, dan riwayat tracking pesanan.</p>
      </div>
      <div class="report-actions">
        <label for="adm-ship-search" class="sr-only">Cari resi, order, atau customer</label>
        <input
          id="adm-ship-search"
          v-model="search"
          @input="debounceFilter"
          type="text"
          class="inp"
          placeholder="Cari resi, order ID, customer..."
          style="max-width:240px"
        />
        <label for="adm-ship-status" class="sr-only">Filter status pengiriman</label>
        <select id="adm-ship-status" v-model="filterStatus" @change="applyFilter" class="inp" style="max-width:190px">
          <option value="">Semua Status</option>
          <option v-for="st in shipmentStatuses" :key="st.value" :value="st.value">{{ st.label }}</option>
        </select>
        <button
          type="button"
          class="btn-r whitespace-nowrap"
          @click="openCreateModal(ordersReadyToShip[0] || null)"
        >
          <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
          </svg>
          <span>Buat Pengiriman</span>
          <span
            v-if="ordersReadyToShip.length > 0"
            class="ml-0.5 px-1.5 py-0.5 rounded-full text-[10px] font-mono bg-black/25 keep-white"
          >
            {{ ordersReadyToShip.length }}
          </span>
        </button>
      </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Siap Kirim</p>
        <p class="font-display text-2xl sm:text-3xl font-bold mt-1.5 adm-num">{{ stats.ready }}</p>
      </div>
      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Dalam Pengiriman</p>
        <p class="font-display text-2xl sm:text-3xl font-bold mt-1.5 adm-num">{{ stats.shipped }}</p>
      </div>
      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Terkirim</p>
        <p class="font-display text-2xl sm:text-3xl font-bold mt-1.5 adm-num">{{ stats.delivered }}</p>
      </div>
      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Belum Verifikasi</p>
        <p class="font-display text-2xl sm:text-3xl font-bold mt-1.5 adm-num">{{ stats.unpaid }}</p>
      </div>
    </div>

    <!-- Orders Paid & Ready for Shipment Creation -->
    <div v-if="ordersReadyToShip.length > 0" class="card mb-5 border-l-4 border-[#89CFF0]">
      <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
        <div>
          <p class="section-kicker !mb-0">Pesanan Lunas Belum Punya Data Pengiriman ({{ ordersReadyToShip.length }})</p>
          <p class="text-xs text-gray-400 mt-0.5">Buat data pengiriman untuk memproses packing &amp; nomor resi.</p>
        </div>
      </div>
      <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
        <div
          v-for="ord in ordersReadyToShip"
          :key="ord.id"
          class="adm-subcard !p-3.5 flex items-center justify-between gap-3"
        >
          <div class="min-w-0">
            <p class="font-mono text-xs font-bold text-white truncate">{{ ord.order_number }}</p>
            <p class="text-xs text-gray-300 truncate">{{ ord.shipping_name || ord.user?.name }}</p>
            <p class="text-[11px] text-gray-400 truncate">
              {{ ord.shipping_city }} · {{ (ord.shipping_courier || 'jne').toUpperCase() }} ({{ ord.default_weight }}g)
            </p>
          </div>
          <button
            type="button"
            class="btn-r !py-1.5 !px-3 !text-xs shrink-0"
            @click="openCreateModal(ord)"
          >
            Buat Resi
          </button>
        </div>
      </div>
    </div>

    <!-- Table Card -->
    <div class="card overflow-x-auto">
      <div class="flex items-center justify-between gap-2 mb-3 flex-wrap">
        <p class="section-kicker !mb-0">Daftar Pengiriman</p>
        <span class="bdg" :class="biteshipConfigured ? 'bdg-ok' : 'bdg-bl'">
          {{ biteshipConfigured ? (biteshipTestMode ? 'Biteship API Aktif · Mode Test' : 'Biteship API Aktif · Live') : 'Mode Lokal · API Biteship Nonaktif' }}
        </span>
      </div>
      <table class="tbl">
        <thead>
          <tr>
            <th>Order ID</th>
            <th>Customer &amp; Tujuan</th>
            <th>Ekspedisi</th>
            <th>No. Resi</th>
            <th>Ongkir &amp; Berat</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="ship in shipments.data" :key="ship.id">
            <td class="font-mono font-bold text-white whitespace-nowrap">
              <Link
                v-if="ship.order"
                :href="route('admin.orders.show', ship.order.id)"
                class="hover:underline text-[#89CFF0]"
              >
                {{ ship.order.order_number }}
              </Link>
              <span v-else>-</span>
            </td>
            <td>
              <p class="font-semibold text-white truncate max-w-[165px]">{{ ship.order?.shipping_name || ship.order?.user?.name || '-' }}</p>
              <p class="text-xs text-gray-400 truncate max-w-[165px]">
                {{ ship.order?.shipping_city || '-' }}, {{ ship.order?.shipping_province || '' }}
              </p>
            </td>
            <td class="whitespace-nowrap">
              <span class="font-semibold text-white">{{ ship.courier_name || ship.courier_code?.toUpperCase() || 'JNE' }}</span>
              <span v-if="ship.courier_service" class="text-xs text-gray-400 block font-mono">{{ ship.courier_service }}</span>
            </td>
            <td>
              <div class="space-y-1">
                <div class="flex items-center gap-1.5 whitespace-nowrap">
                  <span class="font-mono" :class="ship.tracking_number ? 'text-white font-semibold' : 'text-amber-400'">
                    {{ ship.tracking_number || 'Belum ada' }}
                  </span>
                  <button
                    v-if="ship.tracking_number"
                    type="button"
                    class="btn-i !w-6 !h-6"
                    title="Salin Resi"
                    aria-label="Salin nomor resi"
                    @click="copyText(ship.tracking_number)"
                  >
                    <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                      <rect width="14" height="14" x="8" y="8" rx="2" />
                      <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2" />
                    </svg>
                  </button>
                  <a
                    v-if="ship.tracking_url"
                    :href="ship.tracking_url"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn-i !w-6 !h-6"
                    title="Buka Halaman Lacak Biteship"
                    aria-label="Buka link tracking Biteship"
                  >
                    <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6M15 3h6v6M10 14L21 3" />
                    </svg>
                  </a>
                </div>
                <p v-if="ship.biteship_order_id" class="text-[10px] font-mono text-emerald-400 truncate max-w-[165px]" :title="ship.biteship_order_id">
                  Biteship #{{ ship.biteship_order_id.slice(-8) }}
                </p>
              </div>
            </td>
            <td class="font-mono whitespace-nowrap">
              <span class="font-semibold adm-num block">
                {{ ship.shipping_cost === 0 ? 'GRATIS' : 'Rp ' + formatPrice(ship.shipping_cost) }}
              </span>
              <span class="text-xs text-gray-400">{{ ship.weight || 250 }} g</span>
            </td>
            <td class="whitespace-nowrap">
              <span class="bdg" :class="shipmentStatusBadgeClass(ship.status)">
                {{ shipmentStatusLabel(ship.status) }}
              </span>
            </td>
            <td class="whitespace-nowrap">
              <div class="flex items-center gap-1.5">
                <button
                  type="button"
                  class="btn-i"
                  @click="openModal(ship)"
                  title="Update &amp; Detail Pengiriman"
                  :aria-label="'Update pengiriman ' + (ship.order?.order_number || '')"
                >
                  <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                  </svg>
                </button>
                <button
                  v-if="biteshipConfigured && !ship.biteship_order_id"
                  type="button"
                  class="btn-g !py-1 !px-2 !text-[11px] whitespace-nowrap"
                  :disabled="busyShipmentId === ship.id"
                  title="Booking kurir &amp; resi via Biteship API"
                  @click="bookShipmentWithBiteship(ship)"
                >
                  {{ busyShipmentId === ship.id ? '...' : 'Book' }}
                </button>
                <button
                  v-else-if="biteshipConfigured && (ship.biteship_order_id || ship.tracking_number)"
                  type="button"
                  class="btn-g !py-1 !px-2 !text-[11px] whitespace-nowrap"
                  :disabled="busyShipmentId === ship.id"
                  title="Sinkronkan status tracking dari Biteship API"
                  @click="syncShipmentTracking(ship)"
                >
                  {{ busyShipmentId === ship.id ? '...' : 'Sync' }}
                </button>
              </div>
            </td>
          </tr>
          <tr v-if="!shipments.data || shipments.data.length === 0">
            <td colspan="7" class="py-8 text-center text-gray-400">Belum ada data pengiriman</td>
          </tr>
        </tbody>
      </table>
    </div>

    <AdminPagination v-if="shipments.links?.length > 3" :paginator="shipments" />

    <!-- Create Shipment Modal -->
    <div v-if="showCreateModal" class="modal-overlay open" @click.self="showCreateModal = false">
      <div role="dialog" aria-modal="true" aria-labelledby="admCreateShipTitle" class="modal-box max-w-lg">
        <div class="p-6">
          <div class="flex items-center justify-between mb-3">
            <h3 id="admCreateShipTitle" class="font-display text-lg font-bold uppercase text-white">Buat Pengiriman Baru</h3>
            <button type="button" class="text-gray-400 hover:text-white p-1.5 rounded-lg" aria-label="Tutup modal buat pengiriman" @click="showCreateModal = false">
              <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
          </div>

          <div v-if="ordersReadyToShip.length === 0" class="py-6 text-center space-y-3">
            <p class="text-sm text-gray-300">Semua pesanan yang sudah dibayar/dikonfirmasi telah memiliki data pengiriman.</p>
            <button type="button" class="btn-g justify-center" @click="showCreateModal = false">Tutup</button>
          </div>

          <form v-else @submit.prevent="submitCreate" class="space-y-3">
            <div>
              <label for="create-ship-order" class="lbl">Pilih Pesanan *</label>
              <select id="create-ship-order" v-model="createForm.order_id" @change="onSelectCreateOrder" class="inp" required>
                <option v-for="ord in ordersReadyToShip" :key="ord.id" :value="ord.id">
                  {{ ord.order_number }} — {{ ord.shipping_name || ord.user?.name }} ({{ ord.shipping_city }})
                </option>
              </select>
            </div>

            <div class="grid sm:grid-cols-2 gap-3">
              <div>
                <label for="create-ship-courier" class="lbl">Ekspedisi *</label>
                <select id="create-ship-courier" v-model="createForm.courier_code" class="inp" required>
                  <option v-for="c in courierOptions" :key="c.code" :value="c.code">{{ c.name }}</option>
                </select>
              </div>
              <div>
                <label for="create-ship-service" class="lbl">Layanan</label>
                <input id="create-ship-service" v-model="createForm.courier_service" class="inp" placeholder="REG / EZ / YES" />
              </div>
              <div>
                <label for="create-ship-weight" class="lbl">Berat Paket (gram)</label>
                <input id="create-ship-weight" v-model.number="createForm.weight" type="number" min="1" class="inp" required />
              </div>
              <div>
                <label for="create-ship-cost" class="lbl">Ongkir (Rp)</label>
                <input id="create-ship-cost" v-model.number="createForm.shipping_cost" type="number" min="0" class="inp" required />
              </div>
              <div>
                <label for="create-ship-eta" class="lbl">Estimasi (hari)</label>
                <input id="create-ship-eta" v-model.number="createForm.estimated_days" type="number" min="1" max="60" class="inp" placeholder="cth: 2" />
              </div>
              <div>
                <label for="create-ship-status" class="lbl">Status Awal</label>
                <select id="create-ship-status" v-model="createForm.status" class="inp">
                  <option v-for="st in shipmentStatuses" :key="st.value" :value="st.value">{{ st.label }}</option>
                </select>
              </div>
            </div>

            <div>
              <label for="create-ship-resi" class="lbl">Nomor Resi (Opsional)</label>
              <input id="create-ship-resi" v-model="createForm.tracking_number" class="inp" placeholder="Kosongkan jika belum ada resi" />
            </div>

            <div>
              <label for="create-ship-notes" class="lbl">Catatan</label>
              <input id="create-ship-notes" v-model="createForm.notes" class="inp" placeholder="Catatan packing / pickup kurir" />
            </div>

            <label v-if="biteshipConfigured" class="flex items-center gap-2.5 text-xs text-gray-300 cursor-pointer select-none pt-1">
              <input v-model="createForm.book_with_biteship" type="checkbox" class="rounded border-white/20 bg-transparent text-[#89CFF0]" />
              <span>Langsung booking kurir &amp; generate resi via Biteship API</span>
            </label>

            <div class="flex gap-2 pt-3">
              <button type="submit" class="btn-r flex-1 justify-center" :disabled="createForm.processing">
                {{ createForm.processing ? 'Menyimpan...' : 'Simpan Pengiriman' }}
              </button>
              <button type="button" class="btn-g flex-1 justify-center" @click="showCreateModal = false">Batal</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Update & Tracking Timeline Modal -->
    <div v-if="selectedShipment" class="modal-overlay open" @click.self="selectedShipment = null">
      <div role="dialog" aria-modal="true" aria-labelledby="admShipModalTitle" class="modal-box max-w-xl">
        <div class="p-6 space-y-4">
          <div class="flex items-center justify-between">
            <div>
              <h3 id="admShipModalTitle" class="font-display text-lg font-bold uppercase text-white">Kelola Pengiriman</h3>
              <p class="text-xs text-gray-400 mt-0.5">
                Order <strong class="font-mono text-white">{{ selectedShipment.order?.order_number }}</strong>
                — {{ selectedShipment.order?.shipping_name || selectedShipment.order?.user?.name }}
              </p>
            </div>
            <button type="button" class="text-gray-400 hover:text-white p-1.5 rounded-lg" aria-label="Tutup modal pengiriman" @click="selectedShipment = null">
              <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
          </div>

          <!-- Destination Address Box -->
          <div v-if="selectedShipment.order" class="adm-subcard !p-3.5 text-xs space-y-1">
            <p class="lbl !mb-1">Alamat Tujuan</p>
            <p class="font-semibold text-white">
              {{ selectedShipment.order.shipping_name }} · <span class="font-mono adm-num">{{ selectedShipment.order.shipping_phone }}</span>
            </p>
            <p class="text-gray-300">
              {{ selectedShipment.order.shipping_address }}, {{ selectedShipment.order.shipping_city }}, {{ selectedShipment.order.shipping_province }} {{ selectedShipment.order.shipping_postal_code }}
            </p>
            <div v-if="biteshipConfigured" class="pt-2 mt-2 border-t border-white/10 flex flex-wrap items-center justify-between gap-2">
              <div class="font-mono text-[11px] text-gray-400">
                <span v-if="selectedShipment.biteship_order_id">Biteship Order: <strong class="text-emerald-400">{{ selectedShipment.biteship_order_id }}</strong></span>
                <span v-else>Belum dibooking ke Biteship</span>
              </div>
              <div class="flex items-center gap-2">
                <button
                  v-if="!selectedShipment.biteship_order_id"
                  type="button"
                  class="btn-r !py-1 !px-2.5 !text-[11px]"
                  :disabled="busyShipmentId === selectedShipment.id"
                  @click="bookShipmentWithBiteship(selectedShipment, true)"
                >
                  {{ busyShipmentId === selectedShipment.id ? 'Memproses...' : 'Booking ke Biteship' }}
                </button>
                <button
                  v-else
                  type="button"
                  class="btn-g !py-1 !px-2.5 !text-[11px]"
                  :disabled="busyShipmentId === selectedShipment.id"
                  @click="syncShipmentTracking(selectedShipment)"
                >
                  {{ busyShipmentId === selectedShipment.id ? 'Menyinkronkan...' : 'Sync Status Biteship' }}
                </button>
                <a
                  v-if="selectedShipment.tracking_url"
                  :href="selectedShipment.tracking_url"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="btn-g !py-1 !px-2.5 !text-[11px]"
                >
                  Link Lacak
                </a>
              </div>
            </div>
          </div>

          <form @submit.prevent="saveShipment" class="space-y-3">
            <div class="grid sm:grid-cols-2 gap-3">
              <div>
                <label for="ship-courier" class="lbl">Ekspedisi</label>
                <select id="ship-courier" v-model="form.courier_code" class="inp">
                  <option v-for="c in courierOptions" :key="c.code" :value="c.code">{{ c.name }}</option>
                </select>
              </div>
              <div>
                <label for="ship-service" class="lbl">Layanan</label>
                <input id="ship-service" v-model="form.courier_service" class="inp" placeholder="REG / EZ / YES" />
              </div>
              <div>
                <label for="ship-weight" class="lbl">Berat (gram)</label>
                <input id="ship-weight" v-model.number="form.weight" type="number" min="1" class="inp" />
              </div>
              <div>
                <label for="ship-eta" class="lbl">Estimasi (hari)</label>
                <input id="ship-eta" v-model.number="form.estimated_days" type="number" min="1" max="60" class="inp" placeholder="cth: 2" />
              </div>
            </div>

            <div>
              <label for="ship-resi" class="lbl">No. Resi</label>
              <input id="ship-resi" v-model="form.tracking_number" class="inp" placeholder="Masukkan nomor resi pengiriman" />
            </div>

            <div class="grid sm:grid-cols-2 gap-3">
              <div>
                <label for="ship-status" class="lbl">Status Pengiriman</label>
                <select id="ship-status" v-model="form.status" class="inp">
                  <option v-for="st in shipmentStatuses" :key="st.value" :value="st.value">{{ st.label }}</option>
                </select>
              </div>
              <div>
                <label for="ship-location" class="lbl">Lokasi Checkpoint (Opsional)</label>
                <input id="ship-location" v-model="form.history_location" class="inp" placeholder="cth: Hub Jakarta Selatan" />
              </div>
            </div>

            <div>
              <label for="ship-history-note" class="lbl">Catatan Update Timeline (Opsional)</label>
              <input id="ship-history-note" v-model="form.history_note" class="inp" placeholder="cth: Paket sedang menuju kota tujuan" />
            </div>

            <div>
              <label for="ship-notes" class="lbl">Catatan Internal</label>
              <input id="ship-notes" v-model="form.notes" class="inp" placeholder="Catatan tambahan pengiriman" />
            </div>

            <div class="flex gap-2 pt-2">
              <button type="submit" class="btn-r flex-1 justify-center" :disabled="form.processing">
                {{ form.processing ? 'Menyimpan...' : 'Simpan Perubahan' }}
              </button>
              <button type="button" class="btn-g flex-1 justify-center" @click="selectedShipment = null">
                Batal
              </button>
            </div>
          </form>

          <!-- Tracking History Log -->
          <div v-if="selectedShipment.tracking_history?.length" class="pt-3 border-t border-white/10">
            <p class="lbl mb-2">Riwayat Timeline Pengiriman</p>
            <div class="space-y-2 max-h-44 overflow-y-auto pr-1">
              <div
                v-for="(log, idx) in [...selectedShipment.tracking_history].reverse()"
                :key="idx"
                class="adm-subcard !p-2.5 flex items-start justify-between gap-3 text-xs"
              >
                <div>
                  <span class="bdg !text-[10px] mr-1.5" :class="shipmentStatusBadgeClass(log.status)">
                    {{ log.label || shipmentStatusLabel(log.status) }}
                  </span>
                  <span v-if="log.location" class="text-gray-400 font-mono text-[11px]">{{ log.location }}</span>
                  <p class="text-gray-200 mt-1">{{ log.note }}</p>
                </div>
                <span class="font-mono text-[10px] text-gray-400 whitespace-nowrap shrink-0">
                  {{ formatShipmentTimestamp(log.updated_at) }}
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import AdminPagination from '@/Components/AdminPagination.vue';
import { useEscapeKey } from '@/composables/useEscapeKey';
import {
  SHIPMENT_STATUSES,
  shipmentStatusBadgeClass,
  shipmentStatusLabel,
  formatShipmentTimestamp,
} from '@/utils/shipmentStatus';

const props = defineProps({
  shipments: Object,
  stats: Object,
  ordersReadyToShip: {
    type: Array,
    default: () => [],
  },
  courierOptions: {
    type: Array,
    default: () => [],
  },
  biteshipConfigured: Boolean,
  biteshipTestMode: Boolean,
  filters: {
    type: Object,
    default: () => ({}),
  },
});

const shipmentStatuses = SHIPMENT_STATUSES;
const busyShipmentId = ref(null);
const search = ref(props.filters?.search || '');
const filterStatus = ref(props.filters?.status || '');
let filterTimer = null;

const applyFilter = () => {
  router.get(route('admin.shipping.index'), {
    search: search.value || undefined,
    status: filterStatus.value || undefined,
  }, { preserveState: true, replace: true });
};

const debounceFilter = () => {
  clearTimeout(filterTimer);
  filterTimer = setTimeout(applyFilter, 300);
};

const formatPrice = (p) => new Intl.NumberFormat('id-ID').format(p || 0);

const copyText = (val) => {
  if (!val) return;
  navigator.clipboard?.writeText(val);
};

const selectedShipment = ref(null);
const showCreateModal = ref(false);

useEscapeKey(() => !!selectedShipment.value, () => { selectedShipment.value = null; });
useEscapeKey(() => showCreateModal.value, () => { showCreateModal.value = false; });

const form = useForm({
  courier_code: 'jne',
  courier_service: 'REG',
  tracking_number: '',
  weight: 250,
  estimated_days: '',
  status: 'pending',
  notes: '',
  history_note: '',
  history_location: '',
});

const createForm = useForm({
  order_id: '',
  courier_code: 'jne',
  courier_service: 'REG',
  weight: 250,
  shipping_cost: 0,
  estimated_days: '',
  tracking_number: '',
  status: 'pending',
  notes: '',
  book_with_biteship: false,
});

const applyOrderDefaults = (ord) => {
  if (!ord) return;
  createForm.order_id = ord.id;
  createForm.courier_code = ord.shipping_courier || 'jne';
  createForm.courier_service = ord.shipping_service || 'REG';
  createForm.weight = ord.default_weight || 250;
  createForm.shipping_cost = ord.shipping_cost ?? 0;
  createForm.estimated_days = '';
  createForm.tracking_number = '';
  createForm.status = 'pending';
  createForm.notes = '';
  createForm.book_with_biteship = false;
};

const openCreateModal = (ord = null) => {
  if (ord) {
    applyOrderDefaults(ord);
  }
  showCreateModal.value = true;
};

const onSelectCreateOrder = () => {
  const ord = props.ordersReadyToShip.find((o) => o.id === createForm.order_id);
  applyOrderDefaults(ord);
};

const submitCreate = () => {
  createForm.post(route('admin.shipping.store'), {
    preserveScroll: true,
    onSuccess: () => {
      showCreateModal.value = false;
    },
  });
};

const openModal = (ship) => {
  selectedShipment.value = ship;
  form.courier_code = ship.courier_code || 'jne';
  form.courier_service = ship.courier_service || 'REG';
  form.tracking_number = ship.tracking_number || '';
  form.weight = ship.weight || 250;
  form.estimated_days = ship.estimated_days || '';
  form.status = ship.status || 'pending';
  form.notes = ship.notes || '';
  form.history_note = '';
  form.history_location = '';
};

const saveShipment = () => {
  form.patch(route('admin.shipping.update', selectedShipment.value.id), {
    preserveScroll: true,
    onSuccess: () => { selectedShipment.value = null; },
  });
};

const bookShipmentWithBiteship = (ship, fromModal = false) => {
  busyShipmentId.value = ship.id;
  const payload = fromModal
    ? {
        courier_code: form.courier_code,
        courier_service: form.courier_service,
        weight: form.weight,
        notes: form.notes,
      }
    : {};

  router.post(route('admin.shipping.book-biteship', ship.id), payload, {
    preserveScroll: true,
    onFinish: () => { busyShipmentId.value = null; },
    onSuccess: () => {
      if (selectedShipment.value?.id === ship.id) {
        selectedShipment.value = null;
      }
    },
  });
};

const syncShipmentTracking = (ship) => {
  busyShipmentId.value = ship.id;
  router.post(route('admin.shipping.sync-biteship', ship.id), {}, {
    preserveScroll: true,
    onFinish: () => { busyShipmentId.value = null; },
    onSuccess: () => {
      if (selectedShipment.value?.id === ship.id) {
        selectedShipment.value = null;
      }
    },
  });
};
</script>
