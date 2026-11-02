<template>
  <CustomerLayout>
    <Head title="Detail Pesanan" />
    <section class="py-8 px-4">
      <div class="max-w-4xl mx-auto">
        <Link :href="route('orders.index')" class="text-sm text-[#89CFF0] hover:underline mb-4 inline-block">← Kembali ke Pesanan</Link>
        <div class="glass rounded-xl p-6 mb-6">
          <div class="flex items-center justify-between mb-4">
            <h1 class="text-xl font-bold font-display text-white">{{ order.order_number }}</h1>
            <span class="text-xs font-semibold px-3 py-1 rounded-full" :class="statusClass(order.status)">{{ statusLabel(order.status) }}</span>
          </div>
          <p class="text-sm text-gray-400">{{ formatDate(order.created_at) }}</p>
        </div>

        <!-- Items -->
        <div class="glass rounded-xl p-6 mb-6">
          <h2 class="text-lg font-semibold text-white mb-4">Produk</h2>
          <div class="space-y-3">
            <div v-for="item in order.items" :key="item.id" class="flex items-center gap-4 py-3 border-b border-white/5 last:border-0">
              <img :src="itemImage(item)" class="w-16 h-16 rounded-lg object-cover" />
              <div class="flex-1">
                <p class="text-sm font-semibold text-white">{{ item.product_name }}</p>
                <p class="text-xs text-gray-400">{{ item.quantity }}x @ Rp {{ formatPrice(item.price) }}</p>
              </div>
              <span class="text-sm font-bold text-white font-mono">Rp {{ formatPrice(item.subtotal) }}</span>
            </div>
          </div>
        </div>

        <!-- Summary -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div class="glass rounded-xl p-6">
            <h2 class="text-lg font-semibold text-white mb-4">Pengiriman</h2>
            <div class="text-sm text-gray-300 space-y-1">
              <p><strong>{{ order.shipping_name }}</strong></p>
              <p>{{ order.shipping_phone }}</p>
              <p>{{ order.shipping_address }}</p>
              <p>{{ order.shipping_city }}, {{ order.shipping_province }} {{ order.shipping_postal_code }}</p>
              <p class="mt-2 text-[#89CFF0]">{{ order.shipping_courier?.toUpperCase() }} — {{ order.shipping_service }}</p>
            </div>
          </div>
          <div class="glass rounded-xl p-6">
            <h2 class="text-lg font-semibold text-white mb-4">Pembayaran</h2>
            <div class="text-sm space-y-2">
              <div class="flex justify-between text-gray-400"><span>Subtotal</span><span class="font-mono">Rp {{ formatPrice(order.subtotal) }}</span></div>
              <div v-if="order.discount_amount" class="flex justify-between text-green-400"><span>Diskon</span><span class="font-mono">-Rp {{ formatPrice(order.discount_amount) }}</span></div>
              <div class="flex justify-between text-gray-400"><span>Ongkir</span><span class="font-mono">Rp {{ formatPrice(order.shipping_cost) }}</span></div>
              <div class="flex justify-between text-white font-bold text-lg pt-2 border-t border-white/10"><span>Total</span><span class="gradient-text font-mono">Rp {{ formatPrice(order.total) }}</span></div>
              <p class="mt-2 text-xs" :class="order.payment?.status === 'paid' ? 'text-green-400' : 'text-yellow-400'">
                Status: {{ order.payment?.status === 'paid' ? 'Sudah Dibayar' : 'Menunggu Pembayaran' }}
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>
  </CustomerLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import CustomerLayout from '@/Layouts/CustomerLayout.vue';
const props = defineProps({ order: Object });
const formatPrice = (p) => new Intl.NumberFormat('id-ID').format(p);
const formatDate = (d) => new Date(d).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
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
const statusClass = (s) => ({ pending:'bg-yellow-500/20 text-yellow-400', confirmed:'bg-blue-500/20 text-blue-400', processing:'bg-blue-500/20 text-blue-400', shipped:'bg-purple-500/20 text-purple-400', delivered:'bg-green-500/20 text-green-400', completed:'bg-green-500/20 text-green-400', cancelled:'bg-red-500/20 text-red-400', refunded:'bg-red-500/20 text-red-400' }[s] || 'bg-gray-500/20 text-gray-400');
const statusLabel = (s) => ({ pending:'Menunggu', confirmed:'Dikonfirmasi', processing:'Diproses', shipped:'Dikirim', delivered:'Diterima', completed:'Selesai', cancelled:'Dibatalkan', refunded:'Refund' }[s] || s);
</script>
