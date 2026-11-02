<template>
  <CustomerLayout>
    <Head title="Profil Saya - NAPIRIPU Carat" />

    <div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <!-- ═══ HEADER / MEMBERSHIP CARD ═══ -->
      <div class="mb-10 grid lg:grid-cols-3 gap-6 items-stretch">
        <!-- Membership Card Graphic -->
        <div class="lg:col-span-1 p-6 rounded-3xl relative overflow-hidden flex flex-col justify-between shadow-2xl transition-transform hover:scale-[1.01]"
             style="background: linear-gradient(135deg, #13243f 0%, #0b1929 50%, #1e1330 100%); border: 1px solid rgba(255, 133, 161, 0.3); box-shadow: 0 10px 30px rgba(0,0,0,0.5), inset 0 0 40px rgba(137,207,240,0.1);">
          <!-- Holographic Shimmer Effect -->
          <div class="absolute -top-24 -right-24 w-48 h-48 rounded-full bg-pink-500/20 blur-3xl pointer-events-none"></div>
          <div class="absolute -bottom-24 -left-24 w-48 h-48 rounded-full bg-blue-400/20 blur-3xl pointer-events-none"></div>

          <div>
            <div class="flex items-center justify-between mb-4">
              <div class="flex items-center gap-2">
                <span class="text-xs font-mono font-bold tracking-widest px-2.5 py-1 rounded-full bg-pink-500/20 text-[#FF85A1] border border-pink-500/30">
                  ✨ CARAT VIP MEMBER
                </span>
              </div>
              <span class="font-display font-bold text-lg gradient-text">NAPIRIPU</span>
            </div>

            <!-- Member Info -->
            <div class="flex items-center gap-4 mt-6">
              <div class="relative group cursor-pointer" @click="activeTab = 'biodata'">
                <div class="w-16 h-16 rounded-2xl p-0.5 bg-gradient-to-tr from-[#89CFF0] to-[#FF85A1] shadow-lg">
                  <div class="w-full h-full rounded-2xl bg-[#0b1929] overflow-hidden flex items-center justify-center">
                    <img v-if="user.avatar" :src="user.avatar" alt="Avatar" class="w-full h-full object-cover">
                    <span v-else class="text-2xl font-bold font-display text-[#89CFF0]">
                      {{ user.name.charAt(0).toUpperCase() }}
                    </span>
                  </div>
                </div>
                <div class="absolute -bottom-1 -right-1 w-6 h-6 rounded-full bg-[#FF85A1] text-[#060d17] flex items-center justify-center text-xs font-bold shadow">
                  ★
                </div>
              </div>
              <div>
                <h2 class="text-lg font-bold text-white leading-tight">{{ user.name }}</h2>
                <p class="text-xs text-gray-400 mt-0.5">{{ user.email }}</p>
                <div class="flex items-center gap-2 mt-2 text-[11px] font-mono text-[#89CFF0]">
                  <span>Bias: {{ userBias || 'SEVENTEEN' }}</span>
                  <span>•</span>
                  <span>Point: {{ userPoints }} PTS</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Barcode Footer -->
          <div class="mt-8 pt-4 border-t border-white/10 flex items-center justify-between">
            <div>
              <p class="text-[9px] uppercase tracking-widest text-gray-400 font-mono">Member ID</p>
              <p class="font-mono text-xs font-bold text-white tracking-wider">NPP-CARAT-{{ String(user.id).padStart(6, '0') }}</p>
            </div>
            <!-- Simulated Mini Barcode -->
            <div class="flex items-center gap-0.5 h-6 opacity-60">
              <div v-for="n in 24" :key="n" :style="{ width: (n % 3 === 0 ? '3px' : '1.5px'), height: '100%', background: '#fff' }"></div>
            </div>
          </div>
        </div>

        <!-- Quick Summary Stats -->
        <div class="lg:col-span-2 grid sm:grid-cols-3 gap-4">
          <div class="p-5 rounded-2xl bg-[#0b1929]/80 border border-white/10 flex flex-col justify-between hover:border-blue-400/40 transition">
            <div class="flex items-center justify-between text-gray-400 text-xs">
              <span>Total Pesanan</span>
              <span class="p-2 rounded-xl bg-blue-500/10 text-[#89CFF0]">📦</span>
            </div>
            <div class="mt-4">
              <p class="text-3xl font-bold font-display text-white">{{ orders.length }}</p>
              <p class="text-[11px] text-gray-400 mt-1">Pesanan tersimpan di akun</p>
            </div>
          </div>

          <div class="p-5 rounded-2xl bg-[#0b1929]/80 border border-white/10 flex flex-col justify-between hover:border-pink-400/40 transition">
            <div class="flex items-center justify-between text-gray-400 text-xs">
              <span>Dalam Pengiriman</span>
              <span class="p-2 rounded-xl bg-pink-500/10 text-[#FF85A1]">🚚</span>
            </div>
            <div class="mt-4">
              <p class="text-3xl font-bold font-display text-pink-400">{{ activeShipmentCount }}</p>
              <p class="text-[11px] text-gray-400 mt-1">Paket sedang menuju rumahmu</p>
            </div>
          </div>

          <div class="p-5 rounded-2xl bg-[#0b1929]/80 border border-white/10 flex flex-col justify-between hover:border-amber-400/40 transition">
            <div class="flex items-center justify-between text-gray-400 text-xs">
              <span>Voucher Aktif</span>
              <span class="p-2 rounded-xl bg-amber-500/10 text-amber-300">🎟️</span>
            </div>
            <div class="mt-4">
              <p class="text-3xl font-bold font-display text-amber-300">2 Kupon</p>
              <button @click="copyVoucher('NAPIRIPU26')" class="text-[11px] text-left text-[#89CFF0] hover:underline mt-1 block">
                Salin: NAPIRIPU26 (Diskon 15%)
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- ═══ MAIN INTERACTIVE TABS ═══ -->
      <div class="bg-[#0b1929]/90 border border-white/10 rounded-3xl p-6 sm:p-8 backdrop-blur-xl shadow-xl">
        <!-- Tab Navigation Bar -->
        <div class="flex items-center gap-2 overflow-x-auto pb-4 border-b border-white/10 no-sb" style="scrollbar-width:none;">
          <button v-for="tab in tabs" :key="tab.id" @click="activeTab = tab.id"
                  class="flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-semibold uppercase tracking-wider transition-all whitespace-nowrap"
                  :class="activeTab === tab.id ? 'bg-gradient-to-r from-[#89CFF0] to-[#FF85A1] text-[#060d17] font-bold shadow-lg shadow-blue-500/20' : 'text-gray-300 hover:bg-white/5'">
            <span>{{ tab.icon }}</span>
            <span>{{ tab.label }}</span>
            <span v-if="tab.badge" class="ml-1 px-1.5 py-0.2 rounded-full text-[10px] bg-pink-500 text-white font-bold">
              {{ tab.badge }}
            </span>
          </button>
        </div>

        <!-- ═══ TAB 1: BIODATA & BIAS ═══ -->
        <div v-if="activeTab === 'biodata'" class="pt-8">
          <h3 class="text-lg font-bold text-white mb-2">Informasi Akun & Idol Favorit</h3>
          <p class="text-xs text-gray-400 mb-6">Sesuaikan identitas profil dan pilih bias favoritmu untuk personalisasi tokomu.</p>

          <form @submit.prevent="submitProfile" class="space-y-6 max-w-2xl">
            <!-- Avatar / Bias Selector -->
            <div>
              <label class="block text-xs font-bold uppercase tracking-wider text-gray-300 mb-3">Pilih Avatar Bias (K-Pop Idol Icon)</label>
              <div class="flex flex-wrap gap-3">
                <button v-for="bias in biasPresets" :key="bias.name" type="button"
                        @click="form.avatar = bias.icon"
                        class="flex items-center gap-2.5 p-2 pr-3.5 rounded-2xl border transition-all text-xs"
                        :class="form.avatar === bias.icon ? 'border-[#FF85A1] bg-pink-500/10 text-white shadow-md' : 'border-white/10 bg-[#060d17]/50 text-gray-400 hover:border-white/30'">
                  <img :src="bias.icon" :alt="bias.name" class="w-8 h-8 rounded-xl object-cover">
                  <span class="font-semibold">{{ bias.name }}</span>
                </button>
              </div>
            </div>

            <!-- Nama & Email -->
            <div class="grid sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-semibold text-gray-300 mb-1.5">Nama Lengkap</label>
                <input v-model="form.name" type="text" required
                       class="w-full px-4 py-2.5 rounded-xl bg-[#060d17]/70 border border-white/10 text-white text-sm focus:border-[#89CFF0] focus:ring-1 focus:ring-[#89CFF0] outline-none">
                <span v-if="form.errors.name" class="text-xs text-red-400 mt-1">{{ form.errors.name }}</span>
              </div>
              <div>
                <label class="block text-xs font-semibold text-gray-300 mb-1.5">Alamat Email</label>
                <input v-model="form.email" type="email" required
                       class="w-full px-4 py-2.5 rounded-xl bg-[#060d17]/70 border border-white/10 text-white text-sm focus:border-[#89CFF0] focus:ring-1 focus:ring-[#89CFF0] outline-none">
                <span v-if="form.errors.email" class="text-xs text-red-400 mt-1">{{ form.errors.email }}</span>
              </div>
            </div>

            <!-- No. WhatsApp / Telepon -->
            <div>
              <label class="block text-xs font-semibold text-gray-300 mb-1.5">Nomor WhatsApp / Telepon (Untuk Konfirmasi Pesanan & Resi)</label>
              <div class="relative">
                <span class="absolute left-4 top-2.5 text-sm text-gray-400 font-mono">+62</span>
                <input v-model="formattedPhone" type="tel" placeholder="812-3456-7890"
                       class="w-full pl-14 pr-4 py-2.5 rounded-xl bg-[#060d17]/70 border border-white/10 text-white text-sm focus:border-[#89CFF0] focus:ring-1 focus:ring-[#89CFF0] outline-none">
              </div>
              <span v-if="form.errors.phone" class="text-xs text-red-400 mt-1">{{ form.errors.phone }}</span>
            </div>

            <button type="submit" :disabled="form.processing"
                    class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-[#89CFF0] to-[#FF85A1] text-[#060d17] font-bold text-sm transition hover:scale-105 disabled:opacity-50">
              {{ form.processing ? 'Menyimpan...' : 'Simpan Perubahan ✨' }}
            </button>
          </form>
        </div>

        <!-- ═══ TAB 2: ALAMAT PENGIRIMAN ═══ -->
        <div v-if="activeTab === 'alamat'" class="pt-8">
          <h3 class="text-lg font-bold text-white mb-2">Alamat Pengiriman Utama</h3>
          <p class="text-xs text-gray-400 mb-6">Alamat ini otomatis digunakan untuk kalkulasi ongkir kilat saat checkout.</p>

          <form @submit.prevent="submitProfile" class="space-y-4 max-w-2xl">
            <div class="grid sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-semibold text-gray-300 mb-1.5">Provinsi</label>
                <select v-model="form.province"
                        class="w-full px-4 py-2.5 rounded-xl bg-[#060d17]/70 border border-white/10 text-white text-sm focus:border-[#89CFF0] outline-none">
                  <option value="">— Pilih Provinsi —</option>
                  <option v-for="prov in provinceList" :key="prov" :value="prov">{{ prov }}</option>
                </select>
              </div>
              <div>
                <label class="block text-xs font-semibold text-gray-300 mb-1.5">Kota / Kabupaten</label>
                <input v-model="form.city" type="text" placeholder="Contoh: Jakarta Selatan, Surabaya"
                       class="w-full px-4 py-2.5 rounded-xl bg-[#060d17]/70 border border-white/10 text-white text-sm focus:border-[#89CFF0] outline-none">
              </div>
            </div>

            <div class="grid sm:grid-cols-3 gap-4">
              <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-gray-300 mb-1.5">Alamat Lengkap (Jalan, No Rumah, RT/RW, Patokan)</label>
                <textarea v-model="form.address" rows="3" placeholder="Jl. Mawar No. 17, RT 01/RW 02..."
                          class="w-full px-4 py-2.5 rounded-xl bg-[#060d17]/70 border border-white/10 text-white text-sm focus:border-[#89CFF0] outline-none"></textarea>
              </div>
              <div>
                <label class="block text-xs font-semibold text-gray-300 mb-1.5">Kode Pos</label>
                <input v-model="form.postal_code" type="text" placeholder="12345"
                       class="w-full px-4 py-2.5 rounded-xl bg-[#060d17]/70 border border-white/10 text-white text-sm focus:border-[#89CFF0] outline-none">
              </div>
            </div>

            <button type="submit" :disabled="form.processing"
                    class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-[#89CFF0] to-[#FF85A1] text-[#060d17] font-bold text-sm transition hover:scale-105 disabled:opacity-50">
              {{ form.processing ? 'Menyimpan...' : 'Simpan Alamat 📍' }}
            </button>
          </form>
        </div>

        <!-- ═══ TAB 3: WISHLIST SAYA ═══ -->
        <div v-if="activeTab === 'wishlist'" class="pt-8">
          <div class="flex items-center justify-between mb-6">
            <div>
              <h3 class="text-lg font-bold text-white">Wishlist Produk Impian</h3>
              <p class="text-xs text-gray-400 mt-0.5">Produk official & fanmade yang kamu simpan untuk checkout nanti.</p>
            </div>
            <span class="text-xs px-3 py-1 rounded-full bg-pink-500/20 text-[#FF85A1] font-mono font-bold">
              {{ wishlistItems.length }} Favorit
            </span>
          </div>

          <div v-if="wishlistItems.length > 0" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
            <div v-for="item in wishlistItems" :key="item.id"
                 class="p-4 rounded-2xl bg-[#060d17]/60 border border-white/10 flex flex-col justify-between group hover:border-pink-500/30 transition">
              <div class="relative overflow-hidden rounded-xl aspect-square mb-3">
                <img :src="item.img" :alt="item.name" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                <button @click="removeFromWishlist(item.id)" title="Hapus dari wishlist"
                        class="absolute top-2 right-2 w-7 h-7 rounded-full bg-black/60 text-pink-400 flex items-center justify-center hover:scale-110 transition">
                  ✕
                </button>
              </div>
              <div>
                <span class="text-[9px] font-bold tracking-widest uppercase text-[#89CFF0]">{{ item.group || 'SEVENTEEN' }}</span>
                <h4 class="text-xs font-semibold text-white line-clamp-2 mt-0.5">{{ item.name }}</h4>
                <p class="text-xs font-mono font-bold text-[#FF85A1] mt-1.5">{{ formatPrice(item.price) }}</p>
              </div>
              <button @click="addWishlistToCart(item)"
                      class="mt-3 w-full py-2 rounded-xl text-xs font-bold bg-gradient-to-r from-[#89CFF0] to-[#FF85A1] text-[#060d17] hover:scale-105 transition">
                + Keranjang
              </button>
            </div>
          </div>

          <!-- Empty State -->
          <div v-else class="text-center py-16 text-gray-400">
            <p class="text-4xl mb-3">💖</p>
            <p class="text-sm font-semibold text-white">Wishlist kamu masih kosong</p>
            <p class="text-xs text-gray-400 mt-1 max-w-sm mx-auto">Klik ikon hati pada produk di katalog untuk menyimpannya di sini.</p>
            <Link :href="route('products.index')" class="inline-block mt-4 px-5 py-2 rounded-xl text-xs font-bold bg-blue-500/20 text-[#89CFF0] border border-blue-500/30 hover:bg-blue-500/30 transition">
              Jelajahi Katalog →
            </Link>
          </div>
        </div>

        <!-- ═══ TAB 4: RIWAYAT & LACAK PESANAN ═══ -->
        <div v-if="activeTab === 'pesanan'" class="pt-8">
          <div class="flex items-center justify-between mb-6">
            <div>
              <h3 class="text-lg font-bold text-white">Riwayat & Lacak Pengiriman</h3>
              <p class="text-xs text-gray-400 mt-0.5">Pantau status pesanan dan posisi resi paket secara real-time.</p>
            </div>
          </div>

          <div v-if="orders.length > 0" class="space-y-4">
            <div v-for="order in orders" :key="order.id"
                 class="p-5 rounded-2xl bg-[#060d17]/60 border border-white/10 hover:border-white/20 transition">
              <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-white/10">
                <div class="flex items-center gap-3">
                  <span class="font-mono text-sm font-bold text-[#FF85A1]">{{ order.order_number }}</span>
                  <span class="text-xs text-gray-400">{{ formatDate(order.created_at) }}</span>
                </div>
                <div class="flex items-center gap-2">
                  <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize" :class="statusBadgeClass(order.status)">
                    {{ order.status }}
                  </span>
                  <Link :href="route('orders.show', order.id)" class="text-xs font-semibold text-[#89CFF0] hover:underline">
                    Detail Pesanan →
                  </Link>
                </div>
              </div>

              <!-- Item Summary -->
              <div class="py-3 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                  <div class="w-12 h-12 rounded-xl bg-white/5 overflow-hidden flex-shrink-0">
                    <img v-if="order.items?.[0]?.product" :src="getProductImage(order.items[0].product)" class="w-full h-full object-cover">
                  </div>
                  <div>
                    <p class="text-xs font-semibold text-white">
                      {{ order.items?.[0]?.product?.name || 'Pesanan Merch' }}
                      <span v-if="order.items?.length > 1" class="text-gray-400 font-normal">
                        + {{ order.items.length - 1 }} produk lainnya
                      </span>
                    </p>
                    <p class="text-[11px] text-gray-400 mt-0.5">
                      Kurir: <span class="text-white">{{ order.shipment?.courier_name || 'JNE Express' }}</span>
                      <span v-if="order.shipment?.tracking_number" class="ml-2 font-mono text-blue-300">
                        Resi: {{ order.shipment.tracking_number }}
                      </span>
                    </p>
                  </div>
                </div>
                <div class="text-right">
                  <p class="text-[10px] uppercase text-gray-400 tracking-wider">Total Belanja</p>
                  <p class="text-sm font-mono font-bold text-[#FF85A1]">{{ formatPrice(order.total_amount) }}</p>
                </div>
              </div>

              <!-- Quick Tracking Drawer Toggle -->
              <div class="pt-2 border-t border-white/5 flex items-center justify-between">
                <button @click="toggleOrderTracking(order.id)"
                        class="text-xs font-semibold flex items-center gap-1.5 text-blue-300 hover:text-blue-200 transition">
                  <span>{{ expandedTracking === order.id ? 'Tutup Status Pelacakan' : '📍 Lacak Live Status Paket' }}</span>
                  <span>{{ expandedTracking === order.id ? '▲' : '▼' }}</span>
                </button>
                <Link :href="route('orders.track', order.id)" class="text-xs text-gray-400 hover:text-white">
                  Buka Pelacakan Penuh →
                </Link>
              </div>

              <!-- Expanded Visual Tracking Stepper -->
              <div v-if="expandedTracking === order.id" class="mt-4 pt-4 border-t border-white/10 animate-fadeIn">
                <div class="grid grid-cols-5 gap-2 text-center">
                  <div v-for="(step, sIdx) in getTrackingSteps(order)" :key="sIdx" class="space-y-1.5">
                    <div class="w-8 h-8 mx-auto rounded-full flex items-center justify-center text-xs font-bold transition"
                         :class="step.done ? 'bg-pink-500 text-black shadow-lg shadow-pink-500/30' : 'bg-white/10 text-gray-400'">
                      {{ step.done ? '✓' : sIdx + 1 }}
                    </div>
                    <p class="text-[10px] font-bold uppercase tracking-wider" :class="step.done ? 'text-white' : 'text-gray-500'">
                      {{ step.label }}
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div v-else class="text-center py-16 text-gray-400">
            <p class="text-4xl mb-3">📦</p>
            <p class="text-sm font-semibold text-white">Belum ada riwayat pesanan</p>
            <p class="text-xs text-gray-400 mt-1">Pesanan kamu akan muncul di sini setelah kamu melakukan checkout.</p>
            <Link :href="route('products.index')" class="inline-block mt-4 px-5 py-2 rounded-xl text-xs font-bold bg-gradient-to-r from-[#89CFF0] to-[#FF85A1] text-[#060d17]">
              Mulai Belanja →
            </Link>
          </div>
        </div>

        <!-- ═══ TAB 5: GANTI PASSWORD ═══ -->
        <div v-if="activeTab === 'keamanan'" class="pt-8">
          <h3 class="text-lg font-bold text-white mb-2">Keamanan & Ubah Password</h3>
          <p class="text-xs text-gray-400 mb-6">Pastikan akunmu tetap aman dengan kata sandi yang kuat.</p>

          <form @submit.prevent="submitPassword" class="space-y-4 max-w-md">
            <div>
              <label class="block text-xs font-semibold text-gray-300 mb-1.5">Password Saat Ini</label>
              <input v-model="pwdForm.current_password" type="password" required
                     class="w-full px-4 py-2.5 rounded-xl bg-[#060d17]/70 border border-white/10 text-white text-sm focus:border-[#89CFF0] outline-none">
              <span v-if="pwdForm.errors.current_password" class="text-xs text-red-400 mt-1">{{ pwdForm.errors.current_password }}</span>
            </div>
            <div>
              <label class="block text-xs font-semibold text-gray-300 mb-1.5">Password Baru (Min. 8 Karakter)</label>
              <input v-model="pwdForm.password" type="password" required
                     class="w-full px-4 py-2.5 rounded-xl bg-[#060d17]/70 border border-white/10 text-white text-sm focus:border-[#89CFF0] outline-none">
              <span v-if="pwdForm.errors.password" class="text-xs text-red-400 mt-1">{{ pwdForm.errors.password }}</span>
            </div>
            <div>
              <label class="block text-xs font-semibold text-gray-300 mb-1.5">Konfirmasi Password Baru</label>
              <input v-model="pwdForm.password_confirmation" type="password" required
                     class="w-full px-4 py-2.5 rounded-xl bg-[#060d17]/70 border border-white/10 text-white text-sm focus:border-[#89CFF0] outline-none">
            </div>

            <button type="submit" :disabled="pwdForm.processing"
                    class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-[#89CFF0] to-[#FF85A1] text-[#060d17] font-bold text-sm transition hover:scale-105 disabled:opacity-50">
              {{ pwdForm.processing ? 'Menyimpan...' : 'Perbarui Password 🔒' }}
            </button>
          </form>
        </div>
      </div>
    </div>
  </CustomerLayout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import CustomerLayout from '@/Layouts/CustomerLayout.vue';

const props = defineProps({
  user: Object,
  orders: {
    type: Array,
    default: () => [],
  },
  suggestedProducts: {
    type: Array,
    default: () => [],
  },
});

const activeTab = ref('biodata');
const expandedTracking = ref(null);

const tabs = [
  { id: 'biodata', label: 'Biodata & Bias', icon: '👤' },
  { id: 'alamat', label: 'Alamat Pengiriman', icon: '📍' },
  { id: 'wishlist', label: 'Wishlist Saya', icon: '💖', badge: '' },
  { id: 'pesanan', label: 'Pesanan & Resi', icon: '📦' },
  { id: 'keamanan', label: 'Keamanan', icon: '🔒' },
];

// Bias Presets
const biasPresets = [
  { name: 'Wonwoo 🐱', icon: '/images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Gamer Cat/id-11134207-822wj-mpa9euxgvjf04d@resize_w900_nl.webp' },
  { name: 'Jeonghan 👼', icon: '/images/Commission-Porto/CHIBI/Carabiner/SEVENTEEN/Carabiner_Jeonghan.jpeg' },
  { name: 'Hoshi 🐯', icon: '/images/Commission-Porto/CHIBI/FanArt/SEVENTEEN/Hoshi_as_Bokuto_Haikyuu.jpeg' },
  { name: 'BabyTEEN 🍼', icon: '/images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/BabyTEEN/id-11134201-81ztf-mtknc51xpp1g23@resize_w900_nl.webp' },
  { name: 'SVT Wizard 🪄', icon: '/images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/SEVENTEEN Wizard/id-11134207-7ra0g-mdela9ib4ya446.webp' },
];

const provinceList = [
  'Jabodetabek (DKI Jakarta, Bogor, Depok, Tangerang, Bekasi)',
  'Jawa Barat',
  'Jawa Tengah',
  'DI Yogyakarta',
  'Jawa Timur',
  'Banten',
  'Bali',
  'Sumatera Utara',
  'Sumatera Barat',
  'Lampung',
  'Sulawesi Selatan',
  'Kalimantan Timur',
];

// Form
const form = useForm({
  name: props.user.name || '',
  email: props.user.email || '',
  phone: props.user.phone || '',
  avatar: props.user.avatar || biasPresets[0].icon,
  province: props.user.province || '',
  city: props.user.city || '',
  address: props.user.address || '',
  postal_code: props.user.postal_code || '',
});

const formattedPhone = computed({
  get: () => {
    if (!form.phone) return '';
    return form.phone.replace(/^(\+62|62|0)/, '');
  },
  set: (val) => {
    form.phone = '0' + val.replace(/\D/g, '');
  },
});

const userBias = computed(() => {
  const match = biasPresets.find(b => b.icon === form.avatar);
  return match ? match.name : 'SEVENTEEN';
});

const userPoints = computed(() => (props.orders?.length || 0) * 150 + 50);

const activeShipmentCount = computed(() => {
  return (props.orders || []).filter(o => ['processing', 'shipped'].includes(o.status)).length;
});

// Wishlist from localStorage
const wishlistItems = ref([]);

const loadWishlist = () => {
  try {
    const raw = localStorage.getItem('napiripu_wishlist');
    if (raw) {
      wishlistItems.value = JSON.parse(raw);
    } else if (props.suggestedProducts?.length) {
      // Seed with 2 suggested items if empty for demo
      wishlistItems.value = props.suggestedProducts.slice(0, 3).map(p => ({
        id: p.id,
        name: p.name,
        price: p.sale_price || p.price,
        group: 'SEVENTEEN',
        img: getProductImage(p),
      }));
      localStorage.setItem('napiripu_wishlist', JSON.stringify(wishlistItems.value));
    }
  } catch (e) {
    wishlistItems.value = [];
  }
};

const removeFromWishlist = (id) => {
  wishlistItems.value = wishlistItems.value.filter(i => i.id !== id);
  localStorage.setItem('napiripu_wishlist', JSON.stringify(wishlistItems.value));
};

const addWishlistToCart = (item) => {
  router.post(route('cart.add'), {
    product_id: item.id,
    quantity: 1,
  }, {
    preserveScroll: true,
  });
};

// Password form
const pwdForm = useForm({
  current_password: '',
  password: '',
  password_confirmation: '',
});

const submitProfile = () => {
  form.put(route('profile.update'), {
    preserveScroll: true,
  });
};

const submitPassword = () => {
  pwdForm.put(route('profile.password'), {
    preserveScroll: true,
    onSuccess: () => pwdForm.reset(),
  });
};

const toggleOrderTracking = (orderId) => {
  expandedTracking.value = expandedTracking.value === orderId ? null : orderId;
};

const getTrackingSteps = (order) => {
  const st = order.status;
  return [
    { label: 'Pesanan Diterima', done: true },
    { label: 'Pembayaran Valid', done: ['paid', 'processing', 'shipped', 'delivered', 'completed'].includes(st) || !!order.payment },
    { label: 'Sedang Dikemas', done: ['processing', 'shipped', 'delivered', 'completed'].includes(st) },
    { label: 'Dalam Pengiriman', done: ['shipped', 'delivered', 'completed'].includes(st) },
    { label: 'Sampai Tujuan', done: ['delivered', 'completed'].includes(st) },
  ];
};

const copyVoucher = (code) => {
  navigator.clipboard.writeText(code);
  alert(`✨ Kode voucher ${code} berhasil disalin! Gunakan saat checkout.`);
};

const formatPrice = (n) => 'Rp ' + Number(n).toLocaleString('id-ID');
const formatDate = (d) => new Date(d).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });

const getProductImage = (product) => {
  if (product?.images) {
    const imgs = typeof product.images === 'string' ? JSON.parse(product.images) : product.images;
    if (imgs && imgs.length > 0) return '/' + imgs[0];
  }
  return '/images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Birthday Edition/id-11134207-81ztg-mfc49bp9soi171@resize_w900_nl.webp';
};

const statusBadgeClass = (status) => {
  const map = {
    pending: 'bg-yellow-500/20 text-yellow-300 border border-yellow-500/30',
    paid: 'bg-blue-500/20 text-blue-300 border border-blue-500/30',
    processing: 'bg-purple-500/20 text-purple-300 border border-purple-500/30',
    shipped: 'bg-indigo-500/20 text-indigo-300 border border-indigo-500/30',
    delivered: 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30',
    completed: 'bg-green-500/20 text-green-300 border border-green-500/30',
    cancelled: 'bg-red-500/20 text-red-300 border border-red-500/30',
  };
  return map[status] || 'bg-gray-500/20 text-gray-300';
};

onMounted(() => {
  loadWishlist();
});
</script>
