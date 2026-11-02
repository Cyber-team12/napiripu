<template>
  <CustomerLayout>
    <Head title="Checkout" />
    <section class="py-8 px-4">
      <div class="max-w-5xl mx-auto">
        <h1 class="text-3xl font-bold font-display text-white mb-8">💳 Checkout</h1>
        <form @submit.prevent="submitOrder" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
          <!-- Form -->
          <div class="lg:col-span-2 space-y-6">
            <!-- Shipping Info -->
            <div class="glass rounded-xl p-6">
              <h2 class="text-lg font-semibold text-white mb-4">📦 Alamat Pengiriman</h2>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label class="text-sm text-gray-400 mb-1 block">Nama Penerima</label>
                  <input v-model="form.shipping_name" type="text" class="form-input" required />
                </div>
                <div>
                  <label class="text-sm text-gray-400 mb-1 block">No. Telepon</label>
                  <input v-model="form.shipping_phone" type="tel" class="form-input" required />
                </div>
                <div class="md:col-span-2">
                  <label class="text-sm text-gray-400 mb-1 block">Alamat Lengkap</label>
                  <textarea v-model="form.shipping_address" class="form-input" rows="3" required></textarea>
                </div>
                <div>
                  <label class="text-sm text-gray-400 mb-1 block">Kota</label>
                  <input v-model="form.shipping_city" type="text" class="form-input" required />
                </div>
                <div>
                  <label class="text-sm text-gray-400 mb-1 block">Provinsi</label>
                  <input v-model="form.shipping_province" type="text" class="form-input" required />
                </div>
                <div>
                  <label class="text-sm text-gray-400 mb-1 block">Kode Pos</label>
                  <input v-model="form.shipping_postal_code" type="text" class="form-input" required />
                </div>
              </div>
            </div>

            <!-- Courier -->
            <div class="glass rounded-xl p-6">
              <h2 class="text-lg font-semibold text-white mb-4">🚚 Pilih Kurir</h2>
              <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                <button v-for="courier in couriers" :key="courier.code" type="button"
                  @click="form.shipping_courier = courier.code; form.shipping_service = courier.service"
                  class="p-3 rounded-xl border text-center transition text-sm"
                  :class="form.shipping_courier === courier.code ? 'border-[#89CFF0] bg-[#89CFF0]/10 text-white' : 'border-white/10 text-gray-400 hover:border-white/30'">
                  <p class="font-semibold">{{ courier.name }}</p>
                  <p class="text-xs mt-1">Rp {{ formatPrice(courier.cost) }}</p>
                </button>
              </div>
            </div>

            <!-- Payment Method -->
            <div class="glass rounded-xl p-6">
              <h2 class="text-lg font-semibold text-white mb-4">💰 Metode Pembayaran</h2>
              <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                <button v-for="pm in paymentMethods" :key="pm.code" type="button"
                  @click="form.payment_method = pm.code"
                  class="p-3 rounded-xl border text-center transition text-sm"
                  :class="form.payment_method === pm.code ? 'border-[#FF85A1] bg-[#FF85A1]/10 text-white' : 'border-white/10 text-gray-400 hover:border-white/30'">
                  {{ pm.name }}
                </button>
              </div>
            </div>

            <!-- Promo & Notes -->
            <div class="glass rounded-xl p-6">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label class="text-sm text-gray-400 mb-1 block">Kode Promo</label>
                  <input v-model="form.promo_code" type="text" class="form-input" placeholder="Masukkan kode promo" />
                </div>
                <div>
                  <label class="text-sm text-gray-400 mb-1 block">Catatan</label>
                  <input v-model="form.notes" type="text" class="form-input" placeholder="Catatan untuk pesanan" />
                </div>
              </div>
            </div>
          </div>

          <!-- Order Summary -->
          <div>
            <div class="glass rounded-xl p-6 sticky top-24">
              <h2 class="text-lg font-semibold text-white mb-4">Ringkasan Pesanan</h2>
              <div class="space-y-3 mb-4 max-h-60 overflow-y-auto">
                <div v-for="item in cart.items" :key="item.id" class="flex items-center gap-3">
                  <img :src="itemImage(item)" class="w-12 h-12 rounded-lg object-cover" />
                  <div class="flex-1 min-w-0">
                    <p class="text-xs text-white truncate">{{ item.product?.name }}</p>
                    <p class="text-xs text-gray-400">{{ item.quantity }}x</p>
                  </div>
                  <span class="text-xs text-white font-mono">Rp {{ formatPrice(item.price * item.quantity) }}</span>
                </div>
              </div>
              <div class="border-t border-white/10 pt-4 space-y-2 text-sm">
                <div class="flex justify-between text-gray-400"><span>Subtotal</span><span class="font-mono">Rp {{ formatPrice(subtotal) }}</span></div>
                <div class="flex justify-between text-gray-400"><span>Ongkir</span><span class="font-mono">Rp {{ formatPrice(shippingCost) }}</span></div>
                <div class="flex justify-between text-white font-bold text-lg pt-2 border-t border-white/10">
                  <span>Total</span>
                  <span class="gradient-text font-mono">Rp {{ formatPrice(subtotal + shippingCost) }}</span>
                </div>
              </div>
              <button type="submit" :disabled="form.processing" class="btn-kpop w-full mt-6 py-3 disabled:opacity-50">
                {{ form.processing ? 'Memproses...' : 'Buat Pesanan' }}
              </button>
            </div>
          </div>
        </form>
      </div>
    </section>
  </CustomerLayout>
