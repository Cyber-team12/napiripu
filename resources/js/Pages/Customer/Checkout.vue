<template>
  <CustomerLayout>
    <Head title="Checkout" />
    <section class="py-8 px-4">
      <div class="max-w-5xl mx-auto">
        <h1 class="text-2xl sm:text-3xl font-bold font-display text-white mb-6">Checkout</h1>

        <div
          v-if="$page.props.flash?.error"
          role="alert"
          class="mb-6 rounded-xl border border-red-500/40 bg-red-500/15 px-4 py-3 text-sm text-red-300"
        >
          {{ $page.props.flash.error }}
        </div>

        <form @submit.prevent="submitOrder" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
          <div class="lg:col-span-2 space-y-6">
            <div class="glass rounded-2xl p-6">
              <h2 class="text-lg font-semibold text-white mb-4 flex items-center gap-2">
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
                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"
                  />
                </svg>
                Alamat Pengiriman
              </h2>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div v-if="biteshipConfigured" class="md:col-span-2 relative">
                  <label for="checkout-area-search" class="text-sm text-gray-400 mb-1 block">
                    Cari Kecamatan / Kode Pos (Otomatis Biteship)
                  </label>
                  <input
                    id="checkout-area-search"
                    v-model="areaQuery"
                    @input="onAreaSearchInput"
                    :disabled="retrySeconds > 0"
                    type="text"
                    autocomplete="off"
                    class="form-input"
                    placeholder="Ketik kecamatan / kota / kode pos (cth: Bandung, Kemang, 12310)"
                  />
                  <p v-if="retrySeconds" class="text-xs text-amber-300 mt-1">
                    Pencarian area dan cek ongkir tersedia lagi dalam {{ retrySeconds }} detik.
                  </p>
                  <p v-else-if="areaError" role="alert" class="text-xs text-red-400 mt-1">{{ areaError }}</p>
                  <div
                    v-if="areaSuggestions.length > 0"
                    class="mt-1.5 rounded-xl border border-[#89CFF0]/30 bg-[#0d1a2d] shadow-xl max-h-52 overflow-y-auto divide-y divide-white/10"
                  >
                    <button
                      v-for="area in areaSuggestions"
                      :key="area.id"
                      type="button"
                      @click="selectAreaSuggestion(area)"
                      class="w-full text-left px-3.5 py-2.5 text-xs hover:bg-[#89CFF0]/15 transition flex items-center justify-between gap-2"
                    >
                      <span class="text-white keep-white font-medium">{{ area.name }}</span>
                      <span class="font-mono text-[#89CFF0] shrink-0">{{ area.postal_code }}</span>
                    </button>
                  </div>
                </div>
                <div>
                  <label for="checkout-name" class="text-sm text-gray-400 mb-1 block">Nama Penerima</label>
                  <input
                    id="checkout-name"
                    v-model="form.shipping_name"
                    type="text"
                    class="form-input"
                    :class="{ '!border-red-500': form.errors.shipping_name }"
                    required
                  />
                  <p v-if="form.errors.shipping_name" class="text-xs text-red-400 mt-1">
                    {{ form.errors.shipping_name }}
                  </p>
                </div>
                <div>
                  <label for="checkout-phone" class="text-sm text-gray-400 mb-1 block">No. Telepon</label>
                  <input
                    id="checkout-phone"
                    v-model="form.shipping_phone"
                    type="tel"
                    class="form-input"
                    :class="{ '!border-red-500': form.errors.shipping_phone }"
                    required
                  />
                  <p v-if="form.errors.shipping_phone" class="text-xs text-red-400 mt-1">
                    {{ form.errors.shipping_phone }}
                  </p>
                </div>
                <div class="md:col-span-2">
                  <label for="checkout-address" class="text-sm text-gray-400 mb-1 block">Alamat Lengkap</label>
                  <textarea
                    id="checkout-address"
                    v-model="form.shipping_address"
                    class="form-input"
                    :class="{ '!border-red-500': form.errors.shipping_address }"
                    rows="3"
                    required
                  ></textarea>
                  <p
                    v-if="form.errors.shipping_address"
                    class="text-xs text-red-400 mt-1"
                  >
                    {{ form.errors.shipping_address }}
                  </p>
                </div>
                <div>
                  <label for="checkout-city" class="text-sm text-gray-400 mb-1 block">Kota</label>
                  <input
                    id="checkout-city"
                    v-model="form.shipping_city"
                    @input="onRegionInput"
                    type="text"
                    class="form-input"
                    :class="{ '!border-red-500': form.errors.shipping_city }"
                    required
                  />
                  <p v-if="form.errors.shipping_city" class="text-xs text-red-400 mt-1">
                    {{ form.errors.shipping_city }}
                  </p>
                </div>
                <div>
                  <label for="checkout-province" class="text-sm text-gray-400 mb-1 block">Provinsi</label>
                  <input
                    id="checkout-province"
                    v-model="form.shipping_province"
                    @input="onRegionInput"
                    type="text"
                    class="form-input"
                    :class="{ '!border-red-500': form.errors.shipping_province }"
                    required
                  />
                  <p
                    v-if="form.errors.shipping_province"
                    class="text-xs text-red-400 mt-1"
                  >
                    {{ form.errors.shipping_province }}
                  </p>
                </div>
                <div>
                  <label for="checkout-postal" class="text-sm text-gray-400 mb-1 block">Kode Pos</label>
                  <input
                    id="checkout-postal"
                    v-model="form.shipping_postal_code"
                    @input="onPostalInput"
                    type="text"
                    class="form-input"
                    :class="{ '!border-red-500': form.errors.shipping_postal_code }"
                    placeholder="cth: 40115"
                    required
                  />
                  <p
                    v-if="form.errors.shipping_postal_code"
                    class="text-xs text-red-400 mt-1"
                  >
                    {{ form.errors.shipping_postal_code }}
                  </p>
                </div>
              </div>
            </div>

            <div class="glass rounded-2xl p-6">
              <div class="flex items-center justify-between gap-2 mb-4 flex-wrap">
                <h2 class="text-lg font-semibold text-white flex items-center gap-2">
                  <svg
                    aria-hidden="true"
                    class="w-5 h-5"
                    style="color:var(--accent-bl);"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewBox="0 0 24 24"
                  >
                    <path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2" /><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/>
                  </svg>
                  Pilih Kurir
                </h2>
                <div class="flex items-center gap-2 flex-wrap">
                  <span
                    class="text-xs px-2.5 py-1 rounded-full font-mono font-semibold"
                    style="background:rgba(137,207,240,.14);color:var(--accent-bl);"
                  >
                    Estimasi Berat: {{ totalWeight }} g
                  </span>
                  <button
                    v-if="biteshipConfigured"
                    type="button"
                    @click="fetchShippingRates"
                    :disabled="loadingRates || retrySeconds > 0"
                    class="text-xs px-3 py-1 rounded-full font-semibold border border-[#89CFF0]/40 hover:bg-[#89CFF0]/15 transition disabled:opacity-50"
                    style="color:var(--accent-bl);"
                  >
                    <template v-if="retrySeconds">Coba lagi dalam {{ retrySeconds }} detik</template>
                    <template v-else>{{ loadingRates ? 'Cek Ongkir...' : 'Cek Ongkir Biteship' }}</template>
                  </button>
                </div>
              </div>

              <div
                v-if="ratesStatusMessage"
                class="mb-3 text-xs px-3 py-2 rounded-lg border border-white/10 bg-white/5 text-gray-300"
              >
                {{ ratesStatusMessage }}
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                <button
                  v-for="option in courierOptions"
                  :key="option.key"
                  type="button"
                  @click="selectCourierOption(option)"
                  class="p-3.5 rounded-xl border text-left transition-all hover:scale-[1.01] text-sm"
                  :class="isCourierSelected(option) ? 'border-[#89CFF0] bg-[#89CFF0]/15 text-white font-semibold shadow-sm' : 'border-white/15 text-gray-400 hover:border-white/30'"
                >
                  <div class="flex items-center justify-between gap-2">
                    <p class="font-semibold text-white">{{ option.courier_name }}</p>
                    <span
                      class="text-[11px] font-mono uppercase px-2 py-0.5 rounded bg-white/10 text-gray-300"
                    >
                      {{ option.courier_service_name }}
                    </span>
                  </div>
                  <div class="flex items-center justify-between gap-2 mt-2">
                    <span class="text-xs text-gray-400">{{ option.duration || 'Estimasi reguler' }}</span>
                    <span
                      class="text-sm font-mono tabular-nums font-bold"
                      style="color:var(--accent-bl);">Rp {{ formatPrice(option.price) }}</span>
                  </div>
                </button>
              </div>
            </div>

            <div class="glass rounded-2xl p-6">
              <div class="flex items-center justify-between gap-2 mb-4 flex-wrap">
                <h2 class="text-lg font-semibold text-white flex items-center gap-2">
                  <svg
                    aria-hidden="true"
                    class="w-5 h-5"
                    style="color:var(--accent-pk);"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewBox="0 0 24 24"
                  >
                    <rect width="20" height="14" x="2" y="5" rx="2" /><line x1="2" x2="22" y1="10" y2="10"/>
                  </svg>
                  Metode Pembayaran
                </h2>
                <span
                  class="text-xs px-2.5 py-1 rounded-full font-semibold"
                  style="background:rgba(137,207,240,.14);color:var(--accent-bl);"
                >
                  {{ form.payment_method === 'bca_va' ? 'Midtrans BCA VA · 20 Menit' : 'Midtrans QRIS · 20 Menit' }}
                </span>
              </div>

              <div class="space-y-3" role="radiogroup" aria-label="Pilih metode pembayaran">
                <button
                  type="button"
                  role="radio"
                  :aria-checked="form.payment_method === 'qris'"
                  @click="form.payment_method = 'qris'"
                  class="w-full text-left p-4 rounded-xl border transition-all duration-150 flex items-start gap-3.5 cursor-pointer"
                  :class="form.payment_method === 'qris'
                    ? 'border-[#FF85A1]/60 bg-[#FF85A1]/10'
                    : 'border-white/10 hover:border-white/25 bg-white/5'"
                >
                  <div
                    class="w-11 h-11 rounded-lg border border-white/15 flex items-center justify-center shrink-0"
                    style="background:var(--card-bg);"
                  >
                    <svg
                      aria-hidden="true"
                      class="w-6 h-6"
                      style="color:var(--accent-pk);"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="1.8"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M3 4h6v6H3V4zm12 0h6v6h-6V4zM3 14h6v6H3v-6zm12 2h2v2h-2v-2zm4-2h2v4h-2v-4zm-4 4h6v2h-6v-2z"
                      />
                    </svg>
                  </div>
                  <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between gap-2 flex-wrap">
                      <p class="text-sm font-bold text-white">QRIS (Semua E-Wallet &amp; m-Banking)</p>
                      <span
                        class="text-[11px] font-semibold px-2 py-0.5 rounded-full"
                        style="background:rgba(255,133,161,.16);color:var(--accent-pk);">Instan · 20 Menit</span>
                    </div>
                    <p class="text-xs text-gray-300 mt-1 leading-relaxed">
                      Bayar instan via GoPay, OVO, DANA, ShopeePay, LinkAja, maupun Mobile Banking. Kode QRIS berlaku <strong>20 menit</strong> — jika melewati batas waktu, pesanan otomatis dibatalkan dan stok produk kembali.
                    </p>
                  </div>
                </button>

                <button
                  type="button"
                  role="radio"
                  :aria-checked="form.payment_method === 'bca_va'"
                  @click="form.payment_method = 'bca_va'"
                  class="w-full text-left p-4 rounded-xl border transition-all duration-150 flex items-start gap-3.5 cursor-pointer"
                  :class="form.payment_method === 'bca_va'
                    ? 'border-[#89CFF0]/60 bg-[#89CFF0]/10'
                    : 'border-white/10 hover:border-white/25 bg-white/5'"
                >
                  <div
                    class="w-11 h-11 rounded-lg border border-white/15 flex items-center justify-center shrink-0"
                    style="background:var(--card-bg);"
                  >
                    <svg
                      aria-hidden="true"
                      class="w-6 h-6"
                      style="color:var(--accent-bl);"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="1.8"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M3 10h18M4 6h16a1 1 0 011 1v10a1 1 0 01-1 1H4a1 1 0 01-1-1V7a1 1 0 011-1zm3 8h4"
                      />
                    </svg>
                  </div>
                  <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between gap-2 flex-wrap">
                      <p class="text-sm font-bold text-white">BCA Virtual Account</p>
                      <span
                        class="text-[11px] font-semibold px-2 py-0.5 rounded-full"
                        style="background:rgba(137,207,240,.16);color:var(--accent-bl);">Verifikasi Otomatis · 20 Menit</span>
                    </div>
                    <p class="text-xs text-gray-300 mt-1 leading-relaxed">
                      Transfer ke nomor Virtual Account BCA via myBCA, BCA mobile, KlikBCA, atau ATM BCA tanpa perlu konfirmasi manual. Batas pembayaran berlaku <strong>20 menit</strong> — jika melewati batas waktu, pesanan otomatis dibatalkan dan stok produk kembali.
                    </p>
                  </div>
                </button>
              </div>
              <p v-if="form.errors.payment_method" class="text-xs text-red-400 mt-2">
                {{ form.errors.payment_method }}
              </p>

              <div
                v-if="!midtransConfigured"
                class="mt-3 rounded-lg border border-amber-400/40 bg-amber-500/10 px-3.5 py-2.5 text-xs text-amber-200"
              >
                Perhatian: <code>MIDTRANS_SERVER_KEY</code> belum diatur di <code>.env</code>. Lengkapi konfigurasi Midtrans sebelum memproses pembayaran QRIS atau BCA Virtual Account live/sandbox.
              </div>
            </div>

            <div class="glass rounded-2xl p-6">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label for="checkout-promo" class="text-sm text-gray-400 mb-1 block">Kode Promo</label>
                  <input
                    id="checkout-promo"
                    v-model="form.promo_code"
                    maxlength="50"
                    type="text"
                    class="form-input"
                    :class="{ '!border-red-500': form.errors.promo_code }"
                    placeholder="Masukkan kode promo"
                  />
                  <p v-if="form.errors.promo_code" class="text-xs text-red-400 mt-1">{{ form.errors.promo_code }}</p>
                  <p v-else-if="promoCode && !selectedPromo" role="status" class="text-xs text-amber-300 mt-1">
                    Kode tidak berlaku untuk pesanan ini. Total belum mendapat potongan.
                  </p>
                </div>
                <div>
                  <label for="checkout-notes" class="text-sm text-gray-400 mb-1 block">Catatan</label>
                  <input
                    id="checkout-notes"
                    v-model="form.notes"
                    type="text"
                    maxlength="1000"
                    class="form-input"
                    :class="{ '!border-red-500': form.errors.notes }"
                    :aria-invalid="!!form.errors.notes"
                    :aria-describedby="form.errors.notes ? 'checkout-notes-error' : undefined"
                    placeholder="Catatan untuk pesanan"
                  />
                  <p v-if="form.errors.notes" id="checkout-notes-error" role="alert" class="text-xs text-red-400 mt-1">
                    {{ form.errors.notes }}
                  </p>
                </div>
              </div>
            </div>
          </div>

          <div>
            <div class="glass rounded-2xl p-6 sticky top-24">
              <h2 class="text-lg font-semibold text-white mb-4">Ringkasan Pesanan</h2>
              <div class="space-y-3 mb-4 max-h-60 overflow-y-auto">
                <div v-for="item in cart.items" :key="item.id" class="flex items-center gap-3">
                  <img
                    :src="itemImage(item)"
                    :alt="item.product?.name || 'Produk'"
                    class="w-12 h-12 rounded-lg object-cover border border-white/10"
                  />
                  <div class="flex-1 min-w-0">
                    <p class="text-xs text-white truncate">{{ item.product?.name }}</p>
                    <p class="text-xs text-gray-400 tabular-nums">{{ item.quantity }}x</p>
                  </div>
                  <span class="text-xs text-white font-mono tabular-nums">Rp {{ formatPrice(item.price * item.quantity) }}</span>
                </div>
              </div>
              <div class="border-t border-white/10 pt-4 space-y-2 text-sm">
                <div class="flex justify-between text-gray-400">
                  <span>Berat Paket</span><span class="font-mono tabular-nums">{{ totalWeight }} g</span>
                </div>
                <div class="flex justify-between text-gray-400">
                  <span>Subtotal</span><span class="font-mono tabular-nums">Rp {{ formatPrice(subtotal) }}</span>
                </div>
                <div class="flex justify-between text-gray-400">
                  <span>Ongkir</span><span class="font-mono tabular-nums">Rp {{ formatPrice(shippingCost) }}</span>
                </div>
                <div v-if="discount > 0" class="flex justify-between text-emerald-300">
                  <span>Diskon promo</span><span class="font-mono tabular-nums">−Rp {{ formatPrice(discount) }}</span>
                </div>
                <div class="flex justify-between text-white font-bold text-lg pt-2 border-t border-white/10">
                  <span>Total</span>
                  <span
                    aria-live="polite"
                    class="font-mono tabular-nums"
                    style="color:var(--accent-pk);">Rp {{ formatPrice(total) }}</span>
                </div>
              </div>
              <button
                type="submit"
                :disabled="form.processing || loadingRates"
                class="btn-kpop w-full mt-6 py-3 disabled:opacity-50"
              >
                {{ form.processing
                  ? (form.payment_method === 'bca_va' ? 'Membuat Virtual Account...' : 'Membuat QRIS...')
                  : (form.payment_method === 'bca_va' ? 'Buat BCA Virtual Account' : 'Bayar dengan QRIS') }}
              </button>
            </div>
          </div>
        </form>
      </div>
    </section>
  </CustomerLayout>
