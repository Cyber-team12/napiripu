<template>
  <CustomerLayout>
    <Head title="Katalog Produk K-Pop - NAPIRIPU" />
    <section class="py-10 px-4">
      <div class="max-w-7xl mx-auto">
        <!-- Header & Filters -->
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 mb-8">
          <div>
            <h1 class="text-3xl font-bold font-display text-white">Katalog Produk SEVENTEEN</h1>
            <p class="text-xs text-gray-400 mt-1">Jelajahi {{ products.total || products.data.length }} merchandise official & fanmade eksklusif</p>
          </div>
          <div class="flex items-center gap-3 flex-wrap">
            <label for="catalogSearch" class="sr-only">Cari nama produk</label>
            <input id="catalogSearch" v-model="searchInput" @keyup.enter="applyFilters" type="text" placeholder="Cari nama produk..."
              class="inp !w-48 sm:!w-64 !py-2 min-h-[38px]" />
            <label for="catalogSort" class="sr-only">Urutkan produk</label>
            <select id="catalogSort" v-model="sortBy" @change="applyFilters"
              class="text-sm px-3 py-2 rounded-lg border outline-none !w-auto min-w-[148px] min-h-[38px]">
              <option value="default">Urutkan</option>
              <option value="newest">Terbaru</option>
              <option value="price_asc">Harga Terendah</option>
              <option value="price_desc">Harga Tertinggi</option>
              <option value="popular">Terpopuler</option>
            </select>
          </div>
        </div>

        <!-- Category Tabs -->
        <div class="flex flex-wrap gap-2 mb-8">
          <button type="button" @click="filterCategory(null)" class="category-tab" :class="{ active: !selectedCategory }">Semua Kategori</button>
          <button v-for="cat in categories" :key="cat.id" type="button" @click="filterCategory(cat.slug)"
            class="category-tab" :class="{ active: selectedCategory === cat.slug }">
            {{ cat.name }}
          </button>
        </div>

        <!-- Products Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-5">
          <ProductCard v-for="product in products.data" :key="product.id"
                       :product="product"
                       @quick-view="openQuickView" />
        </div>

        <div v-if="products.data.length === 0" class="text-center py-20 text-gray-400 space-y-3">
          <div class="w-14 h-14 mx-auto rounded-full glass flex items-center justify-center">
            <svg aria-hidden="true" class="w-6 h-6" style="color:var(--accent-bl);" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
              <circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="m21 21-4.3-4.3"/>
            </svg>
          </div>
          <p class="text-base font-medium">Tidak ada produk ditemukan</p>
          <button type="button" @click="resetFilters" class="px-4 py-2 rounded-xl text-xs font-bold border border-white/15 text-white hover:bg-white/10 transition">
            Reset Pencarian
          </button>
        </div>

        <!-- Pagination -->
        <div v-if="products.links?.length > 3" class="mt-10 flex justify-center">
          <AdminPagination :paginator="products" variant="customer" />
        </div>
      </div>
    </section>

    <!-- ═══ QUICK VIEW MODAL ═══ -->
    <div v-if="quickViewProduct" class="fixed inset-0 z-50 bg-black/80 backdrop-blur-md flex items-center justify-center p-4" @click.self="quickViewProduct = null">
      <div role="dialog" aria-modal="true" aria-labelledby="productsQuickViewTitle"
           class="glass-dark rounded-3xl p-6 sm:p-8 w-full max-w-2xl shadow-2xl border border-white/15 animate-fadeIn relative max-h-[90vh] overflow-y-auto">
        <button type="button" @click="quickViewProduct = null" aria-label="Tutup pratinjau produk" class="absolute top-4 right-4 text-gray-400 hover:text-white p-2 rounded-lg transition">
          <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>

        <div class="grid sm:grid-cols-2 gap-6 items-center">
          <div class="relative rounded-2xl overflow-hidden aspect-square border border-white/10">
            <img :src="getProductImage(quickViewProduct)" :alt="quickViewProduct.name" class="w-full h-full object-cover">
          </div>
          <div class="space-y-3">
            <span class="text-[10px] font-bold tracking-widest uppercase" style="color:var(--accent-bl);">
              {{ quickViewProduct.group || 'SEVENTEEN' }} · {{ quickViewProduct.category?.name || 'Merch' }}
            </span>
            <h3 id="productsQuickViewTitle" class="text-lg font-bold text-white leading-tight">{{ quickViewProduct.name }}</h3>
            
            <div class="flex items-center gap-2">
              <span class="font-mono tabular-nums text-xl font-bold" style="color:var(--accent-pk);">
                {{ formatPrice(quickViewProduct.sale_price || quickViewProduct.price) }}
              </span>
              <span v-if="quickViewProduct.sale_price" class="font-mono tabular-nums text-xs line-through text-gray-500">
                {{ formatPrice(quickViewProduct.price) }}
              </span>
            </div>

            <p class="text-xs text-gray-300 leading-relaxed">
              {{ quickViewProduct.description || 'Merchandise fanmade dengan hasil cetak rapi dan bahan awet untuk koleksi harian.' }}
            </p>

            <div class="pt-3 border-t border-white/10 flex items-center gap-3">
              <div class="flex items-center border border-white/15 rounded-xl" style="background:var(--bg);">
                <button type="button" @click="modalQty = Math.max(1, modalQty - 1)" aria-label="Kurangi jumlah" class="px-3 py-1.5 text-sm text-gray-400 hover:text-white">−</button>
                <span class="px-2 text-xs font-mono tabular-nums font-bold">{{ modalQty }}</span>
                <button type="button" @click="modalQty++" aria-label="Tambah jumlah" class="px-3 py-1.5 text-sm text-gray-400 hover:text-white">+</button>
              </div>
              <button type="button" @click="modalAddToCart"
                      class="flex-1 py-2.5 px-4 rounded-xl bg-gradient-to-r from-[#89CFF0] to-[#FF85A1] text-[#060d17] keep-dark-text font-bold text-xs tracking-wider uppercase hover:scale-[1.02] transition-all shadow-lg">
                + Tambah Keranjang
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </CustomerLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, router, usePage } from '@inertiajs/vue3';
import CustomerLayout from '@/Layouts/CustomerLayout.vue';
import ProductCard from '@/Components/ProductCard.vue';
import AdminPagination from '@/Components/AdminPagination.vue';
import { useEscapeKey } from '@/composables/useEscapeKey';

