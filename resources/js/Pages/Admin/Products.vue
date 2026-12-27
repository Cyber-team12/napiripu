<template>
  <AdminLayout title="Produk">
    <Head title="Admin - Produk" />

    <div class="report-toolbar mb-4">
      <div class="flex items-center gap-2.5 flex-wrap w-full sm:w-auto">
        <div class="inp-icon-wrap w-full sm:w-64">
          <span class="inp-icon-left">
            <MagnifyingGlassIcon aria-hidden="true" class="w-4 h-4" />
          </span>
          <label for="adm-prod-search" class="sr-only">Cari produk atau SKU</label>
          <input
            id="adm-prod-search"
            v-model="search"
            @input="debounceFilter"
            type="text"
            class="inp inp-icon !w-full h-[42px]"
            placeholder="Cari produk / SKU..."
          />
        </div>
        <div class="inp-icon-wrap w-full sm:w-52">
          <span class="inp-icon-left">
            <FunnelIcon aria-hidden="true" class="w-4 h-4" />
          </span>
          <label for="adm-prod-cat" class="sr-only">Filter kategori produk</label>
          <select
            id="adm-prod-cat"
            v-model="filterCategory"
            @change="applyFilter"
            class="inp inp-icon !w-full h-[42px] whitespace-nowrap"
          >
            <option value="">Semua Kategori</option>
            <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
          </select>
        </div>
      </div>
      <div class="flex items-center gap-2.5">
        <div
          class="hidden sm:inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-white/5 border border-white/10 text-xs text-gray-300"
        >
          <CubeIcon aria-hidden="true" class="w-4 h-4 adm-num shrink-0" />
          <span><strong class="font-mono adm-num">{{ products.total ?? (products.data?.length || 0) }}</strong> produk</span>
        </div>
        <button type="button" class="btn-r" @click="openAddModal">
          <PlusIcon aria-hidden="true" class="w-4 h-4" />
          <span>Tambah Produk</span>
        </button>
      </div>
    </div>

    <div class="card overflow-x-auto mb-6">
      <AdminSectionHeading title="Daftar Produk" :icon="CubeIcon" tone="bl" class="mb-4" />
      <table class="tbl">
        <thead>
          <tr>
            <th>ID</th>
            <th>Produk</th>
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
            <td class="font-mono font-semibold adm-num">{{ p.id }}</td>
            <td>
              <div class="flex items-center gap-3">
                <img
                  :src="productImage(p)"
                  :alt="p.name"
                  class="w-10 h-10 rounded-lg object-cover flex-shrink-0 border border-white/10"
                />
                <div>
                  <span class="font-semibold text-white block">{{ p.name }}</span>
                  <span v-if="p.is_flash_sale" class="bdg bdg-pk mt-1">FLASH SALE</span>
                  <span v-else-if="p.is_featured" class="bdg bdg-bl mt-1">FEATURED</span>
                </div>
              </div>
            </td>
            <td>{{ p.category?.name || '-' }}</td>
            <td class="font-mono font-semibold adm-num">
              <div>Rp {{ formatPrice(p.sale_price || p.price) }}</div>
              <div v-if="p.sale_price && p.sale_price < p.price" class="text-xs line-through text-gray-500">
                Rp {{ formatPrice(p.price) }}
              </div>
            </td>
            <td class="font-mono font-semibold adm-num">{{ p.stock }}</td>
            <td class="font-mono font-semibold adm-num">{{ p.sold_count || 0 }}</td>
            <td>
              <span v-if="p.status === 'active'" class="bdg bdg-ok">Active</span>
              <span v-else class="bdg bdg-er">{{ p.status === 'draft' ? 'Draft' : 'Inactive' }}</span>
            </td>
            <td>
              <div class="flex items-center gap-1.5">
                <button
                  type="button"
                  class="btn-i"
                  @click="openEditModal(p)"
                  title="Edit"
                  :aria-label="'Edit produk ' + p.name"
                >
                  <PencilSquareIcon aria-hidden="true" class="w-4 h-4" />
                </button>
                <button
                  type="button"
                  class="btn-i"
                  @click="toggleStatus(p)"
                  :title="p.status === 'active' ? 'Nonaktifkan' : 'Aktifkan'"
                  :aria-label="(p.status === 'active' ? 'Nonaktifkan produk ' : 'Aktifkan produk ') + p.name"
                >
                  <EyeSlashIcon v-if="p.status === 'active'" aria-hidden="true" class="w-4 h-4" />
                  <EyeIcon v-else aria-hidden="true" class="w-4 h-4" />
                </button>
                <button
                  type="button"
                  class="btn-i"
                  @click="deleteProduct(p)"
                  title="Hapus"
                  :aria-label="'Hapus produk ' + p.name"
                >
                  <TrashIcon aria-hidden="true" class="w-4 h-4 text-red-400" />
                </button>
              </div>
            </td>
          </tr>
          <tr v-if="!products.data || products.data.length === 0">
            <td colspan="8">
              <AdminEmptyState
                :icon="CubeIcon"
                message="Tidak ada produk ditemukan"
                hint="Coba ubah filter kategori atau tambahkan produk baru."
              />
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <AdminPagination :paginator="products" />

    <div v-if="showModal" class="modal-overlay open" @click.self="closeModal">
      <div role="dialog" aria-modal="true" aria-labelledby="admProductModalTitle" class="modal-box max-w-xl">
        <div class="p-6">
          <div class="flex items-center justify-between mb-4">
            <h3 id="admProductModalTitle" class="font-display text-lg font-bold uppercase text-white">
              {{ isEditing ? 'Edit Produk' : 'Tambah Produk Baru' }}
            </h3>
            <button
              type="button"
              class="text-gray-400 hover:text-white p-1.5 rounded-lg"
              aria-label="Tutup modal produk"
              @click="closeModal"
            >
              <XMarkIcon aria-hidden="true" class="w-4 h-4" />
            </button>
          </div>

          <form @submit.prevent="saveProduct" class="space-y-3">
            <div class="grid sm:grid-cols-2 gap-3">
              <div class="sm:col-span-2">
                <label for="adm-prod-name" class="lbl">Nama Produk *</label>
                <input
                  id="adm-prod-name"
                  v-model="form.name"
                  class="inp"
                  :class="{ '!border-red-500': form.errors.name }"
                  placeholder="cth: Keychain Acrylic BabyTEEN Set"
                  required
                />
                <p v-if="form.errors.name" class="text-xs text-red-400 mt-1">{{ form.errors.name }}</p>
              </div>

              <div>
                <label for="adm-prod-category" class="lbl">Kategori *</label>
                <select id="adm-prod-category" v-model="form.category_id" class="inp" required>
                  <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                </select>
                <p v-if="form.errors.category_id" class="text-xs text-red-400 mt-1">{{ form.errors.category_id }}</p>
              </div>

              <div>
                <label for="adm-prod-status" class="lbl">Status</label>
                <select id="adm-prod-status" v-model="form.status" class="inp">
                  <option value="active">Active</option>
                  <option value="inactive">Inactive</option>
                  <option value="draft">Draft</option>
                </select>
              </div>

              <div>
                <label for="adm-prod-price" class="lbl">Harga Normal (Rp) *</label>
                <input
                  id="adm-prod-price"
                  v-model.number="form.price"
                  type="number"
                  class="inp"
                  :class="{ '!border-red-500': form.errors.price }"
                  min="0"
                  required
                />
                <p v-if="form.errors.price" class="text-xs text-red-400 mt-1">{{ form.errors.price }}</p>
              </div>

              <div>
                <label for="adm-prod-sale" class="lbl">Harga Promo / Diskon (Rp)</label>
                <input
                  id="adm-prod-sale"
                  v-model.number="form.sale_price"
                  type="number"
                  class="inp"
                  min="0"
                  placeholder="0 jika tidak diskon"
                />
              </div>

              <div>
                <label for="adm-prod-stock" class="lbl">Stok *</label>
                <input
                  id="adm-prod-stock"
                  v-model.number="form.stock"
                  type="number"
                  class="inp"
                  :class="{ '!border-red-500': form.errors.stock }"
                  min="0"
                  required
                />
                <p v-if="form.errors.stock" class="text-xs text-red-400 mt-1">{{ form.errors.stock }}</p>
              </div>

              <div>
                <label for="adm-prod-weight" class="lbl">Berat (gram)</label>
                <input id="adm-prod-weight" v-model="form.weight" class="inp" placeholder="cth: 100g" />
              </div>

              <div>
                <label for="adm-prod-variant" class="lbl">Varian</label>
                <input
                  id="adm-prod-variant"
                  v-model="form.variant"
                  class="inp"
                  maxlength="100"
                  :readonly="initialVariant === null"
                  placeholder="cth: Acrylic Set / Random"
                />
                <p v-if="initialVariant === null" class="text-xs text-gray-400 mt-1">
                  Form ini hanya bisa mengedit satu varian sederhana. Semua varian lama tetap tersimpan.
                </p>
                <p v-if="form.errors.variant" role="alert" class="text-xs text-red-400 mt-1">{{ form.errors.variant }}</p>
              </div>

              <div>
                <label for="adm-prod-flag" class="lbl">Sorotan Katalog</label>
                <select id="adm-prod-flag" v-model="promoFlag" class="inp">
                  <option value="none">Normal</option>
                  <option value="flash_sale">Flash Sale</option>
                  <option value="featured">Featured (Unggulan)</option>
                </select>
              </div>

              <div class="sm:col-span-2">
                <label for="adm-prod-file" class="lbl">Gambar Produk</label>

                <div
                  class="rounded-xl border border-dashed p-3.5 transition-colors duration-150"
                  :class="isDragging ? 'border-[#db2777] bg-[#FF85A1]/10' : 'border-white/15 bg-white/5'"
                  @dragover.prevent="isDragging = true"
                  @dragleave.prevent="isDragging = false"
                  @drop.prevent="handleDrop"
                >
                  <input
                    id="adm-prod-file"
                    ref="fileInputRef"
                    type="file"
                    accept="image/jpeg,image/png,image/webp,image/gif"
                    class="hidden"
                    @change="handleFileSelect"
                  />

                  <div class="flex items-center gap-3.5">
                    <div
                      class="w-16 h-16 rounded-xl overflow-hidden border border-white/10 bg-white/10 flex items-center justify-center shrink-0"
                    >
                      <img
                        v-if="activePreviewUrl"
                        :src="activePreviewUrl"
                        class="w-full h-full object-cover"
                        alt="Preview produk"
                      />
                      <svg
                        v-else
                        aria-hidden="true"
                        class="w-7 h-7 text-gray-400"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.7"
                        viewBox="0 0 24 24"
                      >
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                        />
                      </svg>
                    </div>

                    <div class="flex-1 min-w-0">
                      <p class="text-sm font-semibold text-white truncate">
                        {{ form.image ? form.image.name : (isEditing && existingImageUrl ? 'Pilih atau seret gambar baru untuk mengganti' : 'Pilih atau seret file gambar ke sini') }}
                      </p>
                      <p class="text-xs text-gray-400 mt-0.5">
                        {{ form.image ? formatFileSize(form.image.size) : 'Format JPG, PNG, WEBP, GIF · Maks 5 MB' }}
                      </p>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                      <button type="button" class="btn-g !py-1.5 !px-3 !text-xs" @click="triggerFilePicker">
                        {{ form.image || existingImageUrl ? 'Ganti' : 'Pilih Gambar' }}
                      </button>
                      <button
                        v-if="form.image"
                        type="button"
                        class="btn-i !w-8 !h-8"
                        title="Batalkan gambar baru"
                        aria-label="Batalkan pilihan gambar"
                        @click="clearPickedImage"
                      >
                        <svg
                          aria-hidden="true"
                          class="w-4 h-4 text-red-400"
                          fill="none"
                          stroke="currentColor"
                          stroke-width="2"
                          viewBox="0 0 24 24"
                        >
                          <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                      </button>
                    </div>
                  </div>
                </div>

                <p v-if="form.errors.image" class="text-xs text-red-400 mt-1">{{ form.errors.image }}</p>
              </div>
            </div>

            <div class="flex gap-2 pt-4">
              <button type="submit" class="btn-r flex-1 justify-center" :disabled="form.processing">
                {{ form.processing ? 'Menyimpan...' : 'Simpan Produk' }}
              </button>
              <button type="button" class="btn-g flex-1 justify-center" @click="closeModal">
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
import { ref, computed, onUnmounted } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import AdminPagination from '@/Components/AdminPagination.vue';
import AdminSectionHeading from '@/Components/AdminSectionHeading.vue';
import AdminEmptyState from '@/Components/AdminEmptyState.vue';
import {
  CubeIcon,
  EyeIcon,
  EyeSlashIcon,
  FunnelIcon,
  MagnifyingGlassIcon,
  PencilSquareIcon,
  PlusIcon,
  TrashIcon,
  XMarkIcon,
} from '@heroicons/vue/24/outline';
import { useEscapeKey } from '@/composables/useEscapeKey';
import { debounce } from '@/utils/debounce';
import { formatPriceOrZero as formatPrice } from '@/utils/format';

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
const initialVariant = ref('');
const fileInputRef = ref(null);
const previewObjectUrl = ref('');
const existingImageUrl = ref('');
const isDragging = ref(false);
useEscapeKey(
  () => showModal.value,
  () => closeModal(),
);

