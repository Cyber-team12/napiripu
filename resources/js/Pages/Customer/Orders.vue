<template>
  <CustomerLayout>
    <Head title="Pesanan Saya" />
    <section class="py-8 px-4">
      <div class="max-w-5xl mx-auto">
        <h1 class="text-2xl sm:text-3xl font-bold font-display text-white mb-8">Pesanan Saya</h1>

        <div v-if="orders.data.length > 0" class="space-y-4">
          <div v-for="order in orders.data" :key="order.id" class="glass rounded-2xl p-5 transition-all hover:border-[#89CFF0]/40">
            <div class="flex items-center justify-between mb-3 gap-2 flex-wrap">
              <div>
                <span class="text-sm font-mono tabular-nums font-semibold" style="color:var(--accent-bl);">{{ order.order_number }}</span>
                <span class="text-xs text-gray-500 ml-3">{{ formatDate(order.created_at) }}</span>
              </div>
              <span class="text-xs font-semibold px-2.5 py-1 rounded-full" :class="statusClass(order.status)">
                {{ statusLabel(order.status) }}
              </span>
            </div>
            <div class="flex items-center gap-3 mb-3">
              <div v-for="item in order.items?.slice(0, 3)" :key="item.id" class="w-14 h-14 rounded-lg bg-white/10 overflow-hidden border border-white/10">
                <img :src="itemImage(item)" :alt="item.product?.name || 'Produk pesanan'" class="w-full h-full object-cover" />
              </div>
              <span v-if="order.items?.length > 3" class="text-xs text-gray-400 tabular-nums">+{{ order.items.length - 3 }} lainnya</span>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-sm text-gray-400">Total: <span class="text-white font-bold font-mono tabular-nums">Rp {{ formatPrice(order.total) }}</span></span>
              <Link :href="route('orders.show', order.id)" class="text-sm font-medium hover:underline inline-flex items-center gap-1" style="color:var(--accent-bl);">
                Detail
                <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/></svg>
              </Link>
            </div>
          </div>

          <AdminPagination v-if="orders.links?.length > 3" :paginator="orders" variant="customer" class="mt-8" />
        </div>

        <div v-else class="text-center py-20 space-y-4">
          <div class="w-14 h-14 mx-auto rounded-xl glass flex items-center justify-center">
            <svg aria-hidden="true" class="w-7 h-7" style="color:var(--accent-bl);" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
          </div>
          <p class="text-lg text-gray-400">Belum ada pesanan</p>
          <Link href="/#catalog" class="btn-kpop inline-block !w-auto px-6">Mulai Belanja</Link>
        </div>
      </div>
    </section>
  </CustomerLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import CustomerLayout from '@/Layouts/CustomerLayout.vue';
import AdminPagination from '@/Components/AdminPagination.vue';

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
  'bg-amber-500/15 text-amber-400': s === 'pending',
  'bg-sky-500/15 text-sky-400': s === 'confirmed' || s === 'processing',
  'bg-cyan-500/15 text-cyan-400': s === 'shipped',
  'bg-emerald-500/15 text-emerald-400': s === 'delivered' || s === 'completed',
  'bg-red-500/15 text-red-400': s === 'cancelled' || s === 'refunded',
}[s] || 'bg-gray-500/15 text-gray-400');

const statusLabel = (s) => ({
  pending: 'Menunggu', confirmed: 'Dikonfirmasi', processing: 'Diproses',
  shipped: 'Dikirim', delivered: 'Diterima', completed: 'Selesai',
  cancelled: 'Dibatalkan', refunded: 'Refund',
}[s] || s);
</script>
