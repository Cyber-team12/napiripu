<template>
  <AdminLayout title="Produk">
    <Head title="Admin - Produk" />

    <!-- Toolbar -->
    <div class="report-toolbar mb-4">
      <div class="flex items-center gap-2 flex-wrap">
        <input v-model="search" @input="debounceFilter" type="text" class="inp" placeholder="Cari produk / grup..." style="max-width:240px" />
        <select v-model="filterCategory" @change="applyFilter" class="inp" style="max-width:180px">
          <option value="">Semua Kategori</option>
          <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
        </select>
      </div>
      <button class="btn-r" @click="openAddModal">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Produk
      </button>
    </div>

    <!-- Products Table -->
    <div class="card overflow-x-auto mb-6">
      <table class="tbl">
        <thead>
          <tr>
            <th>ID</th>
            <th>Produk</th>
            <th>Grup</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Terjual</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="p in products.data" :key="p.id">
            <td class="font-mono">{{ p.id }}</td>
            <td>
              <div class="flex items-center gap-2.5">
                <img :src="productImage(p)" class="w-9 h-9 rounded-lg object-cover flex-shrink-0 border border-white/10" />
                <div>
                  <span class="font-semibold text-white block">{{ p.name }}</span>
                  <span v-if="p.badge" class="bdg bdg-pk mt-0.5">{{ p.badge }}</span>
                </div>
              </div>
            </td>
            <td style="color:var(--pk)" class="font-medium">{{ p.group_name || 'SEVENTEEN' }}</td>
            <td>{{ p.category?.name || '-' }}</td>
            <td class="font-mono">
              <div>Rp {{ formatPrice(p.price) }}</div>
              <div v-if="p.sale_price && p.sale_price < p.price" class="text-[10px] line-through text-gray-500">
                Rp {{ formatPrice(p.price) }}
              </div>
            </td>
            <td class="font-mono" :style="{ color: stockColor(p.stock) }">{{ p.stock }}</td>
            <td class="font-mono">{{ p.sold_count || 0 }}</td>
            <td>
              <span v-if="p.is_preorder" class="bdg bdg-pu">PRE-ORDER</span>
              <span v-else-if="p.status === 'active'" class="bdg bdg-ok">Active</span>
              <span v-else class="bdg bdg-er">Inactive</span>
            </td>
            <td>
              <div class="flex items-center gap-1">
                <button class="btn-i" @click="openEditModal(p)" title="Edit">
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                </button>
                <button class="btn-i" @click="toggleStatus(p)" :title="p.status === 'active' ? 'Nonaktifkan' : 'Aktifkan'">
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path v-if="p.status === 'active'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                    <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                  </svg>
                </button>
                <button class="btn-i" @click="deleteProduct(p)" title="Hapus">
                  <svg class="w-3.5 h-3.5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </button>
              </div>
            </td>
          </tr>
          <tr v-if="!products.data || products.data.length === 0">
            <td colspan="9" class="py-8 text-center text-gray-500">Tidak ada produk ditemukan</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div v-if="products.links?.length > 3" class="flex justify-center gap-1.5 mt-4">
      <template v-for="(link, i) in products.links" :key="i">
        <Link v-if="link.url" :href="link.url" class="px-3 py-1.5 rounded-lg text-xs transition"
          :class="link.active ? 'bg-gradient-to-r from-[#89CFF0] to-[#FF85A1] text-[#060d17] font-bold' : 'bg-white/5 text-gray-300 hover:bg-white/10'"
          v-html="link.label" />
        <span v-else class="px-3 py-1.5 text-xs text-gray-600" v-html="link.label"></span>
      </template>
    </div>

    <!-- Product Form Modal -->
    <div v-if="showModal" class="modal-overlay open" @click.self="showModal = false">
      <div class="modal-box max-w-xl">
        <div class="p-6">
          <h3 class="font-display text-lg font-bold uppercase mb-4 text-white">
            {{ isEditing ? 'Edit Produk' : 'Tambah Produk Baru' }}
          </h3>

          <form @submit.prevent="saveProduct" class="space-y-3">
            <div class="grid sm:grid-cols-2 gap-3">
              <div class="sm:col-span-2">
                <label class="lbl">Nama Produk *</label>
                <input v-model="form.name" class="inp" placeholder="cth: Keychain Acrylic BabyTEEN Set" required />
              </div>
              <div>
                <label class="lbl">Grup K-Pop</label>
                <input v-model="form.group_name" class="inp" placeholder="SEVENTEEN" />
              </div>
              <div>
                <label class="lbl">Kategori *</label>
                <select v-model="form.category_id" class="inp" required>
                  <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                </select>
              </div>
              <div>
                <label class="lbl">Harga (Rp) *</label>
                <input v-model.number="form.price" type="number" class="inp" min="0" required />
              </div>
              <div>
                <label class="lbl">Harga Asli / Coret (Rp)</label>
                <input v-model.number="form.sale_price" type="number" class="inp" min="0" placeholder="0 jika tidak diskon" />
              </div>
              <div>
                <label class="lbl">Stok *</label>
                <input v-model.number="form.stock" type="number" class="inp" min="0" required />
              </div>
              <div>
                <label class="lbl">Varian</label>
                <input v-model="form.variant" class="inp" placeholder="cth: Acrylic Set / Random" />
              </div>
              <div>
                <label class="lbl">Berat</label>
                <input v-model="form.weight" class="inp" placeholder="cth: 100g" />
              </div>
              <div>
                <label class="lbl">Dimensi (cm)</label>
                <input v-model="form.dimensions" class="inp" placeholder="cth: 8x5x2" />
              </div>
              <div>
                <label class="lbl">Status</label>
                <select v-model="form.status" class="inp">
                  <option value="active">Active</option>
                  <option value="inactive">Inactive</option>
                </select>
              </div>
              <div>
                <label class="lbl">Pre-Order</label>
                <select v-model="form.is_preorder" class="inp">
                  <option :value="false">Tidak</option>
                  <option :value="true">Ya</option>
                </select>
              </div>
              <div>
                <label class="lbl">Badge</label>
                <select v-model="form.badge" class="inp">
                  <option value="">Tanpa Badge</option>
                  <option value="SALE">SALE</option>
                  <option value="NEW">NEW</option>
                  <option value="HOT">HOT</option>
                  <option value="LIMITED">LIMITED</option>
                </select>
              </div>
              <div class="sm:col-span-2">
                <label class="lbl">Path Gambar (relatif ke root)</label>
                <input v-model="form.image_path" class="inp" placeholder="cth: images/Shopee (Dijual)/SEVENTEEN.../file.webp" />
              </div>
            </div>

            <div class="flex gap-2 pt-4">
              <button type="submit" class="btn-r flex-1 justify-center" :disabled="form.processing">
                {{ form.processing ? 'Menyimpan...' : 'Simpan Produk' }}
              </button>
              <button type="button" class="btn-g flex-1 justify-center" @click="showModal = false">
                Batal
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
  products: Object,
  categories: Array,
  filters: Object,
});