const promoFlag = computed({
  get() {
    if (form.is_flash_sale) return 'flash_sale';
    if (form.is_featured) return 'featured';
    return 'none';
  },
  set(val) {
    form.is_flash_sale = val === 'flash_sale';
    form.is_featured = val === 'featured';
  },
});

const activePreviewUrl = computed(() => previewObjectUrl.value || existingImageUrl.value);

const applyFilter = () => {
  router.get(
    route('admin.products.index'),
    {
      search: search.value || undefined,
      category: filterCategory.value || undefined,
    },
    { preserveState: true, replace: true },
  );
};

const debounceFilter = debounce(applyFilter, 300);

const formatFileSize = (bytes) => {
  if (!bytes) return '';
  if (bytes < 1024 * 1024) return Math.round(bytes / 1024) + ' KB';
  return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
};

const productImage = (p) => {
  if (p.images) {
    const imgs = typeof p.images === 'string' ? JSON.parse(p.images) : p.images;
    if (Array.isArray(imgs) && imgs.length > 0) return '/' + imgs[0];
  }
  if (p.thumbnail) {
    return p.thumbnail.startsWith('http')
      ? p.thumbnail
      : p.thumbnail.startsWith('images/')
        ? '/' + p.thumbnail
        : `/storage/${p.thumbnail}`;
  }
  return 'https://placehold.co/40x40/13243f/89CFF0?text=P';
};

