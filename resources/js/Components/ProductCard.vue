<template>
  <div class="p-card group relative flex flex-col justify-between transition-all duration-300 hover:-translate-y-1">
    <!-- Image & Overlay Actions -->
    <div class="relative overflow-hidden rounded-t-xl" style="aspect-ratio:3/4">
      <Link :href="href" class="block w-full h-full">
        <img :src="imageUrl" :alt="product.name" class="p-img w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
      </Link>

      <!-- Badge (SALE, NEW, HOT, LIMITED) -->
      <span v-if="badge" class="absolute top-2.5 left-2.5 tag shadow-md" :class="badgeCls">{{ badge }}</span>

      <!-- Discount Tag -->
      <span v-if="discount" class="absolute top-2.5 right-12 text-[9px] font-bold px-2 py-0.5 rounded-md shadow" style="background:rgba(251,191,36,.18);color:#fbbf24;backdrop-filter:blur(4px);border:1px solid rgba(251,191,36,.3)">
        -{{ discount }}%
      </span>

      <!-- Interactive Wishlist Heart Button -->
      <button @click.stop="toggleWishlist" type="button"
              class="absolute top-2.5 right-2.5 w-8 h-8 rounded-full flex items-center justify-center backdrop-blur-md transition-all duration-200 hover:scale-115 active:scale-95 shadow-lg"
              :style="isWishlisted ? 'background:rgba(255,133,161,.25);border:1px solid #FF85A1;' : 'background:rgba(11,25,41,.65);border:1px solid rgba(255,255,255,.1);'">
        <svg class="w-4 h-4 transition-colors" :fill="isWishlisted ? '#FF85A1' : 'none'" :stroke="isWishlisted ? '#FF85A1' : '#c8cdd3'" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
        </svg>
      </button>

      <!-- Bottom Quick Actions Bar (Slides Up on Desktop Hover) -->
      <div class="absolute bottom-2.5 left-2.5 right-2.5 flex items-center gap-1.5 opacity-0 group-hover:opacity-100 transition-all duration-200 translate-y-2 group-hover:translate-y-0">
        <button @click.stop="quickAddToCart" type="button" :disabled="isAdding"
                class="flex-1 py-2 px-3 rounded-xl text-[11px] font-bold uppercase tracking-wider transition-all duration-150 flex items-center justify-center gap-1.5 shadow-lg hover:brightness-110 active:scale-95"
                style="background:linear-gradient(135deg,rgba(137,207,240,.95),rgba(255,133,161,.95));color:#060d17;">
          <span v-if="isAdding" class="animate-spin text-xs">⏳</span>
          <span v-else>+ KERANJANG</span>
        </button>
        <button @click.stop="$emit('quick-view', product)" type="button" title="Lihat Cepat"
                class="w-8 h-8 rounded-xl flex items-center justify-center transition-all bg-[#0b1929]/80 backdrop-blur-md text-[#89CFF0] hover:bg-white/20 border border-white/10 shadow-lg">
          👁️
        </button>
      </div>

      <!-- Flash sale accent line -->
      <div v-if="isFlashSale" class="absolute bottom-0 left-0 right-0 h-1" style="background:linear-gradient(90deg,var(--bl),var(--pk));"></div>
    </div>

    <!-- Product Details -->
    <div class="p-3 sm:p-4 flex-1 flex flex-col justify-between">
      <div>
        <span class="text-[10px] font-bold tracking-widest uppercase" style="color:var(--bl)">
          {{ product.group || 'SEVENTEEN' }} · {{ product.category?.name || 'Merch' }}
        </span>
        <Link :href="href">
          <h3 class="text-xs sm:text-sm font-semibold mt-1 leading-snug line-clamp-2 hover:text-[#89CFF0] transition-colors">
            {{ product.name }}
          </h3>
        </Link>
        <div class="flex items-center gap-1 mt-1.5">
          <span v-for="s in 5" :key="s" :style="{ color: s <= Math.round(product.rating_avg || 5) ? '#fbbf24' : 'rgba(255,255,255,.15)', fontSize: '.7rem' }">★</span>
          <span class="text-[10px] ml-1" style="color:var(--ow);opacity:.5">({{ product.rating_count || 120 }})</span>
        </div>
      </div>

      <div class="flex items-center justify-between gap-2 mt-3 pt-2 border-t border-white/5">
        <div class="flex items-center gap-1.5 flex-wrap">
          <span class="font-mono text-xs sm:text-sm font-bold" style="color:var(--pk)">{{ formatPrice(sellingPrice) }}</span>
          <span v-if="product.sale_price" class="font-mono text-[10px] line-through" style="color:var(--ow);opacity:.4">{{ formatPrice(product.price) }}</span>
        </div>
        <button @click.stop="quickAddToCart" type="button"
                class="sm:hidden p-1.5 rounded-lg bg-pink-500/20 text-[#FF85A1] border border-pink-500/30 text-xs">
          +🛒
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';

