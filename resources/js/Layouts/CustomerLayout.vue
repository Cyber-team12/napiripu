<template>
  <div class="min-h-screen flex flex-col justify-between">
    <div>
      <!-- ═══ ANNOUNCEMENT BAR ═══ -->
      <div v-if="showAnnouncement" class="announcement-bar flex items-center justify-between px-4">
        <div class="overflow-hidden whitespace-nowrap flex-1">
          <p class="inline-block animate-marquee font-mono text-[11px] font-bold tracking-wider text-[#FF85A1]">
            ✨ NAPIRIPU — Official & Fanmade K-Pop Merch Studio | Free Shipping min. Rp 150.000 | Voucher: <span class="text-white underline cursor-pointer" @click="copyVoucher('NAPIRIPU26')">NAPIRIPU26 (15% OFF)</span> ✨
          </p>
        </div>
        <button @click="showAnnouncement = false" class="text-xs text-white/50 hover:text-white ml-2 flex-shrink-0" title="Tutup Pengumuman">
          ✕
        </button>
      </div>

      <!-- ═══ NAVBAR ═══ -->
      <nav class="glass sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div class="flex items-center justify-between h-16">
            <!-- Logo -->
            <Link :href="route('home')" class="flex items-center gap-2 group">
              <span class="text-2xl font-bold font-display gradient-text tracking-tight group-hover:scale-105 transition-transform">
                NAPIRIPU
              </span>
              <span class="text-[9px] font-mono px-1.5 py-0.5 rounded bg-blue-500/20 text-[#89CFF0] font-bold border border-blue-500/30">
                STUDIO
              </span>
            </Link>

            <!-- Desktop Nav Links -->
            <div class="hidden md:flex items-center gap-6">
              <Link :href="route('home')" class="nav-link" :class="{ active: $page.url === '/' }">Home</Link>
              <Link :href="route('products.index')" class="nav-link" :class="{ active: $page.url.startsWith('/products') }">Katalog</Link>
              <Link :href="route('commission.index')" class="nav-link" :class="{ active: $page.url.startsWith('/commission') }">Custom Commission</Link>
              <a href="/#about" class="nav-link">Profil Studio</a>
              <Link v-if="$page.props.auth.user" :href="route('orders.index')" class="nav-link" :class="{ active: $page.url.startsWith('/orders') }">Pesanan Saya</Link>
            </div>

            <!-- Right Actions -->
            <div class="flex items-center gap-2.5 sm:gap-3">
              <!-- Quick Order Tracking Button (Lacak Resi) -->
              <button @click="openQuickTrack" title="Lacak Pesanan / Resi Cepat"
                      class="flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/5 hover:bg-white/10 text-xs font-semibold text-gray-300 hover:text-white border border-white/10 transition">
                <span>🚚</span>
                <span class="hidden sm:inline">Lacak</span>
              </button>

              <!-- Search Button -->
              <button @click="showSearch = !showSearch" title="Cari Produk" class="p-2 rounded-xl hover:bg-white/10 text-gray-300 hover:text-white transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
              </button>

              <!-- Wishlist Indicator Button -->
              <button @click="openWishlist" title="Wishlist Saya" class="p-2 rounded-xl hover:bg-white/10 text-gray-300 hover:text-pink-400 transition relative">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                <span v-if="wishlistCount > 0" class="absolute -top-1 -right-1 w-4 h-4 bg-pink-500 rounded-full text-[10px] text-white flex items-center justify-center font-bold">
                  {{ wishlistCount }}
                </span>
              </button>

              <!-- Cart Button -->
              <Link :href="route('cart.index')" title="Keranjang Belanja" class="p-2 rounded-xl hover:bg-white/10 text-gray-300 hover:text-white transition relative">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                <span v-if="cartCount > 0" class="absolute -top-1 -right-1 w-5 h-5 bg-gradient-to-r from-[#89CFF0] to-[#FF85A1] text-[#060d17] rounded-full text-xs flex items-center justify-center font-bold shadow">
                  {{ cartCount }}
                </span>
              </Link>

              <!-- User Auth Dropdown -->
              <template v-if="$page.props.auth.user">
                <div class="relative" ref="userDropdown">
                  <button @click="showUserMenu = !showUserMenu"
                          class="flex items-center gap-2 p-1.5 rounded-2xl hover:bg-white/10 transition border border-white/10">
                    <div class="w-7 h-7 rounded-xl bg-gradient-to-r from-[#89CFF0] to-[#FF85A1] flex items-center justify-center text-xs font-bold text-[#060d17] overflow-hidden">
                      <img v-if="$page.props.auth.user.avatar" :src="$page.props.auth.user.avatar" class="w-full h-full object-cover">
                      <span v-else>{{ $page.props.auth.user.name.charAt(0).toUpperCase() }}</span>
                    </div>
                    <span class="text-xs font-semibold text-white hidden sm:inline max-w-[100px] truncate">
                      {{ $page.props.auth.user.name }}
                    </span>
                    <span class="text-[10px] text-gray-400">▼</span>
                  </button>

                  <div v-if="showUserMenu" class="absolute right-0 mt-2 w-56 glass rounded-2xl py-2 shadow-2xl border border-white/15 z-50 animate-fadeIn">
                    <div class="px-4 py-2.5 border-b border-white/10">
                      <p class="text-xs font-bold text-white">{{ $page.props.auth.user.name }}</p>
                      <p class="text-[11px] text-gray-400 truncate">{{ $page.props.auth.user.email }}</p>
                      <span class="inline-block mt-1 text-[9px] font-mono px-2 py-0.5 rounded-full bg-pink-500/20 text-[#FF85A1] font-bold">
                        VIP CARAT MEMBER
                      </span>
                    </div>

                    <div class="py-1">
                      <Link :href="route('profile.index')" class="flex items-center gap-2 px-4 py-2 text-xs text-gray-200 hover:bg-white/10 transition font-medium">
                        <span>👤</span>
                        <span>Profil & Akun Saya</span>
                      </Link>
                      <Link :href="route('orders.index')" class="flex items-center gap-2 px-4 py-2 text-xs text-gray-200 hover:bg-white/10 transition font-medium">
                        <span>📦</span>
                        <span>Pesanan & Riwayat</span>
                      </Link>
                      <Link v-if="$page.props.auth.user.role === 'admin'" :href="route('admin.dashboard')" class="flex items-center gap-2 px-4 py-2 text-xs text-yellow-300 hover:bg-white/10 transition font-medium">
                        <span>⚙️</span>
                        <span>Panel Admin</span>
                      </Link>
                    </div>

                    <div class="pt-1 border-t border-white/10">
                      <button @click="logout" class="flex items-center gap-2 w-full text-left px-4 py-2 text-xs text-red-400 hover:bg-white/10 transition font-medium">
                        <span>🚪</span>
                        <span>Keluar Akun</span>
                      </button>
                    </div>
                  </div>
                </div>
              </template>

              <!-- Guest Buttons -->
              <template v-else>
                <div class="flex items-center gap-2">
                  <Link :href="route('login')" class="btn-kpop text-xs !py-1.5 !px-3.5 shadow-md">Masuk</Link>
                </div>
              </template>

              <!-- Mobile Menu Toggle -->
              <button @click="showMobileMenu = !showMobileMenu" class="md:hidden p-2 rounded-xl hover:bg-white/10 text-gray-300">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
              </button>
            </div>
          </div>
        </div>

        <!-- Mobile Menu -->
        <div v-if="showMobileMenu" class="md:hidden border-t border-white/10 px-4 py-3 space-y-1 bg-[#0b1929]/95 backdrop-blur-xl">
          <Link :href="route('home')" class="block py-2 px-3 rounded-xl hover:bg-white/10 text-sm">Home</Link>
          <Link :href="route('products.index')" class="block py-2 px-3 rounded-xl hover:bg-white/10 text-sm">Katalog Produk</Link>
          <Link :href="route('commission.index')" class="block py-2 px-3 rounded-xl hover:bg-white/10 text-sm">Custom Commission</Link>
          <a href="/#about" class="block py-2 px-3 rounded-xl hover:bg-white/10 text-sm">Profil Studio</a>
          <button @click="openQuickTrack" class="w-full text-left py-2 px-3 rounded-xl hover:bg-white/10 text-sm text-[#89CFF0]">
            🚚 Lacak Pengiriman
          </button>
          <template v-if="$page.props.auth.user">
            <Link :href="route('profile.index')" class="block py-2 px-3 rounded-xl hover:bg-white/10 text-sm text-pink-300 font-semibold">
              👤 Profil & Akun Saya
            </Link>
            <Link :href="route('orders.index')" class="block py-2 px-3 rounded-xl hover:bg-white/10 text-sm">Pesanan Saya</Link>
            <button @click="logout" class="block w-full text-left py-2 px-3 rounded-xl hover:bg-white/10 text-sm text-red-400">Keluar</button>
          </template>
        </div>
      </nav>

      <!-- ═══ SEARCH OVERLAY ═══ -->
      <div v-if="showSearch" class="fixed inset-0 z-50 bg-black/80 flex items-start justify-center pt-24 px-4" @click.self="showSearch = false">
        <div class="glass rounded-3xl p-6 w-full max-w-xl mx-auto animate-slideDown shadow-2xl border border-white/20">
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-bold uppercase tracking-wider text-[#89CFF0]">Pencarian Merch K-Pop</h3>
            <button @click="showSearch = false" class="text-gray-400 hover:text-white">✕</button>
          </div>
          <form @submit.prevent="doSearch">
            <div class="relative">
              <input v-model="searchQuery" type="text" placeholder="Ketik nama idol, merch, atau kategori..." autofocus
                     class="w-full bg-[#060d17]/80 border border-white/20 rounded-2xl px-5 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-[#89CFF0] text-sm" />
              <button type="submit" class="absolute right-3 top-2.5 px-4 py-1.5 rounded-xl bg-gradient-to-r from-[#89CFF0] to-[#FF85A1] text-[#060d17] font-bold text-xs">
                Cari
              </button>
            </div>
          </form>
          <div class="mt-4 flex items-center gap-2 flex-wrap text-xs text-gray-400">
            <span>Populer:</span>
            <button @click="searchQuery = 'BabyTEEN'; doSearch()" class="px-2.5 py-1 rounded-lg bg-white/5 hover:bg-white/10 text-gray-300">BabyTEEN</button>
            <button @click="searchQuery = 'Wonwoo'; doSearch()" class="px-2.5 py-1 rounded-lg bg-white/5 hover:bg-white/10 text-gray-300">Wonwoo Edition</button>
            <button @click="searchQuery = 'Cahol'; doSearch()" class="px-2.5 py-1 rounded-lg bg-white/5 hover:bg-white/10 text-gray-300">Photocard Holder</button>
            <button @click="searchQuery = 'Keychain'; doSearch()" class="px-2.5 py-1 rounded-lg bg-white/5 hover:bg-white/10 text-gray-300">Keychain</button>
          </div>
        </div>
      </div>

      <!-- ═══ QUICK ORDER TRACKING MODAL ═══ -->
      <div v-if="showTrackModal" class="fixed inset-0 z-50 bg-black/80 backdrop-blur-md flex items-center justify-center p-4" @click.self="showTrackModal = false">
        <div class="glass-dark rounded-3xl p-6 sm:p-8 w-full max-w-lg shadow-2xl border border-white/20 animate-fadeIn">
          <div class="flex items-center justify-between pb-4 border-b border-white/10">
            <div class="flex items-center gap-2.5">
              <span class="text-2xl">🚚</span>
              <div>
                <h3 class="font-display font-bold text-lg text-white">Lacak Pengiriman Pesanan</h3>
                <p class="text-xs text-gray-400">Masukkan No. Pesanan (misal: NPP-123456 atau 1)</p>
              </div>
            </div>
            <button @click="showTrackModal = false" class="text-gray-400 hover:text-white p-1">✕</button>
          </div>

          <form @submit.prevent="lookupOrder" class="mt-5 flex gap-2">
            <input v-model="trackInput" type="text" placeholder="Masukkan Nomor Pesanan..." required
                   class="flex-1 px-4 py-2.5 rounded-xl bg-[#060d17]/80 border border-white/15 text-white text-sm focus:border-[#89CFF0] outline-none">
            <button type="submit" :disabled="isTrackLoading"
                    class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#89CFF0] to-[#FF85A1] text-[#060d17] font-bold text-xs disabled:opacity-50">
              {{ isTrackLoading ? 'Mencari...' : 'Lacak 🔍' }}
            </button>
          </form>

          <!-- Tracking Result -->
          <div v-if="trackResult" class="mt-6 space-y-4">
            <div class="p-4 rounded-2xl bg-[#060d17]/60 border border-white/10">
              <div class="flex items-center justify-between mb-1.5">
                <span class="font-mono text-sm font-bold text-[#FF85A1]">{{ trackResult.order_number }}</span>
                <span class="text-xs px-2.5 py-0.5 rounded-full capitalize bg-blue-500/20 text-[#89CFF0] font-bold">
                  {{ trackResult.status }}
                </span>
              </div>
              <p class="text-xs text-gray-300">
                Kurir: <span class="text-white font-semibold">{{ trackResult.shipment?.courier_name || 'JNE Express' }}</span>
                <span v-if="trackResult.shipment?.tracking_number" class="ml-2 font-mono text-[#89CFF0]">
                  (Resi: {{ trackResult.shipment.tracking_number }})
                </span>
              </p>
            </div>

            <!-- Visual 5-Step Progress -->
            <div class="p-4 rounded-2xl bg-[#0b1929] border border-white/10">
              <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400 mb-3">Status Pengiriman Real-Time</p>
              <div class="grid grid-cols-5 gap-1.5 text-center">
                <div v-for="(step, i) in getLookupSteps(trackResult)" :key="i" class="space-y-1">
                  <div class="w-7 h-7 mx-auto rounded-full flex items-center justify-center text-xs font-bold"
                       :class="step.done ? 'bg-pink-500 text-black shadow' : 'bg-white/10 text-gray-500'">
                    {{ step.done ? '✓' : i + 1 }}
                  </div>
                  <p class="text-[9px] font-bold leading-tight" :class="step.done ? 'text-white' : 'text-gray-500'">
                    {{ step.label }}
                  </p>
                </div>
              </div>
            </div>
          </div>

          <div v-if="trackError" class="mt-4 p-3 rounded-xl bg-red-500/10 border border-red-500/20 text-xs text-red-300 text-center">
            {{ trackError }}
          </div>
        </div>
      </div>

      <!-- ═══ MAIN CONTENT ═══ -->
      <main>
        <slot />
      </main>
    </div>

    <!-- ═══ FOOTER ═══ -->
    <footer class="glass-dark mt-20 border-t border-white/10">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
          <div>
            <h3 class="text-xl font-bold font-display gradient-text mb-2">NAPIRIPU</h3>
            <p class="text-xs text-gray-400 leading-relaxed">
              Official & Fanmade K-Pop Merchandise Studio — Handcrafted with love in Indonesia for Carats & K-Pop fans around the globe ✨
            </p>
            <div class="mt-4 flex items-center gap-3">
              <a href="https://instagram.com/napiripu" target="_blank" class="w-8 h-8 rounded-xl bg-white/10 flex items-center justify-center text-xs hover:bg-pink-500/20 text-pink-300 transition">IG</a>
              <a href="https://tiktok.com/@napiripu" target="_blank" class="w-8 h-8 rounded-xl bg-white/10 flex items-center justify-center text-xs hover:bg-blue-500/20 text-blue-300 transition">TK</a>
              <a href="https://wa.me/6281234567890" target="_blank" class="w-8 h-8 rounded-xl bg-white/10 flex items-center justify-center text-xs hover:bg-green-500/20 text-green-300 transition">WA</a>
            </div>
          </div>

          <div>
            <h4 class="font-semibold text-white text-sm mb-3">Navigasi Utama</h4>
            <ul class="space-y-2 text-xs text-gray-400">
              <li><Link :href="route('home')" class="hover:text-[#89CFF0] transition">Beranda</Link></li>
              <li><Link :href="route('products.index')" class="hover:text-[#89CFF0] transition">Katalog Produk</Link></li>
              <li><Link :href="route('commission.index')" class="hover:text-[#89CFF0] transition">Custom Commission (Chibi / Normal)</Link></li>
              <li><a href="/#about" class="hover:text-[#89CFF0] transition">Profil Studio NAPIRIPU</a></li>
            </ul>
          </div>

          <div>
            <h4 class="font-semibold text-white text-sm mb-3">Bantuan & Layanan</h4>
            <ul class="space-y-2 text-xs text-gray-400">
              <li><button @click="openQuickTrack" class="hover:text-[#89CFF0] transition text-left">Lacak Pengiriman Resi</button></li>
              <li><a href="/#faq" class="hover:text-[#89CFF0] transition">FAQ & Panduan Order</a></li>
              <li><a href="/#gate" class="hover:text-[#89CFF0] transition">Hubungi CS / Admin</a></li>
            </ul>
          </div>

          <div>
            <h4 class="font-semibold text-white text-sm mb-3">Voucher Spesial</h4>
            <div class="p-3 rounded-2xl bg-white/5 border border-white/10 text-xs space-y-2">
              <p class="text-gray-300">Gunakan kode promo saat checkout:</p>
              <div class="flex items-center justify-between p-2 rounded-xl bg-[#060d17] border border-pink-500/30">
                <span class="font-mono font-bold text-[#FF85A1]">NAPIRIPU26</span>
                <button @click="copyVoucher('NAPIRIPU26')" class="text-[10px] px-2 py-0.5 rounded bg-pink-500/20 text-pink-300 hover:bg-pink-500/30 font-bold">
                  Salin
                </button>
              </div>
            </div>
          </div>
        </div>

        <div class="border-t border-white/10 mt-8 pt-6 flex flex-col sm:flex-row items-center justify-between text-xs text-gray-500 gap-2">
          <p>© 2026 NAPIRIPU Studio. Semua hak cipta dilindungi.</p>
          <p class="text-gray-400">Crafted with 💖 for Carats & K-Pop Lovers</p>
        </div>
      </div>
    </footer>

    <!-- ═══ INTERACTIVE K-POP AMBIENT MUSIC / SOUND PLAYER WIDGET ═══ -->
    <div class="fixed bottom-5 right-5 z-40 flex items-center gap-2">
      <div v-if="!isMusicMinimized"
           class="p-2.5 pl-3.5 pr-3 rounded-2xl glass-dark border border-white/15 shadow-2xl flex items-center gap-3 animate-fadeIn">
        <!-- Soundwave Equalizer Animation -->
        <div class="flex items-center gap-0.5 h-4">
          <div v-for="n in 4" :key="n"
               class="w-1 bg-gradient-to-t from-[#89CFF0] to-[#FF85A1] rounded-full"
               :class="isPlayingMusic ? 'animate-pulse' : 'h-1.5'"
               :style="{ height: isPlayingMusic ? (10 + (n * 3)) + 'px' : '4px', animationDuration: (0.4 + (n * 0.2)) + 's' }"></div>
        </div>
        <div>
          <p class="text-[10px] font-bold text-white tracking-wider">NAPIRIPU Lo-Fi</p>
          <p class="text-[9px] text-gray-400 font-mono">{{ isPlayingMusic ? 'Playing SVT Beat 🎵' : 'Audio Muted' }}</p>
        </div>
        <button @click="toggleMusic" class="w-7 h-7 rounded-full bg-pink-500 text-[#060d17] flex items-center justify-center text-xs font-bold hover:scale-110 transition shadow">
          {{ isPlayingMusic ? '⏸' : '▶' }}
        </button>
        <button @click="isMusicMinimized = true" class="text-[10px] text-gray-400 hover:text-white ml-1">✕</button>
      </div>

      <button v-else @click="isMusicMinimized = false"
              class="w-10 h-10 rounded-2xl glass border border-white/15 text-sm flex items-center justify-center hover:scale-110 transition shadow-xl"
              title="Buka K-Pop Ambient Player">
        🎵
      </button>
    </div>

    <!-- Hidden Audio Element -->
    <audio ref="audioPlayer" loop src="https://cdn.pixabay.com/download/audio/2022/05/27/audio_1808fbf07a.mp3?filename=lofi-study-112191.mp3"></audio>

    <!-- ═══ GLOBAL TOAST NOTIFICATION ═══ -->
    <Transition name="slide-up">
      <div v-if="toast.show"
           class="fixed bottom-6 left-6 z-50 glass-dark rounded-2xl px-5 py-3 border border-white/20 shadow-2xl flex items-center gap-3 text-xs text-white">
        <span class="text-base">{{ toast.type === 'success' ? '✨' : 'ℹ️' }}</span>
        <span>{{ toast.message }}</span>
        <button @click="toast.show = false" class="text-gray-400 hover:text-white ml-2 text-xs">✕</button>
      </div>
    </Transition>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';

defineProps({
  cartCount: { type: Number, default: 0 },
});

const page = usePage();

const showAnnouncement = ref(true);
const showSearch = ref(false);
const showMobileMenu = ref(false);
const showUserMenu = ref(false);
const showTrackModal = ref(false);
const searchQuery = ref('');

// Wishlist Count
const wishlistCount = ref(0);

const updateWishlistCount = () => {
  try {
    const raw = localStorage.getItem('napiripu_wishlist');
    if (raw) {
      const list = JSON.parse(raw);
      wishlistCount.value = list.length;
    } else {
      wishlistCount.value = 0;
    }
  } catch (e) {
    wishlistCount.value = 0;
  }
};

const openWishlist = () => {
  if (page.props.auth.user) {
    router.visit(route('profile.index') + '?tab=wishlist');
  } else {
    showToast('Silakan masuk untuk melihat wishlist lengkap!', 'info');
  }
};

// Quick Tracking Modal
const trackInput = ref('');
const trackResult = ref(null);
const trackError = ref(null);
const isTrackLoading = ref(false);

const openQuickTrack = () => {
  showTrackModal.value = true;
  trackResult.value = null;
  trackError.value = null;
};

const lookupOrder = async () => {
  if (!trackInput.value.trim()) return;
  isTrackLoading.value = true;
  trackError.value = null;
  trackResult.value = null;

  try {
    const res = await fetch(`/orders/lookup/${encodeURIComponent(trackInput.value.trim())}`);
    const data = await res.json();
    if (res.ok && data.success) {
      trackResult.value = data.order;
    } else {
      trackError.value = data.message || 'Nomor pesanan tidak ditemukan.';
    }
  } catch (e) {
    trackError.value = 'Gagal menghubungi server pelacakan.';
  } finally {
    isTrackLoading.value = false;
  }
};

const getLookupSteps = (order) => {
  const st = order.status;
  return [
    { label: 'Diterima', done: true },
    { label: 'Lunas', done: ['paid', 'processing', 'shipped', 'delivered', 'completed'].includes(st) || !!order.payment },
    { label: 'Dikemas', done: ['processing', 'shipped', 'delivered', 'completed'].includes(st) },
    { label: 'Dikirim', done: ['shipped', 'delivered', 'completed'].includes(st) },
    { label: 'Selesai', done: ['delivered', 'completed'].includes(st) },
  ];
};

// Audio Player
const audioPlayer = ref(null);
const isPlayingMusic = ref(false);
const isMusicMinimized = ref(false);

const toggleMusic = () => {
  if (!audioPlayer.value) return;
  if (isPlayingMusic.value) {
    audioPlayer.value.pause();
    isPlayingMusic.value = false;
  } else {
    audioPlayer.value.play().then(() => {
      isPlayingMusic.value = true;
    }).catch(() => {
      isPlayingMusic.value = false;
    });
  }
};

// Global Toast
const toast = ref({ show: false, message: '', type: 'success' });
let toastTimeout = null;

const showToast = (message, type = 'success') => {
  if (toastTimeout) clearTimeout(toastTimeout);
  toast.value = { show: true, message, type };
  toastTimeout = setTimeout(() => {
    toast.value.show = false;
  }, 3500);
};

const copyVoucher = (code) => {
  navigator.clipboard.writeText(code);
  showToast(`✨ Kode voucher ${code} berhasil disalin!`);
};

const doSearch = () => {
  if (searchQuery.value.trim()) {
    router.get(route('products.index'), { search: searchQuery.value });
    showSearch.value = false;
  }
};

const logout = () => {
  router.post(route('logout'));
  showUserMenu.value = false;
};

// Event Listeners for Toast & Wishlist
const handleToastEvent = (e) => {
  if (e.detail?.message) {
    showToast(e.detail.message, e.detail.type || 'success');
  }
};

onMounted(() => {
  updateWishlistCount();
  window.addEventListener('napiripu-wishlist-updated', updateWishlistCount);
  window.addEventListener('napiripu-toast', handleToastEvent);

  if (page.props.flash?.success) {
    showToast(page.props.flash.success, 'success');
  }
});

onUnmounted(() => {
  window.removeEventListener('napiripu-wishlist-updated', updateWishlistCount);
  window.removeEventListener('napiripu-toast', handleToastEvent);
  if (audioPlayer.value) {
    audioPlayer.value.pause();
  }
});
</script>

<style scoped>
.nav-link {
  font-size: 0.875rem;
  font-weight: 500;
  color: #c8cdd3;
  transition: all 0.2s;
  position: relative;
  padding: 0.25rem 0;
}
.nav-link:hover, .nav-link.active {
  color: #fff;
}
.nav-link.active::after {
  content: '';
  position: absolute;
  bottom: -4px;
  left: 0;
  width: 100%;
  height: 2px;
  border-radius: 2px;
  background: linear-gradient(135deg, #89CFF0, #FF85A1);
}
.slide-up-enter-active, .slide-up-leave-active {
  transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}
.slide-up-enter-from, .slide-up-leave-to {
  opacity: 0;
  transform: translateY(20px);
}
@keyframes marquee {
  0% { transform: translateX(100%); }
  100% { transform: translateX(-100%); }
}
.animate-marquee {
  animation: marquee 25s linear infinite;
}
</style>