const form = useForm(() => ({
  name: '',
  category_id: props.categories?.[0]?.id || 1,
  price: 50000,
  sale_price: 0,
  stock: 50,
  weight: '100g',
  variant: '',
  status: 'active',
  is_featured: false,
  is_flash_sale: false,
  image: null,
}));

const revokePreviewUrl = () => {
  if (previewObjectUrl.value) {
    URL.revokeObjectURL(previewObjectUrl.value);
    previewObjectUrl.value = '';
  }
};

const clearPickedImage = () => {
  revokePreviewUrl();
  form.image = null;
  if (fileInputRef.value) fileInputRef.value.value = '';
};

const setPickedFile = (file) => {
  if (!file || !file.type.startsWith('image/')) return;
  revokePreviewUrl();
  form.image = file;
  previewObjectUrl.value = URL.createObjectURL(file);
};

const triggerFilePicker = () => {
  fileInputRef.value?.click();
};

const handleFileSelect = (e) => {
  const file = e.target.files?.[0];
  if (file) setPickedFile(file);
};

const handleDrop = (e) => {
  isDragging.value = false;
  const file = e.dataTransfer?.files?.[0];
  if (file) setPickedFile(file);
};

const closeModal = () => {
  showModal.value = false;
  clearPickedImage();
  form.clearErrors();
};

