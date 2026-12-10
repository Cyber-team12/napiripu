<template>
  <AdminLayout title="Customer">
    <Head title="Admin - Customer" />

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-5">
      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Total Customer</p>
        <p class="font-display text-2xl sm:text-3xl font-bold mt-1.5 adm-num">{{ stats.total_customers }}</p>
      </div>
      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Total Revenue</p>
        <p class="font-display text-2xl sm:text-3xl font-bold mt-1.5 adm-num">Rp {{ formatPrice(stats.total_revenue) }}</p>
      </div>
      <div class="card relative">
        <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
        <p class="stat-label">Avg. per Customer</p>
        <p class="font-display text-2xl sm:text-3xl font-bold mt-1.5 adm-num">Rp {{ formatPrice(stats.avg_spent) }}</p>
      </div>
    </div>

    <!-- Toolbar -->
    <div class="report-toolbar mb-4">
      <label for="adm-cust-search" class="sr-only">Cari customer</label>
      <input id="adm-cust-search" v-model="search" @input="debounceFilter" type="text" class="inp" placeholder="Cari nama, email, no. telepon..." style="max-width:300px" />
    </div>

    <!-- Customer Table Card -->
    <div class="card overflow-x-auto">
      <p class="section-kicker">Daftar Customer</p>
      <table class="tbl">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Telepon</th>
            <th>Pesanan</th>
            <th>Total Belanja</th>
            <th>Bergabung</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="cu in customers.data" :key="cu.id">
            <td class="font-mono font-semibold adm-num">{{ cu.id }}</td>
            <td class="font-semibold text-white">
              <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-full bg-gradient-to-r from-[#89CFF0] to-[#FF85A1] text-[#060d17] keep-dark-text flex items-center justify-center text-sm font-bold flex-shrink-0 shadow-sm">
                  {{ cu.name?.charAt(0)?.toUpperCase() }}
                </div>
                <span>{{ cu.name }}</span>
              </div>
            </td>
            <td>{{ cu.email }}</td>
            <td class="font-mono">{{ cu.phone || '-' }}</td>
            <td class="font-mono font-semibold adm-num">{{ cu.orders_count || 0 }}</td>
            <td class="font-mono font-bold adm-num">
              Rp {{ formatPrice(cu.total_spent) }}
            </td>
            <td class="text-sm text-gray-400">{{ formatDate(cu.created_at) }}</td>
            <td>
              <div class="flex items-center gap-1.5">
                <button type="button" class="btn-i" @click="selectedCustomer = cu" title="Detail Customer" aria-label="Lihat detail customer">
                  <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </button>
                <button type="button" class="btn-i" @click="openEditModal(cu)" title="Edit Customer" aria-label="Edit data customer">
                  <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                </button>
                <button type="button" class="btn-i" @click="confirmDelete(cu)" title="Hapus Customer" aria-label="Hapus customer">
                  <svg aria-hidden="true" class="w-4 h-4 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </button>
              </div>
            </td>
          </tr>
          <tr v-if="!customers.data || customers.data.length === 0">
            <td colspan="8" class="py-8 text-center text-gray-400">Tidak ada customer ditemukan</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <AdminPagination v-if="customers.links?.length > 3" :paginator="customers" />

    <!-- Detail Modal -->
    <div v-if="selectedCustomer" class="modal-overlay open" @click.self="selectedCustomer = null">
      <div role="dialog" aria-modal="true" aria-labelledby="admCustomerDetailTitle" class="modal-box max-w-lg">
        <div class="p-6">
          <h3 id="admCustomerDetailTitle" class="font-display text-lg font-bold uppercase mb-4 text-white">Detail Customer</h3>
          
          <div class="grid sm:grid-cols-2 gap-3 mb-5 text-sm">
            <div>
              <p class="lbl">Nama Lengkap</p>
              <p class="font-semibold text-white text-base">{{ selectedCustomer.name }}</p>
            </div>
            <div>
              <p class="lbl">Email</p>
              <p class="text-gray-300">{{ selectedCustomer.email }}</p>
            </div>
            <div>
              <p class="lbl">Telepon</p>
              <p class="text-gray-300 font-mono">{{ selectedCustomer.phone || '-' }}</p>
            </div>
            <div>
              <p class="lbl">Bergabung Sejak</p>
              <p class="text-gray-300">{{ formatDate(selectedCustomer.created_at) }}</p>
            </div>
          </div>

          <p class="lbl mb-2">Riwayat Pesanan Terbaru</p>
          <div class="space-y-2 mb-5">
            <div v-for="ord in selectedCustomer.orders" :key="ord.id"
              class="flex justify-between items-center text-sm p-3 rounded-lg border border-white/10"
              style="background:var(--adm-row-alt)">
              <div>
                <p class="font-mono font-bold text-white">{{ ord.order_number }}</p>
                <p class="text-xs text-gray-400">{{ formatDate(ord.created_at) }}</p>
              </div>
              <div class="text-right">
                <p class="font-mono font-bold adm-num">Rp {{ formatPrice(ord.total) }}</p>
                <span class="bdg bdg-ok mt-1">{{ ord.status }}</span>
              </div>
            </div>
            <p v-if="!selectedCustomer.orders || selectedCustomer.orders.length === 0" class="text-sm text-gray-400 py-3 text-center">
              Belum ada riwayat pesanan
            </p>
          </div>

          <button type="button" class="btn-g w-full justify-center" @click="selectedCustomer = null">Tutup</button>
        </div>
      </div>
    </div>

    <!-- Edit Customer Modal -->
    <div v-if="editingCustomer" class="modal-overlay open" @click.self="closeEditModal">
      <div role="dialog" aria-modal="true" aria-labelledby="admCustomerEditTitle" class="modal-box max-w-xl">
        <div class="p-6">
          <div class="flex items-center justify-between mb-4">
            <h3 id="admCustomerEditTitle" class="font-display text-lg font-bold uppercase text-white">Edit Data Customer</h3>
            <button type="button" class="text-gray-400 hover:text-white p-1.5 rounded-lg" aria-label="Tutup modal edit" @click="closeEditModal">
              <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
          </div>

          <form @submit.prevent="submitEdit" class="space-y-3">
            <div class="grid sm:grid-cols-2 gap-3">
              <div>
                <label for="adm-cu-name" class="lbl">Nama Lengkap *</label>
                <input id="adm-cu-name" v-model="editForm.name" type="text" class="inp" :class="{ '!border-red-500': editForm.errors.name }" placeholder="Nama lengkap customer" required />
                <p v-if="editForm.errors.name" class="text-xs text-red-400 mt-1">{{ editForm.errors.name }}</p>
              </div>

              <div>
                <label for="adm-cu-email" class="lbl">Email *</label>
                <input id="adm-cu-email" v-model="editForm.email" type="email" class="inp" :class="{ '!border-red-500': editForm.errors.email }" placeholder="email@contoh.com" required />
                <p v-if="editForm.errors.email" class="text-xs text-red-400 mt-1">{{ editForm.errors.email }}</p>
              </div>

              <div>
                <label for="adm-cu-phone" class="lbl">No. Telepon</label>
                <input id="adm-cu-phone" v-model="editForm.phone" type="text" class="inp" :class="{ '!border-red-500': editForm.errors.phone }" placeholder="0812xxxxxxxx" />
                <p v-if="editForm.errors.phone" class="text-xs text-red-400 mt-1">{{ editForm.errors.phone }}</p>
              </div>

              <div>
                <label for="adm-cu-pwd" class="lbl">Password Baru (Opsional)</label>
                <input id="adm-cu-pwd" v-model="editForm.password" type="password" class="inp" :class="{ '!border-red-500': editForm.errors.password }" placeholder="Kosongkan jika tidak diubah" minlength="8" />
                <p v-if="editForm.errors.password" class="text-xs text-red-400 mt-1">{{ editForm.errors.password }}</p>
              </div>

              <div>
                <label for="adm-cu-city" class="lbl">Kota / Kabupaten</label>
                <input id="adm-cu-city" v-model="editForm.city" type="text" class="inp" placeholder="Contoh: Jakarta Selatan" />
                <p v-if="editForm.errors.city" class="text-xs text-red-400 mt-1">{{ editForm.errors.city }}</p>
              </div>

              <div>
                <label for="adm-cu-province" class="lbl">Provinsi</label>
                <input id="adm-cu-province" v-model="editForm.province" type="text" class="inp" placeholder="Contoh: DKI Jakarta" />
                <p v-if="editForm.errors.province" class="text-xs text-red-400 mt-1">{{ editForm.errors.province }}</p>
              </div>

              <div class="sm:col-span-2">
                <label for="adm-cu-postal" class="lbl">Kode Pos</label>
                <input id="adm-cu-postal" v-model="editForm.postal_code" type="text" class="inp" placeholder="Contoh: 12345" />
                <p v-if="editForm.errors.postal_code" class="text-xs text-red-400 mt-1">{{ editForm.errors.postal_code }}</p>
              </div>

              <div class="sm:col-span-2">
                <label for="adm-cu-addr" class="lbl">Alamat Lengkap</label>
                <textarea id="adm-cu-addr" v-model="editForm.address" rows="2" class="inp" placeholder="Alamat pengiriman customer"></textarea>
                <p v-if="editForm.errors.address" class="text-xs text-red-400 mt-1">{{ editForm.errors.address }}</p>
              </div>
            </div>

            <div class="flex gap-2 pt-3">
              <button type="button" class="btn-g flex-1 justify-center" @click="closeEditModal" :disabled="editForm.processing">Batal</button>
              <button type="submit" class="btn-r flex-1 justify-center" :disabled="editForm.processing">
                {{ editForm.processing ? 'Menyimpan...' : 'Simpan Perubahan' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div v-if="deletingCustomer" class="modal-overlay open" @click.self="deletingCustomer = null">
      <div role="dialog" aria-modal="true" aria-labelledby="admCustomerDelTitle" class="modal-box max-w-md">
        <div class="p-6">
          <div class="flex items-center gap-3 mb-3">
            <div class="w-10 h-10 rounded-full bg-red-500/15 text-red-400 flex items-center justify-center flex-shrink-0">
              <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <div>
              <h3 id="admCustomerDelTitle" class="font-display text-lg font-bold uppercase text-white">Hapus Customer?</h3>
              <p class="text-xs text-gray-400">Tindakan ini tidak dapat dibatalkan.</p>
            </div>
          </div>

          <div class="adm-subcard !p-3.5 mb-4 text-sm">
            <p class="font-semibold text-white">{{ deletingCustomer.name }}</p>
            <p class="text-xs text-gray-400">{{ deletingCustomer.email }}</p>
            <p v-if="(deletingCustomer.orders_count || 0) > 0" class="text-xs text-amber-400 mt-2">
              Perhatian: Customer ini memiliki {{ deletingCustomer.orders_count }} riwayat pesanan yang juga akan ikut terhapus.
            </p>
          </div>

          <div class="flex gap-2">
            <button type="button" class="btn-g flex-1 justify-center" @click="deletingCustomer = null" :disabled="deleteForm.processing">Batal</button>
            <button type="button" class="flex-1 justify-center px-4 py-2 rounded-lg text-sm font-semibold bg-red-600 hover:bg-red-700 text-white keep-white transition-colors duration-150 disabled:opacity-50"
              @click="submitDelete" :disabled="deleteForm.processing">
              {{ deleteForm.processing ? 'Menghapus...' : 'Ya, Hapus' }}
            </button>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import AdminPagination from '@/Components/AdminPagination.vue';
import { useEscapeKey } from '@/composables/useEscapeKey';

const props = defineProps({
  customers: Object,
  stats: Object,
  filters: Object,
});

const search = ref(typeof props.filters?.search === 'string' ? props.filters.search : '');
const selectedCustomer = ref(null);
const editingCustomer = ref(null);
const deletingCustomer = ref(null);

useEscapeKey(() => !!selectedCustomer.value, () => { selectedCustomer.value = null; });
useEscapeKey(() => !!editingCustomer.value, () => { closeEditModal(); });
useEscapeKey(() => !!deletingCustomer.value, () => { deletingCustomer.value = null; });

const editForm = useForm({
  name: '',
  email: '',
  phone: '',
  address: '',
  city: '',
  province: '',
  postal_code: '',
  password: '',
});

const deleteForm = useForm({});

const openEditModal = (cu) => {
  editingCustomer.value = cu;
  editForm.clearErrors();
  editForm.name = cu.name || '';
  editForm.email = cu.email || '';
  editForm.phone = cu.phone || '';
  editForm.address = cu.address || '';
  editForm.city = cu.city || '';
  editForm.province = cu.province || '';
  editForm.postal_code = cu.postal_code || '';
  editForm.password = '';
};

const closeEditModal = () => {
  editingCustomer.value = null;
  editForm.reset();
  editForm.clearErrors();
};

const submitEdit = () => {
  if (!editingCustomer.value) return;
  editForm.put(route('admin.customers.update', editingCustomer.value.id), {
    preserveScroll: true,
    onSuccess: () => closeEditModal(),
  });
};

const confirmDelete = (cu) => {
  deletingCustomer.value = cu;
};

const submitDelete = () => {
  if (!deletingCustomer.value) return;
  const targetId = deletingCustomer.value.id;
  deleteForm.delete(route('admin.customers.destroy', targetId), {
    preserveScroll: true,
    onSuccess: () => {
      if (selectedCustomer.value?.id === targetId) {
        selectedCustomer.value = null;
      }
      deletingCustomer.value = null;
    },
  });
};

let timeout = null;
const debounceFilter = () => {
  clearTimeout(timeout);
  timeout = setTimeout(() => {
    router.get(route('admin.customers.index'), { search: search.value || undefined }, { preserveState: true, replace: true });
  }, 300);
};

const formatPrice = (p) => new Intl.NumberFormat('id-ID').format(p || 0);
const formatDate = (d) => new Date(d).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
</script>
