<template>
  <CustomerLayout>
    <Head :title="product.name" />
    <section class="py-8 px-4">
      <div class="max-w-6xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
          <div>
            <div class="aspect-square rounded-2xl overflow-hidden border border-white/10 mb-4 glass-card p-1">
              <img :src="mainImage" :alt="product.name" class="w-full h-full object-cover rounded-xl" />
            </div>
            <div v-if="allImages.length > 1" class="grid grid-cols-4 gap-2">
              <button
                v-for="(img, i) in allImages"
                :key="i"
                type="button"
                @click="selectedImage = i"
                :aria-label="'Pilih gambar ' + (i + 1)"
                class="aspect-square rounded-xl overflow-hidden border-2 transition-all duration-200 hover:scale-105"
                :class="selectedImage === i ? 'border-[#89CFF0]' : 'border-white/10'"
              >
                <img
                  :src="img"
                  :alt="product.name + ' - foto ' + (i + 1)"
                  class="w-full h-full object-cover"
                />
              </button>
            </div>
          </div>

          <div>
            <p class="text-sm font-medium mb-1" style="color:var(--accent-bl);">{{ product.category?.name }}</p>
            <h1 class="text-2xl md:text-3xl font-bold font-display text-white mb-4">{{ product.name }}</h1>

            <div class="flex items-center gap-3 mb-4">
              <div class="flex items-center gap-1.5">
                <svg
                  aria-hidden="true"
                  class="w-4 h-4 text-amber-400"
                  fill="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"
                  />
                </svg>
                <span class="text-sm font-mono tabular-nums text-white">{{ product.rating_avg || '0.0' }}</span>
                <span class="text-sm text-gray-400 tabular-nums">({{ product.rating_count || 0 }} ulasan)</span>
              </div>
              <span class="text-gray-600" aria-hidden="true">|</span>
              <span class="text-sm text-gray-400 tabular-nums">{{ product.sold_count || 0 }} terjual</span>
            </div>

            <div class="flex items-baseline gap-3 mb-6">
              <span
                class="text-3xl font-bold font-mono tabular-nums"
                style="color:var(--accent-pk);">Rp {{ formatPrice(currentPrice) }}</span>
              <span
                v-if="product.sale_price"
                class="text-lg text-gray-500 line-through font-mono tabular-nums">Rp {{ formatPrice(product.price) }}</span>
              <span
                v-if="discountPercent > 0"
                class="bg-[#CD2E3A] text-white keep-white text-xs font-bold px-2 py-1 rounded tabular-nums">-{{ discountPercent }}%</span>
            </div>

            <div class="glass rounded-xl p-4 mb-6">
              <p class="text-sm text-gray-300 leading-relaxed">{{ product.description || 'Tidak ada deskripsi.' }}</p>
            </div>

            <div class="flex items-center gap-2 mb-6">
              <span class="text-sm text-gray-400">Stok:</span>
              <span
                :class="product.stock > 0 ? 'text-emerald-500' : 'text-red-500'"
                class="text-sm font-semibold tabular-nums"
              >
                {{ product.stock > 0 ? `${product.stock} tersedia` : 'Habis' }}
              </span>
            </div>

            <div class="flex items-center gap-4 mb-6" v-if="product.stock > 0">
              <span class="text-sm text-gray-400">Jumlah:</span>
              <div class="flex items-center border border-white/15 rounded-lg">
                <button
                  type="button"
                  @click="qty > 1 && qty--"
                  aria-label="Kurangi jumlah"
                  class="px-3 py-2 hover:bg-white/10 transition-colors duration-150">-</button>
                <span class="px-4 py-2 text-white font-mono tabular-nums">{{ qty }}</span>
                <button
                  type="button"
                  @click="qty < product.stock && qty++"
                  aria-label="Tambah jumlah"
                  class="px-3 py-2 hover:bg-white/10 transition-colors duration-150">+</button>
              </div>
            </div>

            <div class="flex gap-3">
              <button
                type="button"
                @click="addToCart"
                :disabled="product.stock === 0 || adding"
                class="btn-kpop flex-1 flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed"
              >
                <svg
                  aria-hidden="true"
                  class="w-5 h-5"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"
                  />
                </svg>
                {{ adding ? 'Menambahkan...' : 'Tambah ke Keranjang' }}
              </button>
            </div>
          </div>
        </div>

        <div v-if="relatedProducts.length > 0" class="mt-16">
          <h2 class="text-xl font-bold font-display text-white mb-6">Produk Terkait</h2>
          <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <ProductCard v-for="p in relatedProducts" :key="p.id" :product="p" />
          </div>
        </div>
      </div>
    </section>
  </CustomerLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Head, router, usePage } from '@inertiajs/vue3';
import CustomerLayout from '@/Layouts/CustomerLayout.vue';
import ProductCard from '@/Components/ProductCard.vue';
import { showCartError } from '@/utils/cart';
import { formatPrice } from '@/utils/format';

const props = defineProps({
  product: Object,
  relatedProducts: Array,
});

const page = usePage();
const qty = ref(1);
const adding = ref(false);
const selectedImage = ref(0);

const allImages = computed(() => {
  const imgs = props.product.images;
  if (imgs) {
    const parsed = typeof imgs === 'string' ? JSON.parse(imgs) : imgs;
    if (parsed && parsed.length > 0) return parsed.map((i) => '/' + i);
  }
  return [
    `https://placehold.co/600x600/13243f/89CFF0?text=${encodeURIComponent(props.product.name.substring(0, 15))}`,
  ];
});

const mainImage = computed(() => allImages.value[selectedImage.value]);
const currentPrice = computed(() => props.product.sale_price || props.product.price);
const discountPercent = computed(() => {
  if (!props.product.sale_price) return 0;
  return Math.round((1 - props.product.sale_price / props.product.price) * 100);
});

const addToCart = () => {
  if (!page.props.auth.user) {
    router.visit(route('login'));
    return;
  }

  adding.value = true;
  const addedQty = qty.value;
  router.post(
    route('cart.add'),
    {
      product_id: props.product.id,
      quantity: addedQty,
    },
    {
      preserveScroll: true,
      onError: showCartError,
      onSuccess: () => {
        window.dispatchEvent(
          new CustomEvent('napiripu-toast', {
            detail: {
              message: `"${props.product.name}" (${addedQty}x) berhasil ditambahkan ke keranjang!`,
              type: 'success',
              actionHref: route('cart.index'),
              actionLabel: 'Lihat Keranjang',
            },
          }),
        );
      },
      onFinish: () => {
        adding.value = false;
      },
    },
  );
};
</script>
