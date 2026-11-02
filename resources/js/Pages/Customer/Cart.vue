<template>
  <CustomerLayout>
    <Head title="Keranjang Belanja" />
    <section class="py-8 px-4">
      <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold font-display text-white mb-8">🛒 Keranjang Belanja</h1>

        <div v-if="cart?.items?.length > 0">
          <!-- Cart Items -->
          <div class="space-y-4 mb-8">
            <div v-for="item in cart.items" :key="item.id" class="glass rounded-xl p-4 flex items-center gap-4">
              <img :src="itemImage(item)" class="w-20 h-20 rounded-lg object-cover border border-white/10" />
              <div class="flex-1 min-w-0">
                <h3 class="text-sm font-semibold text-white truncate">{{ item.product?.name }}</h3>
                <p class="text-sm text-[#FF85A1] font-mono mt-1">Rp {{ formatPrice(item.price) }}</p>
              </div>
              <div class="flex items-center border border-white/20 rounded-lg">
                <button @click="updateQty(item, item.quantity - 1)" class="px-2 py-1 hover:bg-white/10 transition text-sm">-</button>
                <span class="px-3 py-1 text-white text-sm font-mono">{{ item.quantity }}</span>
                <button @click="updateQty(item, item.quantity + 1)" class="px-2 py-1 hover:bg-white/10 transition text-sm">+</button>
              </div>
              <span class="text-sm font-bold text-white font-mono w-28 text-right">Rp {{ formatPrice(item.price * item.quantity) }}</span>
              <button @click="removeItem(item)" class="p-2 hover:bg-red-500/20 rounded-lg transition text-red-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
              </button>
            </div>
          </div>

          <!-- Summary -->
          <div class="glass rounded-xl p-6">
            <div class="flex items-center justify-between text-lg font-bold text-white mb-6">
              <span>Total</span>
              <span class="gradient-text font-mono text-xl">Rp {{ formatPrice(cartTotal) }}</span>
            </div>
            <Link :href="route('checkout.index')" class="btn-kpop w-full text-center block py-3">
              Lanjut ke Checkout →
            </Link>
          </div>
        </div>

        <div v-else class="text-center py-20">
          <p class="text-5xl mb-4">🛒</p>
          <p class="text-lg text-gray-400 mb-4">Keranjang belanja kosong</p>
          <Link :href="route('products.index')" class="btn-kpop">Mulai Belanja</Link>
        </div>
      </div>
    </section>
  </CustomerLayout>
</template>

<script setup>
import { computed } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import CustomerLayout from '@/Layouts/CustomerLayout.vue';

const props = defineProps({ cart: Object });

const cartTotal = computed(() => {
  return (props.cart?.items || []).reduce((sum, item) => sum + item.price * item.quantity, 0);
});

const formatPrice = (price) => new Intl.NumberFormat('id-ID').format(price);

const itemImage = (item) => {
  if (item.product?.images) {
    const imgs = typeof item.product.images === 'string' ? JSON.parse(item.product.images) : item.product.images;
    if (Array.isArray(imgs) && imgs.length > 0) return '/' + imgs[0];
  }
  if (item.product?.thumbnail) {
    return item.product.thumbnail.startsWith('http') ? item.product.thumbnail : (item.product.thumbnail.startsWith('images/') ? '/' + item.product.thumbnail : `/storage/${item.product.thumbnail}`);
  }
  return `https://placehold.co/100x100/13243f/89CFF0?text=Item`;
};

const updateQty = (item, qty) => {
  if (qty < 1) return removeItem(item);
  router.patch(route('cart.update', item.id), { quantity: qty }, { preserveScroll: true });
};

const removeItem = (item) => {
  router.delete(route('cart.remove', item.id), { preserveScroll: true });
};
</script>