const props = defineProps({
  product: Object,
  isFlashSale: { type: Boolean, default: false },
});

defineEmits(['quick-view']);

const page = usePage();
const isAdding = ref(false);
const isWishlisted = ref(false);

const formatPrice = (n) => 'Rp ' + Number(n).toLocaleString('id-ID');

const href = computed(() => route('products.show', props.product.slug));

const imageUrl = computed(() => {
  const p = props.product;
  if (p.images) {
    const imgs = typeof p.images === 'string' ? JSON.parse(p.images) : p.images;
    if (imgs && imgs.length > 0) return '/' + imgs[0];
  }
  return 'https://placehold.co/400x500/13243f/89CFF0?text=' + encodeURIComponent(p.name);
});

const sellingPrice = computed(() => props.product.sale_price || props.product.price);

const discount = computed(() => {
  const p = props.product;
  if (p.sale_price && p.price > p.sale_price) {
    return Math.round((1 - p.sale_price / p.price) * 100);
  }
  return 0;
});

const badge = computed(() => {
  if (props.product.is_flash_sale) return 'SALE';
  if (props.product.is_featured) return 'NEW';
  return '';
});

const badgeCls = computed(() => {
  return { SALE: 'tag-sale', NEW: 'tag-new', HOT: 'tag-hot', LIMITED: 'tag-lim' }[badge.value] || '';
});

// Quick Add to Cart
const quickAddToCart = () => {
  if (!page.props.auth.user) {
    router.visit(route('login'));
    return;
  }
  isAdding.value = true;
  router.post(route('cart.add'), {
    product_id: props.product.id,
    quantity: 1,
  }, {
    preserveScroll: true,
    onFinish: () => {
      isAdding.value = false;
      window.dispatchEvent(new CustomEvent('napiripu-toast', {
        detail: { message: `✨ ${props.product.name} berhasil ditambahkan ke keranjang!`, type: 'success' }
      }));
    },
  });
};

// Wishlist Handling via LocalStorage
const checkWishlist = () => {
  try {
    const raw = localStorage.getItem('napiripu_wishlist');
    if (raw) {
      const list = JSON.parse(raw);
      isWishlisted.value = list.some(item => item.id === props.product.id);
    }
  } catch (e) {
    isWishlisted.value = false;
  }
};

const toggleWishlist = () => {
  try {
    let list = [];
    const raw = localStorage.getItem('napiripu_wishlist');
    if (raw) list = JSON.parse(raw);

    const idx = list.findIndex(item => item.id === props.product.id);
    if (idx >= 0) {
      list.splice(idx, 1);
      isWishlisted.value = false;
      window.dispatchEvent(new CustomEvent('napiripu-toast', {
        detail: { message: `Dihapus dari wishlist.`, type: 'info' }
      }));
    } else {
      list.push({
        id: props.product.id,
        name: props.product.name,
        price: sellingPrice.value,
        group: props.product.group || 'SEVENTEEN',
        img: imageUrl.value,
      });
      isWishlisted.value = true;
      window.dispatchEvent(new CustomEvent('napiripu-toast', {
        detail: { message: `♥ ${props.product.name} disimpan ke wishlist!`, type: 'success' }
      }));
    }
    localStorage.setItem('napiripu_wishlist', JSON.stringify(list));
    window.dispatchEvent(new CustomEvent('napiripu-wishlist-updated'));
  } catch (e) {
    console.error(e);
  }
};

onMounted(() => {
  checkWishlist();
  window.addEventListener('napiripu-wishlist-updated', checkWishlist);
});
</script>
