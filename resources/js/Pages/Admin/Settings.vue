<template>
  <AdminLayout title="Pengaturan">
    <Head title="Admin - Pengaturan" />

    <div class="grid lg:grid-cols-2 gap-4">
      <!-- Informasi Toko -->
      <div class="card">
        <p class="section-kicker mb-3">Informasi Toko</p>
        <form @submit.prevent="saveStoreInfo" class="space-y-3">
          <div>
            <label class="lbl">Nama Toko</label>
            <input v-model="storeForm.store_name" class="inp" />
          </div>
          <div>
            <label class="lbl">Email</label>
            <input v-model="storeForm.store_email" type="email" class="inp" />
          </div>
          <div>
            <label class="lbl">Telepon</label>
            <input v-model="storeForm.store_phone" class="inp" />
          </div>
          <div>
            <label class="lbl">Bahasa</label>
            <select class="inp">
              <option>Indonesia</option>
              <option>English</option>
              <option>Korean</option>
            </select>
          </div>
          <button type="submit" class="btn-r mt-2" :disabled="storeForm.processing">
            Simpan
          </button>
        </form>
      </div>

      <!-- Tarif Ongkir per Jarak -->
      <div class="card">
        <p class="section-kicker mb-3">Tarif Ongkir per Jarak</p>
        <div class="space-y-3">
          <div class="flex gap-2 items-center">
            <span class="text-xs flex-1" style="color:var(--ow)">0 — 3 km</span>
            <span class="font-mono text-xs font-bold" style="color:var(--bl)">GRATIS</span>
          </div>
          <div class="flex gap-2 items-center">
            <span class="text-xs flex-1" style="color:var(--ow)">3 — 10 km</span>
            <input class="inp" style="width:120px" value="8000" />
          </div>
          <div class="flex gap-2 items-center">
            <span class="text-xs flex-1" style="color:var(--ow)">10 — 25 km</span>
            <input class="inp" style="width:120px" value="15000" />
          </div>
          <div class="flex gap-2 items-center">
            <span class="text-xs flex-1" style="color:var(--ow)">25+ km</span>
            <input class="inp" style="width:120px" value="25000" />
          </div>
          <button type="button" class="btn-r mt-2" @click="showToast('Tarif diperbarui!')">
            Update Tarif
          </button>
        </div>
      </div>

      <!-- Pengaturan Akun -->
      <div class="card">
        <p class="section-kicker mb-3">Pengaturan Akun</p>
        <form @submit.prevent="showToast('Password diperbarui!')" class="space-y-3">
          <div>
            <label class="lbl">Password Lama</label>
            <input type="password" class="inp" placeholder="••••••••" />
          </div>
          <div>
            <label class="lbl">Password Baru</label>
            <input type="password" class="inp" placeholder="••••••••" />
          </div>
          <button type="submit" class="btn-r mt-2">
            Ubah Password
          </button>
        </form>
      </div>

      <!-- Role & Hak Akses -->
      <div class="card">
        <p class="section-kicker mb-3">Role & Hak Akses</p>
        <table class="tbl mb-3">
          <thead>
            <tr>
              <th>Role</th>
              <th>Akses</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="font-semibold text-white">Owner</td>
              <td><span class="bdg bdg-ok">Full Access</span></td>
            </tr>
            <tr>
              <td class="font-semibold text-white">Admin</td>
              <td><span class="bdg bdg-in">Produk, Pesanan, Payment, Shipping, Customer, Promosi</span></td>
            </tr>
            <tr>
              <td class="font-semibold text-white">Warehouse</td>
              <td><span class="bdg bdg-pu">Produk, Inventory, Pesanan, Shipping</span></td>
            </tr>
          </tbody>
        </table>
        <button type="button" class="btn-r" style="padding:4px 11px;font-size:.65rem" @click="showToast('Fitur kelola akses oleh Owner')">
          Kelola Akses
        </button>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
  settings: Object,
});

const storeForm = useForm({
  store_name: props.settings?.store_name || 'NAPIRIPU.',
  store_email: props.settings?.store_email || 'admin@napiripu.kr',
  store_phone: props.settings?.store_phone || '+62 812-3456-7890',
  store_address: props.settings?.store_address || 'Jakarta, Indonesia',
});

const saveStoreInfo = () => {
  storeForm.post(route('admin.settings.update'), {
    preserveScroll: true,
  });
};

const showToast = (msg) => {
  alert(msg);
};
</script>

<style scoped>
.section-kicker {
  font-size: 10px;
  font-weight: 700;
  letter-spacing: 0.1em;
  text-transform: uppercase;
  color: var(--ow, #c8cdd3);
}
</style>