const search = ref(props.filters?.search || '');
const filterCategory = ref(props.filters?.category || '');
const showModal = ref(false);
const isEditing = ref(false);
const editingId = ref(null);

let searchTimeout = null;
const debounceFilter = () => {
  clearTimeout(searchTimeout);
  searchTimeout = setTimeout(applyFilter, 300);
};

const applyFilter = () => {
  router.get(route('admin.products.index'), {
    search: search.value || undefined,
    category: filterCategory.value || undefined,
  }, { preserveState: true, replace: true });
};

const formatPrice = (p) => new Intl.NumberFormat('id-ID').format(p || 0);

const stockColor = (sk) => {
  if (sk === 0) return 'var(--rh, #FF2D55)';
  if (sk <= 15) return 'var(--wa, #f59e0b)';
  return '#4ade80';
};

const productImage = (p) => {
  if (p.images) {
    const imgs = typeof p.images === 'string' ? JSON.parse(p.images) : p.images;
    if (Array.isArray(imgs) && imgs.length > 0) return '/' + imgs[0];
  }
  if (p.thumbnail) {
    return p.thumbnail.startsWith('http') ? p.thumbnail : (p.thumbnail.startsWith('images/') ? '/' + p.thumbnail : `/storage/${p.thumbnail}`);
  }
  return 'https://placehold.co/40x40/13243f/89CFF0?text=P';
};

const form = useForm({
  name: '',
  category_id: props.categories?.[0]?.id || 1,
  group_name: 'SEVENTEEN',
  price: 50000,
  sale_price: 0,
  stock: 50,
  weight: '100g',
  dimensions: '8x5x2',
  variant: '',
  status: 'active',
  is_preorder: false,
  badge: '',
  image_path: '',
});

const openAddModal = () => {
  isEditing.value = false;
  editingId.value = null;
  form.reset();
  form.category_id = props.categories?.[0]?.id || 1;
  showModal.value = true;
};

const openEditModal = (p) => {
  isEditing.value = true;
  editingId.value = p.id;
  let imgPath = '';
  if (p.images) {
    const imgs = typeof p.images === 'string' ? JSON.parse(p.images) : p.images;
    if (Array.isArray(imgs) && imgs.length > 0) imgPath = imgs[0];
  }
  form.name = p.name;
  form.category_id = p.category_id;
  form.group_name = p.group_name || 'SEVENTEEN';
  form.price = p.price;
  form.sale_price = p.sale_price || 0;
  form.stock = p.stock;
  form.weight = p.weight ? p.weight + 'g' : '100g';
  form.dimensions = p.dimensions || '8x5x2';
  form.variant = p.variant || '';
  form.status = p.status || 'active';
  form.is_preorder = !!p.is_preorder;
  form.badge = p.badge || '';
  form.image_path = imgPath;
  showModal.value = true;
};

const saveProduct = () => {
  if (isEditing.value) {
    form.put(route('admin.products.update', editingId.value), {
      onSuccess: () => { showModal.value = false; },
    });
  } else {
    form.post(route('admin.products.store'), {
      onSuccess: () => { showModal.value = false; },
    });
  }
};

const toggleStatus = (p) => {
  const newStatus = p.status === 'active' ? 'inactive' : 'active';
  router.put(route('admin.products.update', p.id), {
    name: p.name,
    category_id: p.category_id,
    price: p.price,
    stock: p.stock,
    status: newStatus,
  }, { preserveScroll: true });
};

const deleteProduct = (p) => {
  if (confirm(`Hapus produk "${p.name}"?`)) {
    router.delete(route('admin.products.destroy', p.id), { preserveScroll: true });
  }
};
</script>
