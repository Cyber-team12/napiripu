<template>
  <CustomerLayout>
    <Head :title="product.name" />
    <section class="py-8 px-4">
      <div class="max-w-6xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
          <!-- Image Gallery -->
          <div>
            <div class="aspect-square rounded-xl overflow-hidden border border-white/10 mb-4">
              <img :src="mainImage" :alt="product.name" class="w-full h-full object-cover" />
            </div>
            <div v-if="allImages.length > 1" class="grid grid-cols-4 gap-2">
              <button v-for="(img, i) in allImages" :key="i" @click="selectedImage = i"
                class="aspect-square rounded-lg overflow-hidden border-2 transition"
                :class="selectedImage === i ? 'border-[#89CFF0]' : 'border-white/10'">
                <img :src="img" class="w-full h-full object-cover" />
              </button>
            </div>
          </div>

          <!-- Product Info -->
          <div>
            <p class="text-sm text-[#89CFF0] mb-1">{{ product.category?.name }}</p>
            <h1 class="text-2xl md:text-3xl font-bold font-display text-white mb-4">{{ product.name }}</h1>

            <div class="flex items-center gap-3 mb-4">
              <div class="flex items-center gap-1">
                <span class="text-yellow-400">★</span>
                <span class="text-sm text-white">{{ product.rating_avg || '0.0' }}</span>
                <span class="text-sm text-gray-400">({{ product.rating_count || 0 }} ulasan)</span>
              </div>
              <span class="text-gray-600">|</span>
              <span class="text-sm text-gray-400">{{ product.sold_count || 0 }} terjual</span>
            </div>

            <div class="flex items-baseline gap-3 mb-6">
              <span class="text-3xl font-bold text-[#FF85A1] font-mono">Rp {{ formatPrice(currentPrice) }}</span>
              <span v-if="product.sale_price" class="text-lg text-gray-500 line-through font-mono">Rp {{ formatPrice(product.price) }}</span>
              <span v-if="discountPercent > 0" class="bg-[#CD2E3A] text-white text-xs font-bold px-2 py-1 rounded">-{{ discountPercent }}%</span>
            </div>

            <div class="glass rounded-xl p-4 mb-6">
              <p class="text-sm text-gray-300 leading-relaxed">{{ product.description || 'Tidak ada deskripsi.' }}</p>
            </div>

            <!-- Stock -->
            <div class="flex items-center gap-2 mb-6">
              <span class="text-sm text-gray-400">Stok:</span>
              <span :class="product.stock > 0 ? 'text-green-400' : 'text-red-400'" class="text-sm font-semibold">
                {{ product.stock > 0 ? `${product.stock} tersedia` : 'Habis' }}
              </span>
            </div>

            <!-- Quantity -->
            <div class="flex items-center gap-4 mb-6" v-if="product.stock > 0">
              <span class="text-sm text-gray-400">Jumlah:</span>
              <div class="flex items-center border border-white/20 rounded-lg">
                <button @click="qty > 1 && qty--" class="px-3 py-2 hover:bg-white/10 transition">-</button>
                <span class="px-4 py-2 text-white font-mono">{{ qty }}</span>
                <button @click="qty < product.stock && qty++" class="px-3 py-2 hover:bg-white/10 transition">+</button>
              </div>
            </div>

            <!-- Add to Cart -->
            <div class="flex gap-3">
              <button @click="addToCart" :disabled="product.stock === 0 || adding"
                class="btn-kpop flex-1 flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                {{ adding ? 'Menambahkan...' : 'Tambah ke Keranjang' }}
              </button>
            </div>
          </div>
        </div>

        <!-- Related Products -->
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
import { Head, router } from '@inertiajs/vue3';
import CustomerLayout from '@/Layouts/CustomerLayout.vue';
import ProductCard from '@/Components/ProductCard.vue';

const props = defineProps({
  product: Object,
  relatedProducts: Array,
});

const qty = ref(1);
const adding = ref(false);
const selectedImage = ref(0);

const allImages = computed(() => {
  const imgs = props.product.images;
  if (imgs) {
    const parsed = typeof imgs === 'string' ? JSON.parse(imgs) : imgs;
    if (parsed && parsed.length > 0) return parsed.map(i => '/' + i);
  }
  return [`https://placehold.co/600x600/13243f/89CFF0?text=${encodeURIComponent(props.product.name.substring(0, 15))}`];
});

const mainImage = computed(() => allImages.value[selectedImage.value]);
const currentPrice = computed(() => props.product.sale_price || props.product.price);
const discountPercent = computed(() => {
  if (!props.product.sale_price) return 0;
  return Math.round((1 - props.product.sale_price / props.product.price) * 100);
});

const formatPrice = (price) => new Intl.NumberFormat('id-ID').format(price);

const addToCart = () => {
  adding.value = true;
  router.post(route('cart.add'), {
    product_id: props.product.id,
    quantity: qty.value,
  }, {
    onFinish: () => adding.value = false,
  });
};
</script>
