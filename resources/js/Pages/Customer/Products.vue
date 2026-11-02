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
            <input v-model="searchInput" @keyup.enter="applyFilters" type="text" placeholder="Cari nama produk..."
              class="bg-white/10 border border-white/20 rounded-xl px-4 py-2 text-sm text-white placeholder-gray-400 focus:outline-none focus:border-[#89CFF0] w-48 sm:w-64" />
            <select v-model="sortBy" @change="applyFilters"
              class="bg-[#0b1929] border border-white/20 rounded-xl px-3 py-2 text-sm text-white focus:outline-none focus:border-[#89CFF0]">
              <option value="">Urutkan</option>
              <option value="newest">Terbaru</option>
              <option value="price_asc">Harga Terendah</option>
              <option value="price_desc">Harga Tertinggi</option>
              <option value="popular">Terpopuler</option>
            </select>
          </div>
        </div>

        <!-- Category Tabs -->
        <div class="flex flex-wrap gap-2 mb-8">
          <button @click="filterCategory(null)" class="category-tab" :class="{ active: !selectedCategory }">Semua Kategori</button>
          <button v-for="cat in categories" :key="cat.id" @click="filterCategory(cat.slug)"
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

        <div v-if="products.data.length === 0" class="text-center py-20 text-gray-400">
          <p class="text-4xl mb-4">🔍</p>
          <p class="text-lg">Tidak ada produk ditemukan</p>
          <button @click="resetFilters" class="mt-4 px-4 py-2 rounded-xl text-xs font-bold bg-white/10 text-white hover:bg-white/20">
            Reset Pencarian
          </button>
        </div>

        <!-- Pagination -->
        <div v-if="products.links?.length > 3" class="flex justify-center gap-2 mt-10">
          <template v-for="link in products.links" :key="link.label">
            <Link v-if="link.url" :href="link.url" class="px-3.5 py-1.5 rounded-xl text-xs transition"
              :class="link.active ? 'bg-gradient-to-r from-[#89CFF0] to-[#FF85A1] text-[#060d17] font-bold shadow' : 'bg-white/10 text-gray-300 hover:bg-white/20'"
              v-html="link.label" />
            <span v-else class="px-3.5 py-1.5 text-xs text-gray-600" v-html="link.label" />
          </template>
        </div>
      </div>
    </section>

    <!-- ═══ QUICK VIEW MODAL ═══ -->
    <div v-if="quickViewProduct" class="fixed inset-0 z-50 bg-black/85 backdrop-blur-md flex items-center justify-center p-4" @click.self="quickViewProduct = null">
      <div class="glass-dark rounded-3xl p-6 sm:p-8 w-full max-w-2xl shadow-2xl border border-white/20 animate-fadeIn relative max-h-[90vh] overflow-y-auto">
        <button @click="quickViewProduct = null" class="absolute top-4 right-4 text-gray-400 hover:text-white p-2">✕</button>

        <div class="grid sm:grid-cols-2 gap-6 items-center">
          <div class="relative rounded-2xl overflow-hidden aspect-square border border-white/10">
            <img :src="getProductImage(quickViewProduct)" :alt="quickViewProduct.name" class="w-full h-full object-cover">
          </div>
          <div class="space-y-3">
            <span class="text-[10px] font-bold tracking-widest uppercase text-[#89CFF0]">
              {{ quickViewProduct.group || 'SEVENTEEN' }} · {{ quickViewProduct.category?.name || 'Merch' }}
            </span>
            <h3 class="text-lg font-bold text-white leading-tight">{{ quickViewProduct.name }}</h3>
            
            <div class="flex items-center gap-2">
              <span class="font-mono text-xl font-bold text-[#FF85A1]">
                {{ formatPrice(quickViewProduct.sale_price || quickViewProduct.price) }}
              </span>
              <span v-if="quickViewProduct.sale_price" class="font-mono text-xs line-through text-gray-500">
                {{ formatPrice(quickViewProduct.price) }}
              </span>
            </div>

            <p class="text-xs text-gray-300 leading-relaxed">
              {{ quickViewProduct.description || 'Merchandise official & fanmade premium dengan akrilik berkualitas tinggi dan finishing laser anti gores.' }}
            </p>

            <div class="pt-3 border-t border-white/10 flex items-center gap-3">
              <div class="flex items-center border border-white/10 rounded-xl bg-[#060d17]">
                <button @click="modalQty = Math.max(1, modalQty - 1)" class="px-3 py-1.5 text-sm text-gray-400 hover:text-white">−</button>
                <span class="px-2 text-xs font-mono font-bold">{{ modalQty }}</span>
                <button @click="modalQty++" class="px-3 py-1.5 text-sm text-gray-400 hover:text-white">+</button>
              </div>
              <button @click="modalAddToCart"
                      class="flex-1 py-2.5 rounded-xl font-bold text-xs bg-gradient-to-r from-[#89CFF0] to-[#FF85A1] text-[#060d17] hover:scale-105 transition shadow-lg">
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
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import CustomerLayout from '@/Layouts/CustomerLayout.vue';
import ProductCard from '@/Components/ProductCard.vue';

const props = defineProps({
  products: Object,
  categories: Array,
  filters: Object,
});

const page = usePage();
const searchInput = ref(props.filters?.search || '');
const sortBy = ref(props.filters?.sort || '');
const selectedCategory = ref(props.filters?.category || null);

// Quick View State
const quickViewProduct = ref(null);
const modalQty = ref(1);

const applyFilters = () => {
  router.get(route('products.index'), {
    search: searchInput.value || undefined,
    sort: sortBy.value || undefined,
    category: selectedCategory.value || undefined,
  }, { preserveState: true });
};

const filterCategory = (slug) => {
  selectedCategory.value = slug;
  applyFilters();
};

const resetFilters = () => {
  searchInput.value = '';
  sortBy.value = '';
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
  router.post(route('cart.add'), {
    product_id: quickViewProduct.value.id,
    quantity: modalQty.value,
  }, {
    preserveScroll: true,
    onFinish: () => {
      const name = quickViewProduct.value.name;
      quickViewProduct.value = null;
      window.dispatchEvent(new CustomEvent('napiripu-toast', {
        detail: { message: `✨ ${name} (${modalQty.value}x) ditambahkan ke keranjang!`, type: 'success' }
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
