<template>
  <AdminLayout title="Detail Pesanan">
    <Head :title="'Pesanan ' + order.order_number" />
    <Link :href="route('admin.orders.index')" class="text-sm text-[#89CFF0] hover:underline mb-4 inline-block">← Kembali</Link>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Order Info -->
      <div class="lg:col-span-2 space-y-6">
        <div class="glass rounded-xl p-6">
          <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold font-display text-white">{{ order.order_number }}</h2>
            <select :value="order.status" @change="updateStatus($event.target.value)"
              class="bg-white/10 border border-white/20 rounded-lg px-3 py-1.5 text-sm text-white focus:outline-none">
              <option v-for="s in statuses" :key="s" :value="s">{{ s }}</option>
            </select>
          </div>
          <p class="text-sm text-gray-400">{{ formatDate(order.created_at) }}</p>
        </div>

        <!-- Items -->
        <div class="glass rounded-xl p-6">
          <h3 class="text-lg font-semibold text-white mb-4">Produk ({{ order.items?.length }})</h3>
          <div class="space-y-3">
            <div v-for="item in order.items" :key="item.id" class="flex items-center gap-4 py-3 border-b border-white/5 last:border-0">
              <img :src="itemImage(item)" class="w-14 h-14 rounded-lg object-cover" />
              <div class="flex-1">
                <p class="text-sm font-semibold text-white">{{ item.product_name }}</p>
                <p class="text-xs text-gray-400">{{ item.quantity }}x @ Rp {{ formatPrice(item.price) }}</p>
              </div>
              <span class="text-sm font-bold text-white font-mono">Rp {{ formatPrice(item.subtotal) }}</span>
            </div>
          </div>
        </div>

        <!-- Shipping Address -->
        <div class="glass rounded-xl p-6">
          <h3 class="text-lg font-semibold text-white mb-4">Alamat Pengiriman</h3>
          <div class="text-sm text-gray-300 space-y-1">
            <p class="font-semibold text-white">{{ order.shipping_name }}</p>
            <p>{{ order.shipping_phone }}</p>
            <p>{{ order.shipping_address }}</p>
            <p>{{ order.shipping_city }}, {{ order.shipping_province }} {{ order.shipping_postal_code }}</p>
            <p class="mt-2 text-[#89CFF0]">{{ order.shipping_courier?.toUpperCase() }} — {{ order.shipping_service }}</p>
          </div>
        </div>
      </div>

      <!-- Sidebar -->
      <div class="space-y-6">
        <!-- Customer -->
        <div class="glass rounded-xl p-6">
          <h3 class="text-sm font-semibold text-gray-400 mb-3">Customer</h3>
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-[#89CFF0] to-[#FF85A1] flex items-center justify-center text-sm font-bold text-[#060d17]">
              {{ order.user?.name?.charAt(0)?.toUpperCase() }}
            </div>
            <div>
              <p class="text-sm font-semibold text-white">{{ order.user?.name }}</p>
              <p class="text-xs text-gray-400">{{ order.user?.email }}</p>
            </div>
          </div>
        </div>

        <!-- Payment -->
        <div class="glass rounded-xl p-6">
          <h3 class="text-sm font-semibold text-gray-400 mb-3">Pembayaran</h3>
          <div class="text-sm space-y-2">
            <div class="flex justify-between"><span class="text-gray-400">Subtotal</span><span class="text-white font-mono">Rp {{ formatPrice(order.subtotal) }}</span></div>
            <div v-if="order.discount_amount" class="flex justify-between"><span class="text-green-400">Diskon</span><span class="text-green-400 font-mono">-Rp {{ formatPrice(order.discount_amount) }}</span></div>
            <div class="flex justify-between"><span class="text-gray-400">Ongkir</span><span class="text-white font-mono">Rp {{ formatPrice(order.shipping_cost) }}</span></div>
            <div class="flex justify-between pt-2 border-t border-white/10 font-bold text-lg"><span class="text-white">Total</span><span class="gradient-text font-mono">Rp {{ formatPrice(order.total) }}</span></div>
          </div>
          <div class="mt-3 pt-3 border-t border-white/10">
            <p class="text-xs text-gray-400">Metode: <span class="text-white">{{ order.payment?.payment_method }}</span></p>
            <p class="text-xs mt-1" :class="order.payment?.status === 'paid' ? 'text-green-400' : 'text-yellow-400'">
              Status: {{ order.payment?.status }}
            </p>
          </div>
        </div>

        <!-- Shipment -->
        <div class="glass rounded-xl p-6">
          <h3 class="text-sm font-semibold text-gray-400 mb-3">Pengiriman</h3>
          <div v-if="order.shipment" class="text-sm space-y-1">
            <p class="text-white">{{ order.shipment.courier_code?.toUpperCase() }} — {{ order.shipment.courier_service }}</p>
            <p class="text-gray-400">Resi: <span class="text-[#89CFF0] font-mono">{{ order.shipment.tracking_number || 'Belum ada' }}</span></p>
            <p class="text-gray-400">Status: {{ order.shipment.status }}</p>
          </div>
          <p v-else class="text-xs text-gray-500">Belum ada data pengiriman</p>
        </div>

        <!-- Notes -->
        <div v-if="order.notes" class="glass rounded-xl p-6">
          <h3 class="text-sm font-semibold text-gray-400 mb-2">Catatan</h3>
          <p class="text-sm text-gray-300">{{ order.notes }}</p>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
const props = defineProps({ order: Object });
const statuses = ['pending','confirmed','processing','shipped','delivered','completed','cancelled','refunded'];
const formatPrice = (p) => new Intl.NumberFormat('id-ID').format(p);
const formatDate = (d) => new Date(d).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit' });
const itemImage = (item) => {
  if (item.product?.images) {
    const imgs = typeof item.product.images === 'string' ? JSON.parse(item.product.images) : item.product.images;
    if (Array.isArray(imgs) && imgs.length > 0) return '/' + imgs[0];
  }
  if (item.product?.thumbnail) {
    return item.product.thumbnail.startsWith('http') ? item.product.thumbnail : '/' + item.product.thumbnail;
  }
  return 'https://placehold.co/60x60/13243f/89CFF0?text=Item';
};
const updateStatus = (status) => router.patch(route('admin.orders.status', props.order.id), { status });
</script>