const props = defineProps({
  products: Object,
  categories: Array,
  filters: Object,
});

const page = usePage();
const searchInput = ref(typeof props.filters?.search === 'string' ? props.filters.search : '');
const sortBy = ref(typeof props.filters?.sort === 'string' && props.filters.sort ? props.filters.sort : 'default');
const selectedCategory = ref(typeof props.filters?.category === 'string' && props.filters.category ? props.filters.category : null);

// Quick View State
const quickViewProduct = ref(null);
const modalQty = ref(1);

useEscapeKey(() => !!quickViewProduct.value, () => { quickViewProduct.value = null; });

const applyFilters = () => {
  router.get(route('products.index'), {
    search: searchInput.value || undefined,
    sort: sortBy.value && sortBy.value !== 'default' ? sortBy.value : undefined,
    category: selectedCategory.value || undefined,
  }, { preserveState: true });
};

const filterCategory = (slug) => {
  selectedCategory.value = slug;
  applyFilters();
};

const resetFilters = () => {
  searchInput.value = '';
  sortBy.value = 'default';
  selectedCategory.value = null;
  applyFilters();
};

const openQuickView = (prod) => {
  quickViewProduct.value = prod;
  modalQty.value = 1;
};

const modalAddToCart = () => {
  if (!page.props.auth.user) {
    router.visit(route('login'));
    return;
  }
  const addedName = quickViewProduct.value?.name || 'Produk';
  const addedQty = modalQty.value;
  router.post(route('cart.add'), {
    product_id: quickViewProduct.value.id,
    quantity: addedQty,
  }, {
    preserveScroll: true,
    onSuccess: () => {
      quickViewProduct.value = null;
      window.dispatchEvent(new CustomEvent('napiripu-toast', {
        detail: {
          message: `"${addedName}" (${addedQty}x) ditambahkan ke keranjang!`,
          type: 'success',
          actionHref: route('cart.index'),
          actionLabel: 'Lihat Keranjang',
        }
      }));
    },
  });
};

const formatPrice = (n) => 'Rp ' + Number(n).toLocaleString('id-ID');

const getProductImage = (product) => {
  if (product?.images) {
    const imgs = typeof product.images === 'string' ? JSON.parse(product.images) : product.images;
    if (imgs && imgs.length > 0) return '/' + imgs[0];
  }
  return '/images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Birthday Edition/id-11134207-81ztg-mfc49bp9soi171@resize_w900_nl.webp';
};
</script>
