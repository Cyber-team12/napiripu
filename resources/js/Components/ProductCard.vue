<template>
  <div class="p-card group flex flex-col justify-between">
    <div class="relative overflow-hidden rounded-t-xl" style="aspect-ratio:3/4">
      <Link :href="href" class="block w-full h-full">
        <img :src="imageUrl" :alt="product.name" class="p-img w-full h-full object-cover" loading="lazy">
      </Link>

      <span v-if="badge" class="tag absolute top-2 left-2" :class="badgeCls">{{ badge }}</span>

      <span
        v-if="discount"
        class="absolute top-2 right-12 text-[9px] font-bold px-2 py-1 rounded-md backdrop-blur-sm tabular-nums"
        style="background:rgba(11,25,41,.78);color:#fbbf24"
      >
        -{{ discount }}%
      </span>

      <button
        @click.stop="toggleWishlist"
        type="button"
        :aria-label="isWishlisted ? 'Hapus dari wishlist' : 'Simpan ke wishlist'"
        :aria-pressed="isWishlisted"
        class="wh-btn absolute top-2 right-2 w-8 h-8 rounded-full flex items-center justify-center backdrop-blur-sm transition-all hover:scale-110"
        :class="{ active: isWishlisted }"
        style="background:rgba(11,25,41,.65)"
      >
        <svg
          aria-hidden="true"
          width="16"
          height="16"
          viewBox="0 0 24 24"
          :fill="isWishlisted ? 'var(--pk)' : 'none'"
          :stroke="isWishlisted ? 'var(--pk)' : '#f1f5f9'"
          stroke-width="2"
        >
          <path
            d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"
          />
        </svg>
      </button>

      <div class="p-quick absolute bottom-2 left-2 right-2">
        <button
          @click.stop="quickAddToCart"
          type="button"
          :disabled="isAdding"
          class="w-full py-2 rounded-lg text-[11px] font-bold tracking-wider uppercase backdrop-blur-sm transition-all hover:scale-[1.02] keep-dark-text shadow-md"
          style="background:linear-gradient(135deg,rgba(137,207,240,.92),rgba(255,133,161,.92));color:#060d17"
        >
          {{ isAdding ? 'MENAMBAH...' : '+ KERANJANG' }}
        </button>
      </div>
    </div>

    <div class="p-3 sm:p-4 flex-1 flex flex-col justify-between">
      <div>
        <span class="text-[10px] font-bold tracking-wider uppercase" style="color:var(--accent-bl)">
          {{ product.group || 'SEVENTEEN' }} · {{ product.category?.name || 'Merch' }}
        </span>
        <Link :href="href">
          <h3
            class="text-xs sm:text-sm font-semibold mt-1 leading-snug line-clamp-2 hover:text-[#89CFF0] transition-colors duration-150"
          >
            {{ product.name }}
          </h3>
        </Link>
        <div
          class="flex items-center gap-0.5 mt-1.5"
          :aria-label="`Rating ${Number(product.rating_avg || 0)} dari 5`"
        >
          <svg
            v-for="s in 5"
            :key="s"
            aria-hidden="true"
            class="w-3 h-3"
            viewBox="0 0 20 20"
            fill="currentColor"
            :class="s <= Math.round(Number(product.rating_avg || 0)) ? 'text-amber-400' : 'star-empty'"
          >
            <path
              d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"
            />
          </svg>
          <span
            class="text-[10px] ml-1 tabular-nums"
            style="color:var(--ow);opacity:.75">({{ Number(product.rating_count || 0) }})</span>
        </div>
      </div>

      <div class="flex items-center gap-2 mt-2">
        <span
          class="font-mono text-sm font-bold tabular-nums"
          style="color:var(--accent-pk)"
        >
          {{ formatPrice(sellingPrice) }}
        </span>
        <span
          v-if="product.sale_price"
          class="font-mono text-[11px] line-through tabular-nums"
          style="color:var(--ow);opacity:.65"
        >
          {{ formatPrice(product.price) }}
        </span>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { showCartError } from '@/utils/cart';
import { formatRupiah as formatPrice } from '@/utils/format';
import { discountPercentage, isActiveFlashSale } from '@/utils/productSale';

const props = defineProps({
  product: Object,
  isFlashSale: { type: Boolean, default: undefined },
});

defineEmits(['quick-view']);

const page = usePage();
const isAdding = ref(false);
const isWishlisted = ref(false);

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

const discount = computed(() => discountPercentage(props.product));

const badge = computed(() => {
  if (props.isFlashSale ?? isActiveFlashSale(props.product)) return 'SALE';
  if (props.product.is_featured) return 'NEW';
  return '';
});

const badgeCls = computed(() => {
  return { SALE: 'tag-sale', NEW: 'tag-new', HOT: 'tag-hot', LIMITED: 'tag-lim' }[badge.value] || '';
});

const quickAddToCart = () => {
  if (!page.props.auth.user) {
    router.visit(route('login'));
    return;
  }
  isAdding.value = true;
  router.post(
    route('cart.add'),
    {
      product_id: props.product.id,
      quantity: 1,
    },
    {
      preserveScroll: true,
      onError: showCartError,
      onSuccess: () => {
        window.dispatchEvent(
          new CustomEvent('napiripu-toast', {
            detail: {
              message: `"${props.product.name}" berhasil ditambahkan ke keranjang!`,
              type: 'success',
              actionHref: route('cart.index'),
              actionLabel: 'Lihat Keranjang',
            },
          }),
        );
      },
      onFinish: () => {
        isAdding.value = false;
      },
    },
  );
};

const checkWishlist = () => {
  try {
    const raw = localStorage.getItem('napiripu_wishlist');
    if (raw) {
      const list = JSON.parse(raw);
      isWishlisted.value = list.some((item) => item.id === props.product.id);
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

    const idx = list.findIndex((item) => item.id === props.product.id);
    if (idx >= 0) {
      list.splice(idx, 1);
      isWishlisted.value = false;
      window.dispatchEvent(
        new CustomEvent('napiripu-toast', {
          detail: { message: `Dihapus dari wishlist.`, type: 'info' },
        }),
      );
    } else {
      list.push({
        id: props.product.id,
        name: props.product.name,
        price: sellingPrice.value,
        group: props.product.group || 'SEVENTEEN',
        img: imageUrl.value,
      });
      isWishlisted.value = true;
      window.dispatchEvent(
        new CustomEvent('napiripu-toast', {
          detail: { message: `${props.product.name} disimpan ke wishlist.`, type: 'success' },
        }),
      );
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

onUnmounted(() => {
  window.removeEventListener('napiripu-wishlist-updated', checkWishlist);
});
</script>