const openAddModal = () => {
  isEditing.value = false;
  editingId.value = null;
  initialVariant.value = '';
  clearPickedImage();
  existingImageUrl.value = '';
  form.resetAndClearErrors();
  showModal.value = true;
};

const openEditModal = (p) => {
  isEditing.value = true;
  editingId.value = p.id;
  clearPickedImage();
  form.clearErrors();

  const imgSrc = productImage(p);
  existingImageUrl.value = imgSrc.startsWith('https://placehold.co') ? '' : imgSrc;

  const variants = p.variants ?? [];
  const labelsOnly = Array.isArray(variants) && variants.every((value) => typeof value === 'string');
  initialVariant.value = labelsOnly && variants.length <= 1 ? (variants[0] ?? '') : null;

  form.name = p.name;
  form.category_id = p.category_id;
  form.price = p.price;
  form.sale_price = p.sale_price || 0;
  form.stock = p.stock;
  form.weight = p.weight ? p.weight + 'g' : '100g';
  form.variant = labelsOnly ? variants.join(', ') : 'Format khusus';
  form.status = p.status || 'active';
  form.is_featured = !!p.is_featured;
  form.is_flash_sale = !!p.is_flash_sale;
  form.image = null;
  showModal.value = true;
};

const saveProduct = () => {
  const payloadTransform = (data) => {
    const { image, variant, ...rest } = data;
    return {
      ...rest,
      ...(initialVariant.value !== null && variant !== initialVariant.value ? { variant } : {}),
      is_featured: data.is_featured ? 1 : 0,
      is_flash_sale: data.is_flash_sale ? 1 : 0,
      ...(image ? { image } : {}),
      ...(isEditing.value ? { _method: 'put' } : {}),
    };
  };

  const targetUrl = isEditing.value
    ? route('admin.products.update', editingId.value)
    : route('admin.products.store');

  form.transform(payloadTransform).post(targetUrl, {
    forceFormData: true,
    onSuccess: () => {
      closeModal();
    },
  });
};

const toggleStatus = (p) => {
  const newStatus = p.status === 'active' ? 'inactive' : 'active';
  router.put(
    route('admin.products.update', p.id),
    {
      name: p.name,
      category_id: p.category_id,
      price: p.price,
      stock: p.stock,
      status: newStatus,
    },
    { preserveScroll: true },
  );
};

const deleteProduct = (p) => {
  if (confirm(`Hapus produk "${p.name}"?`)) {
    router.delete(route('admin.products.destroy', p.id), { preserveScroll: true });
  }
};

onUnmounted(() => {
  revokePreviewUrl();
});
</script>
