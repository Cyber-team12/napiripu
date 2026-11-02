<template>
  <CustomerLayout>
    <Head title="Pesanan Saya" />
    <section class="py-8 px-4">
      <div class="max-w-5xl mx-auto">
        <h1 class="text-3xl font-bold font-display text-white mb-8">📋 Pesanan Saya</h1>

        <div v-if="orders.data.length > 0" class="space-y-4">
          <div v-for="order in orders.data" :key="order.id" class="glass rounded-xl p-5">
            <div class="flex items-center justify-between mb-3">
              <div>
                <span class="text-sm font-mono text-[#89CFF0]">{{ order.order_number }}</span>
                <span class="text-xs text-gray-500 ml-3">{{ formatDate(order.created_at) }}</span>
              </div>
              <span class="text-xs font-semibold px-3 py-1 rounded-full" :class="statusClass(order.status)">
                {{ statusLabel(order.status) }}
              </span>
            </div>
            <div class="flex items-center gap-3 mb-3">
              <div v-for="item in order.items?.slice(0, 3)" :key="item.id" class="w-14 h-14 rounded-lg bg-white/10 overflow-hidden">
                <img :src="itemImage(item)" class="w-full h-full object-cover" />
              </div>
              <span v-if="order.items?.length > 3" class="text-xs text-gray-400">+{{ order.items.length - 3 }} lainnya</span>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-sm text-gray-400">Total: <span class="text-white font-bold font-mono">Rp {{ formatPrice(order.total) }}</span></span>
              <Link :href="route('orders.show', order.id)" class="text-sm text-[#89CFF0] hover:underline">Detail →</Link>
            </div>
          </div>
        </div>

        <div v-else class="text-center py-20">
          <p class="text-5xl mb-4">📦</p>
          <p class="text-lg text-gray-400 mb-4">Belum ada pesanan</p>
          <Link :href="route('products.index')" class="btn-kpop">Mulai Belanja</Link>
        </div>
      </div>
    </section>
  </CustomerLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import CustomerLayout from '@/Layouts/CustomerLayout.vue';

const props = defineProps({ orders: Object });

const formatPrice = (p) => new Intl.NumberFormat('id-ID').format(p);
const formatDate = (d) => new Date(d).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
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

const statusClass = (s) => ({
  'bg-yellow-500/20 text-yellow-400': s === 'pending',
  'bg-blue-500/20 text-blue-400': s === 'confirmed' || s === 'processing',
  'bg-purple-500/20 text-purple-400': s === 'shipped',
  'bg-green-500/20 text-green-400': s === 'delivered' || s === 'completed',
  'bg-red-500/20 text-red-400': s === 'cancelled' || s === 'refunded',
}[s] || 'bg-gray-500/20 text-gray-400');

const statusLabel = (s) => ({
  pending: 'Menunggu', confirmed: 'Dikonfirmasi', processing: 'Diproses',
  shipped: 'Dikirim', delivered: 'Diterima', completed: 'Selesai',
  cancelled: 'Dibatalkan', refunded: 'Refund',
}[s] || s);
</script>