</template>

<script setup>
import { computed } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import CustomerLayout from '@/Layouts/CustomerLayout.vue';

const props = defineProps({ cart: Object, user: Object });

const form = useForm({
  shipping_name: props.user?.name || '',
  shipping_phone: props.user?.phone || '',
  shipping_address: props.user?.address || '',
  shipping_city: props.user?.city || '',
  shipping_province: props.user?.province || '',
  shipping_postal_code: props.user?.postal_code || '',
  shipping_courier: 'jne',
  shipping_service: 'REG',
  payment_method: 'bank_bca',
  promo_code: '',
  notes: '',
});

const couriers = [
  { code: 'jne', name: 'JNE', service: 'REG', cost: 15000 },
  { code: 'jnt', name: 'J&T', service: 'EZ', cost: 12000 },
  { code: 'sicepat', name: 'SiCepat', service: 'REG', cost: 13000 },
  { code: 'anteraja', name: 'AnterAja', service: 'REG', cost: 11000 },
];

const paymentMethods = [
  { code: 'bank_bca', name: 'BCA VA' },
  { code: 'bank_bri', name: 'BRI VA' },
  { code: 'bank_mandiri', name: 'Mandiri VA' },
  { code: 'gopay', name: 'GoPay' },
  { code: 'ovo', name: 'OVO' },
  { code: 'dana', name: 'DANA' },
  { code: 'qris', name: 'QRIS' },
  { code: 'shopeepay', name: 'ShopeePay' },
  { code: 'cod', name: 'COD' },
];

const subtotal = computed(() => (props.cart?.items || []).reduce((s, i) => s + i.price * i.quantity, 0));
const shippingCost = computed(() => couriers.find(c => c.code === form.shipping_courier)?.cost || 15000);
const formatPrice = (p) => new Intl.NumberFormat('id-ID').format(p);
const itemImage = (item) => {
  if (item.product?.images) {
    const imgs = typeof item.product.images === 'string' ? JSON.parse(item.product.images) : item.product.images;
    if (Array.isArray(imgs) && imgs.length > 0) return '/' + imgs[0];
  }
  if (item.product?.thumbnail) {
    return item.product.thumbnail.startsWith('http') ? item.product.thumbnail : (item.product.thumbnail.startsWith('images/') ? '/' + item.product.thumbnail : `/storage/${item.product.thumbnail}`);
  }
  return 'https://placehold.co/60x60/13243f/89CFF0?text=Item';
};

const submitOrder = () => {
  form.post(route('checkout.store'));
};
</script>

<style scoped>
.form-input {
  width: 100%;
  background: rgba(255,255,255,0.1);
  border: 1px solid rgba(255,255,255,0.2);
  border-radius: 0.75rem;
  padding: 0.625rem 1rem;
  color: #fff;
  font-size: 0.875rem;
  outline: none;
}
.form-input::placeholder { color: #6b7280; }
.form-input:focus { border-color: #89CFF0; }
</style>
