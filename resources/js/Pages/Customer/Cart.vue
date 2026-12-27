<template>
  <CustomerLayout>
    <Head title="Keranjang Belanja" />
    <section class="py-8 px-4">
      <div class="max-w-4xl mx-auto">
        <h1 class="text-2xl sm:text-3xl font-bold font-display text-white mb-8">Keranjang Belanja</h1>

        <div v-if="cart?.items?.length > 0">
          <div class="space-y-4 mb-8">
            <div
              v-for="item in cart.items"
              :key="item.id"
              class="glass rounded-2xl p-4 flex flex-wrap sm:flex-nowrap items-center gap-4"
            >
              <img
                :src="itemImage(item)"
                :alt="item.product?.name || 'Produk'"
                class="w-20 h-20 rounded-xl object-cover border border-white/10 shrink-0"
              />
              <div class="flex-1 min-w-0">
                <h3 class="text-sm font-semibold text-white truncate">{{ item.product?.name }}</h3>
                <p v-if="!isAvailable(item)" class="text-xs text-red-400 mt-1">Produk tidak tersedia. Hapus untuk melanjutkan.</p>
                <p
                  class="text-sm font-mono tabular-nums mt-1 font-medium"
                  style="color:var(--accent-pk);">Rp {{ formatPrice(item.price) }}</p>
              </div>
              <div class="flex items-center border border-white/15 rounded-xl overflow-hidden">
                <button
                  type="button"
                  @click="updateQty(item, item.quantity - 1)"
                  :disabled="!isAvailable(item)"
                  aria-label="Kurangi jumlah"
                  class="px-2.5 py-1 hover:bg-white/10 transition text-sm">-</button>
                <span class="px-3 py-1 text-white text-sm font-mono tabular-nums">{{ item.quantity }}</span>
                <button
                  type="button"
                  @click="updateQty(item, item.quantity + 1)"
                  :disabled="!isAvailable(item)"
                  aria-label="Tambah jumlah"
                  class="px-2.5 py-1 hover:bg-white/10 transition text-sm">+</button>
              </div>
              <span class="text-sm font-bold text-white font-mono tabular-nums w-28 text-right">Rp {{ formatPrice(item.price * item.quantity) }}</span>
              <button
                type="button"
                @click="removeItem(item)"
                aria-label="Hapus item dari keranjang"
                class="p-2 hover:bg-red-500/20 rounded-xl transition text-red-400"
              >
                <svg
                  aria-hidden="true"
                  class="w-4 h-4"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                  />
                </svg>
              </button>
            </div>
          </div>

          <div class="glass rounded-2xl p-6">
            <div class="flex items-center justify-between text-lg font-bold text-white mb-6">
              <span>Total</span>
              <span
                class="font-mono tabular-nums text-xl"
                style="color:var(--accent-bl);">Rp {{ formatPrice(cartTotal) }}</span>
            </div>
            <Link v-if="cart.items.every(isAvailable)" :href="route('checkout.index')" class="btn-kpop w-full text-center block py-3">
              Lanjut ke Checkout
            </Link>
            <button v-else type="button" disabled class="btn-kpop w-full py-3 opacity-50">Lanjut ke Checkout</button>
          </div>
        </div>

        <div v-else class="text-center py-20 space-y-4">
          <div class="w-14 h-14 mx-auto rounded-xl glass flex items-center justify-center">
            <svg
              aria-hidden="true"
              class="w-7 h-7"
              style="color:var(--accent-bl);"
              fill="none"
              stroke="currentColor"
              stroke-width="1.8"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"
              />
            </svg>
          </div>
          <p class="text-lg text-gray-400">Keranjang belanja kosong</p>
          <Link href="/#catalog" class="btn-kpop inline-block !w-auto px-6">Mulai Belanja</Link>
        </div>
      </div>
    </section>
  </CustomerLayout>
</template>

<script setup>
import { computed } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import CustomerLayout from '@/Layouts/CustomerLayout.vue';
import { showCartError } from '@/utils/cart';
import { formatPrice } from '@/utils/format';
import { itemImage as getItemImage } from '@/utils/productImage';

const props = defineProps({ cart: Object });

const isAvailable = (item) => item.product?.status === 'active';

const cartTotal = computed(() => {
  return (props.cart?.items || []).reduce((sum, item) => sum + item.price * item.quantity, 0);
});

const updateQty = (item, qty) => {
  if (qty < 1) return removeItem(item);
  router.patch(route('cart.update', item.id), { quantity: qty }, {
    preserveScroll: true,
    onError: showCartError,
  });
};

const removeItem = (item) => {
  router.delete(route('cart.remove', item.id), { preserveScroll: true });
};

const itemImage = (item) => getItemImage(item, 100);
</script>