</template>

<script setup>
import axios from 'axios';
import { computed, onMounted, onUnmounted, ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import CustomerLayout from '@/Layouts/CustomerLayout.vue';
import { useRetryAfter } from '@/composables/useRetryAfter';
import { formatPrice } from '@/utils/format';
import { itemImage } from '@/utils/productImage';

const props = defineProps({
  cart: Object,
  promoDiscounts: { type: Array, default: () => [] },
  user: Object,
  midtransConfigured: Boolean,
  biteshipConfigured: Boolean,
  biteshipTestMode: Boolean,
  fallbackCouriers: { type: Array, required: true },
  totalWeight: {
    type: Number,
    default: 250,
  },
});

const form = useForm({
  shipping_name: props.user?.name || '',
  shipping_phone: props.user?.phone || '',
  shipping_address: props.user?.address || '',
  shipping_city: props.user?.city || '',
  shipping_province: props.user?.province || '',
  shipping_postal_code: props.user?.postal_code || '',
  shipping_area_id: '',
  shipping_courier: 'jne',
  shipping_service: 'reg',
  payment_method: 'qris',
  promo_code: '',
  notes: '',
});

const liveRates = ref([]);
const loadingRates = ref(false);
const ratesStatusMessage = ref('');
const areaQuery = ref('');
const areaSuggestions = ref([]);
const areaError = ref('');
const { retrySeconds, handleRateLimit } = useRetryAfter();

let areaTimer = null;
let rateTimer = null;
let areaRequest;
let rateRequest;

const courierOptions = computed(() => {
  if (liveRates.value.length > 0) {
    return liveRates.value.map((r) => ({
      ...r,
      key: `${r.courier_code}-${r.courier_service_code}`,
    }));
  }

  return props.fallbackCouriers;
});

const isCourierSelected = (option) => {
  return (
    form.shipping_courier?.toLowerCase() === option.courier_code?.toLowerCase() &&
    form.shipping_service?.toLowerCase() === option.courier_service_code?.toLowerCase()
  );
};

const selectCourierOption = (option) => {
  form.shipping_courier = option.courier_code;
  form.shipping_service = option.courier_service_code;
};

const cancelAreaSearch = () => {
  clearTimeout(areaTimer);
  areaRequest?.abort();
  areaSuggestions.value = [];
  areaError.value = '';
};

const onAreaSearchInput = () => {
  cancelAreaSearch();
  clearSelectedArea();
  const query = areaQuery.value.trim();
  if (query.length < 2 || retrySeconds.value) return;

  areaTimer = setTimeout(async () => {
    if (retrySeconds.value) return;
    areaRequest = new AbortController();
    const { signal } = areaRequest;
    try {
      const { data } = await axios.get(route('checkout.areas'), { params: { q: query }, signal });
      if (!signal.aborted) areaSuggestions.value = data.areas || [];
    } catch (err) {
      if (!signal.aborted && !handleRateLimit(err.response)) {
        areaError.value = err.response?.data?.message || 'Gagal memuat daftar area pengiriman.';
      }
    }
  }, 350);
};

const selectAreaSuggestion = (area) => {
  cancelAreaSearch();
  form.shipping_area_id = area.id || '';
  if (area.city) form.shipping_city = area.city;
  if (area.province) form.shipping_province = area.province;
  form.shipping_postal_code = String(area.postal_code || '');
  areaQuery.value = area.name || '';
  liveRates.value = [];
  fetchShippingRates();
};

const applyRates = (rates) => {
  liveRates.value = rates;
  if (!courierOptions.value.some(isCourierSelected)) {
    selectCourierOption(courierOptions.value[0]);
  }
};

const cancelRateRequest = () => {
  clearTimeout(rateTimer);
  rateRequest?.abort();
  loadingRates.value = false;
};

const resetRates = () => {
  form.shipping_area_id = '';
  cancelRateRequest();
  applyRates([]);
  ratesStatusMessage.value = '';
};

const clearSelectedArea = () => {
  if (!form.shipping_area_id) return;
  form.shipping_postal_code = '';
  resetRates();
};

const onRegionInput = () => {
  cancelAreaSearch();
  areaQuery.value = '';
  clearSelectedArea();
};

const onPostalInput = () => {
  cancelAreaSearch();
  areaQuery.value = '';
  resetRates();
  const digits = (form.shipping_postal_code || '').replace(/\D/g, '');
  if (props.biteshipConfigured && digits.length >= 5 && !retrySeconds.value) {
    loadingRates.value = true;
    rateTimer = setTimeout(fetchShippingRates, 450);
  }
};

const fetchShippingRates = async () => {
  cancelRateRequest();
  if (!props.biteshipConfigured || retrySeconds.value) {
    applyRates([]);
    return;
  }

  const postal = (form.shipping_postal_code || '').replace(/\D/g, '');
  if (!form.shipping_area_id && postal.length < 5) {
    ratesStatusMessage.value = 'Isi kode pos 5 digit untuk mengambil ongkir real-time Biteship.';
    return;
  }

  rateRequest = new AbortController();
  const { signal } = rateRequest;
  loadingRates.value = true;
  ratesStatusMessage.value = '';
  try {
    const { data } = await axios.post(
      route('checkout.rates'),
      {
        destination_postal_code: postal,
        destination_area_id: form.shipping_area_id || undefined,
      },
      { signal },
    );
    if (signal.aborted) return;

    const rates = data.rates || [];
    applyRates(rates);
    if (rates.length > 0) {
      ratesStatusMessage.value = `Menampilkan ${rates.length} layanan ongkir real-time dari Biteship${props.biteshipTestMode ? ' (Mode Test)' : ''}.`;
    } else {
      ratesStatusMessage.value =
        'Tidak ada layanan Biteship untuk area ini — menggunakan tarif estimasi standar.';
    }
  } catch (err) {
    if (signal.aborted) return;
    applyRates([]);
    ratesStatusMessage.value = handleRateLimit(err.response)
      ? 'Tarif yang ditampilkan masih berupa estimasi. Cek kembali ongkir sebelum membayar.'
      : err.response?.data?.message || 'Gagal mengambil tarif Biteship — menggunakan tarif estimasi.';
  } finally {
    if (!signal.aborted) loadingRates.value = false;
  }
};

onUnmounted(() => {
  cancelAreaSearch();
  cancelRateRequest();
});

onMounted(() => {
  const digits = (form.shipping_postal_code || '').replace(/\D/g, '');
  if (props.biteshipConfigured && digits.length >= 5) {
    fetchShippingRates();
  }
});

const subtotal = computed(() => (props.cart?.items || []).reduce((s, i) => s + i.price * i.quantity, 0));
const shippingCost = computed(() => {
  const matched = courierOptions.value.find((option) => isCourierSelected(option));
  return matched?.price ?? courierOptions.value[0]?.price ?? 0;
});
const promoCode = computed(() => form.promo_code.trim().toUpperCase());
const selectedPromo = computed(() => props.promoDiscounts.find((promo) => promo.code === promoCode.value));
const discount = computed(() => {
  const promo = selectedPromo.value;
  if (!promo) return 0;
  if (promo.shipping_limit === null) return promo.discount;
  return Math.min(shippingCost.value, promo.shipping_limit || shippingCost.value);
});
const total = computed(() => subtotal.value + shippingCost.value - discount.value);

const submitOrder = () => {
  if (form.processing || loadingRates.value) return;
  form
    .transform((data) => ({ ...data, expected_shipping_cost: shippingCost.value, expected_total: total.value }))
    .post(route('checkout.store'));
};
</script>

<style scoped>
.form-input {
  width: 100%;
  border-radius: 0.5rem;
  padding: 0.625rem 1rem;
  font-size: 0.875rem;
}
</style>
