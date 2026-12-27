<template>
  <CustomerLayout>
    <Head title="Profil Saya - NAPIRIPU Carat" />

    <div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="mb-10 grid lg:grid-cols-3 gap-6 items-stretch">
        <div
          class="lg:col-span-1 p-6 rounded-3xl relative overflow-hidden flex flex-col justify-between vip-card hover:scale-[1.01] transition-transform duration-300"
        >
          <div
            aria-hidden="true"
            class="pointer-events-none absolute -top-12 -right-12 w-40 h-40 rounded-full opacity-25"
            style="background:radial-gradient(circle,var(--accent-bl),transparent 70%);filter:blur(40px);"
          ></div>
          <div
            aria-hidden="true"
            class="pointer-events-none absolute -bottom-12 -left-12 w-40 h-40 rounded-full opacity-25"
            style="background:radial-gradient(circle,var(--accent-pk),transparent 70%);filter:blur(40px);"
          ></div>

          <div class="relative z-10">
            <div class="flex items-center justify-between mb-4">
              <div class="flex items-center gap-2">
                <span
                  class="text-[11px] font-mono font-bold tracking-widest px-2.5 py-1 rounded-full border"
                  style="color:var(--accent-pk);border-color:rgba(255,133,161,.35);background:rgba(255,133,161,.12);"
                >
                  VIP CARAT MEMBER
                </span>
              </div>
              <div class="flex items-center gap-2">
                <div
                  class="w-6 h-6 rounded-lg flex items-center justify-center keep-dark-text text-[#060d17] bg-gradient-to-br from-[#89CFF0] to-[#FF85A1] shadow"
                >
                  <svg aria-hidden="true" width="12" height="12" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2L14.8 9.2L22 12L14.8 14.8L12 22L9.2 14.8L2 12L9.2 9.2L12 2Z" />
                  </svg>
                </div>
                <span class="font-display font-bold text-lg text-white">NAPIRIPU<span style="color:var(--accent-pk);">.</span></span>
              </div>
            </div>

            <div class="flex items-center gap-4 mt-6">
              <button
                type="button"
                @click="activeTab = 'biodata'"
                aria-label="Pilih avatar profil"
                class="relative group cursor-pointer text-left"
              >
                <div
                  class="w-16 h-16 rounded-2xl p-0.5 bg-gradient-to-tr from-[#89CFF0] to-[#FF85A1] shadow-md transition-transform group-hover:scale-105"
                >
                  <div
                    class="w-full h-full rounded-[14px] overflow-hidden flex items-center justify-center"
                    style="background:var(--nv2);"
                  >
                    <img
                      v-if="user.avatar"
                      :src="user.avatar"
                      :alt="'Avatar ' + user.name"
                      class="w-full h-full object-cover"
                    >
                    <span v-else class="text-2xl font-bold font-display gradient-text">
                      {{ user.name.charAt(0).toUpperCase() }}
                    </span>
                  </div>
                </div>
                <div
                  class="absolute -bottom-1 -right-1 w-6 h-6 rounded-full bg-gradient-to-r from-[#89CFF0] to-[#FF85A1] text-[#060d17] keep-dark-text flex items-center justify-center shadow"
                >
                  <svg
                    aria-hidden="true"
                    class="w-3 h-3"
                    fill="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"
                    />
                  </svg>
                </div>
              </button>
              <div>
                <h1 class="text-lg font-bold text-white leading-tight">{{ user.name }}</h1>
                <p class="text-xs text-gray-400 mt-0.5">{{ user.email }}</p>
                <div
                  class="flex items-center gap-2 mt-2 text-[11px] font-mono tabular-nums"
                  style="color:var(--accent-bl);"
                >
                  <span>Bias: {{ userBias || 'SEVENTEEN' }}</span>
                  <span aria-hidden="true">•</span>
                  <span>Point: {{ userPoints }} PTS</span>
                </div>
              </div>
            </div>
          </div>

          <div class="mt-8 pt-4 border-t border-white/10 flex items-center justify-between">
            <div>
              <p class="text-[9px] uppercase tracking-widest text-gray-400 font-mono">Member ID</p>
              <p class="font-mono tabular-nums text-xs font-bold text-white tracking-wider">NPP-CARAT-{{ String(user.id).padStart(6, '0') }}</p>
            </div>
            <div class="flex items-center gap-0.5 h-6 opacity-60" aria-hidden="true">
              <div
                v-for="n in 24"
                :key="n"
                :style="{ width: (n % 3 === 0 ? '3px' : '1.5px'), height: '100%', background: 'var(--wh)' }"
              ></div>
            </div>
          </div>
        </div>

        <div class="lg:col-span-2 grid sm:grid-cols-3 gap-4">
          <div class="glass-card p-5 flex flex-col justify-between transition-all hover:-translate-y-1">
            <div class="flex items-center justify-between text-gray-400 text-xs">
              <span class="font-semibold uppercase tracking-wider text-[11px]">Total Pesanan</span>
              <span class="p-2 rounded-lg" style="background:rgba(137,207,240,.14);color:var(--accent-bl);">
                <svg
                  aria-hidden="true"
                  class="w-4 h-4"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"
                  />
                </svg>
              </span>
            </div>
            <div class="mt-4">
              <p class="text-3xl font-bold font-display tabular-nums text-white">{{ orderStats.total }}</p>
              <p class="text-[11px] text-gray-400 mt-1">Pesanan tersimpan di akun</p>
            </div>
          </div>

          <div class="glass-card p-5 flex flex-col justify-between transition-all hover:-translate-y-1">
            <div class="flex items-center justify-between text-gray-400 text-xs">
              <span class="font-semibold uppercase tracking-wider text-[11px]">Dalam Pengiriman</span>
              <span class="p-2 rounded-lg" style="background:rgba(255,133,161,.14);color:var(--accent-pk);">
                <svg
                  aria-hidden="true"
                  class="w-4 h-4"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  viewBox="0 0 24 24"
                >
                  <path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2" /><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/>
                </svg>
              </span>
            </div>
            <div class="mt-4">
              <p
                class="text-3xl font-bold font-display tabular-nums"
                style="color:var(--accent-pk);"
              >
                {{ orderStats.in_transit }}
              </p>
              <p class="text-[11px] text-gray-400 mt-1">Paket sedang menuju rumahmu</p>
            </div>
          </div>

          <div class="glass-card p-5 flex flex-col justify-between transition-all hover:-translate-y-1">
            <div class="flex items-center justify-between text-gray-400 text-xs">
              <span class="font-semibold uppercase tracking-wider text-[11px]">Promo Aktif</span>
              <span class="p-2 rounded-lg bg-amber-500/15 text-amber-500">
                <svg
                  aria-hidden="true"
                  class="w-4 h-4"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"
                  /><path stroke-linecap="round" stroke-linejoin="round" d="M13 5v2m0 4v2m0 4v2"/>
                </svg>
              </span>
            </div>
            <div class="mt-4">
              <p class="text-3xl font-bold font-display tabular-nums text-white">{{ activePromotions?.length || 0 }} Promo</p>
              <button
                v-if="activePromotions?.length > 0"
                type="button"
                @click="copyVoucher(activePromotions[0].code)"
                class="text-[11px] text-left hover:underline mt-1 block font-mono"
                style="color:var(--accent-bl);"
              >
                Salin {{ activePromotions[0].code }} ({{ promoLabel(activePromotions[0]) }})
              </button>
              <p v-else class="text-[11px] text-gray-400 mt-1">Belum ada kode promo aktif</p>
            </div>
          </div>
        </div>
      </div>

      <div class="glass-dark rounded-3xl p-6 sm:p-8 shadow-2xl border border-white/10">
        <div
          class="flex items-center gap-2 overflow-x-auto pb-4 border-b border-white/10 no-sb"
          style="scrollbar-width:none;"
        >
          <button
            v-for="tab in tabs"
            :key="tab.id"
            type="button"
            @click="activeTab = tab.id"
            class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-semibold uppercase tracking-wider transition-all whitespace-nowrap"
            :class="activeTab === tab.id ? 'bg-gradient-to-r from-[#89CFF0] to-[#FF85A1] text-[#060d17] keep-dark-text font-bold shadow-lg' : 'glass text-gray-300 hover:text-white'"
          >
            <svg
              v-if="tab.id === 'biodata'"
              aria-hidden="true"
              class="w-4 h-4"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
              viewBox="0 0 24 24"
            >
              <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" /><circle cx="12" cy="7" r="4"/>
            </svg>
            <svg
              v-else-if="tab.id === 'alamat'"
              aria-hidden="true"
              class="w-4 h-4"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
              viewBox="0 0 24 24"
            >
              <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" /><circle cx="12" cy="10" r="3"/>
            </svg>
            <svg
              v-else-if="tab.id === 'wishlist'"
              aria-hidden="true"
              class="w-4 h-4"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
              viewBox="0 0 24 24"
            >
              <path
                d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"
              />
            </svg>
            <svg
              v-else-if="tab.id === 'pesanan'"
              aria-hidden="true"
              class="w-4 h-4"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
              viewBox="0 0 24 24"
            >
              <path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
            <svg
              v-else
              aria-hidden="true"
              class="w-4 h-4"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
              viewBox="0 0 24 24"
            >
              <rect width="18" height="11" x="3" y="11" rx="2" ry="2" /><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
            </svg>
            <span>{{ tab.label }}</span>
            <span
              v-if="tab.badge"
              class="ml-1 px-1.5 py-0.2 rounded-md text-[10px] bg-pink-600 text-white keep-white font-bold tabular-nums"
            >
              {{ tab.badge }}
            </span>
          </button>
        </div>

        <div v-if="activeTab === 'biodata'" class="pt-8">
          <h3 class="text-lg font-bold text-white mb-2 font-display uppercase tracking-wide">Informasi Akun & Idol Favorit</h3>
          <p class="text-xs text-gray-400 mb-6">Sesuaikan identitas profil dan pilih bias favoritmu untuk personalisasi tokomu.</p>

          <form @submit.prevent="submitProfile" class="space-y-6 max-w-2xl">
            <div>
              <span class="lbl mb-2.5 block">PILIH AVATAR BIAS (K-POP IDOL ICON)</span>
              <div class="flex flex-wrap gap-3">
                <button
                  v-for="bias in biasPresets"
                  :key="bias.name"
                  type="button"
                  @click="form.avatar = bias.icon"
                  class="flex items-center gap-2.5 p-2 pr-3.5 rounded-2xl border transition-all text-xs hover:scale-[1.02]"
                  :class="form.avatar === bias.icon ? 'border-[#FF85A1] bg-pink-500/20 text-white font-semibold shadow' : 'glass text-gray-300 hover:border-white/30'"
                >
                  <img :src="bias.icon" :alt="bias.name" class="w-8 h-8 rounded-lg object-cover">
                  <span class="font-semibold">{{ bias.name }}</span>
                </button>
              </div>
              <p v-if="form.errors.avatar" role="alert" class="text-xs text-red-400 mt-1">{{ form.errors.avatar }}</p>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
              <div>
                <label for="prof-name" class="lbl mb-1.5">NAMA LENGKAP</label>
                <input
                  id="prof-name"
                  v-model="form.name"
                  type="text"
                  maxlength="255"
                  required
                  class="inp text-sm"
                  :class="{ '!border-red-500': form.errors.name }"
                  placeholder="Nama lengkapmu"
                >
                <span v-if="form.errors.name" class="text-xs text-red-400 mt-1 block">{{ form.errors.name }}</span>
              </div>
              <div>
                <label for="prof-email" class="lbl mb-1.5">ALAMAT EMAIL</label>
                <input
                  id="prof-email"
                  v-model="form.email"
                  type="email"
                  maxlength="255"
                  required
                  class="inp text-sm"
                  :class="{ '!border-red-500': form.errors.email }"
                  placeholder="email@contoh.com"
                >
                <span v-if="form.errors.email" class="text-xs text-red-400 mt-1 block">{{ form.errors.email }}</span>
              </div>
            </div>

            <div>
              <label for="prof-phone" class="lbl mb-1.5">NOMOR WHATSAPP / TELEPON (UNTUK NOTIFIKASI RESI)</label>
              <div class="relative">
                <span class="absolute left-4 top-2.5 text-sm text-gray-400 font-mono tabular-nums">+62</span>
                <input
                  id="prof-phone"
                  v-model="formattedPhone"
                  type="tel"
                  maxlength="19"
                  placeholder="812-3456-7890"
                  class="inp text-sm !pl-14"
                  :class="{ '!border-red-500': form.errors.phone }"
                >
              </div>
              <span v-if="form.errors.phone" class="text-xs text-red-400 mt-1 block">{{ form.errors.phone }}</span>
            </div>

            <button
              type="submit"
              :disabled="form.processing"
              class="btn-kpop !w-auto !py-2.5 !px-6 text-sm disabled:opacity-50"
            >
              {{ form.processing ? 'Menyimpan...' : 'Simpan Perubahan' }}
            </button>
          </form>
        </div>

        <div v-if="activeTab === 'alamat'" class="pt-8">
          <h3 class="text-lg font-bold text-white mb-2 font-display uppercase tracking-wide">Alamat Pengiriman Utama</h3>
          <p class="text-xs text-gray-400 mb-6">Alamat ini otomatis digunakan untuk kalkulasi ongkir kilat saat checkout.</p>

          <form @submit.prevent="submitProfile" class="space-y-4 max-w-2xl">
            <div class="grid sm:grid-cols-2 gap-4">
              <div>
                <label for="prof-province" class="lbl mb-1.5">PROVINSI</label>
                <select
                  id="prof-province"
                  v-model="form.province"
                  class="inp text-sm"
                  :class="{ '!border-red-500': form.errors.province }"
                >
                  <option value="">— Pilih Provinsi —</option>
                  <option v-for="prov in provinceList" :key="prov" :value="prov">{{ prov }}</option>
                </select>
                <p v-if="form.errors.province" role="alert" class="text-xs text-red-400 mt-1">{{ form.errors.province }}</p>
              </div>
              <div>
                <label for="prof-city" class="lbl mb-1.5">KOTA / KABUPATEN</label>
                <input
                  id="prof-city"
                  v-model="form.city"
                  type="text"
                  maxlength="100"
                  placeholder="Contoh: Jakarta Selatan, Surabaya"
                  class="inp text-sm"
                  :class="{ '!border-red-500': form.errors.city }"
                >
                <p v-if="form.errors.city" role="alert" class="text-xs text-red-400 mt-1">{{ form.errors.city }}</p>
              </div>
            </div>

            <div class="grid sm:grid-cols-3 gap-4">
              <div class="sm:col-span-2">
                <label for="prof-address" class="lbl mb-1.5">ALAMAT LENGKAP (JALAN, NO. RUMAH, RT/RW, PATOKAN)</label>
                <textarea
                  id="prof-address"
                  v-model="form.address"
                  rows="3"
                  maxlength="500"
                  placeholder="Jl. Mawar No. 17, RT 01/RW 02..."
                  class="inp text-sm"
                  :class="{ '!border-red-500': form.errors.address }"
                ></textarea>
                <p v-if="form.errors.address" role="alert" class="text-xs text-red-400 mt-1">{{ form.errors.address }}</p>
              </div>
              <div>
                <label for="prof-postal" class="lbl mb-1.5">KODE POS</label>
                <input
                  id="prof-postal"
                  v-model="form.postal_code"
                  type="text"
                  maxlength="10"
                  placeholder="12345"
                  class="inp text-sm"
                  :class="{ '!border-red-500': form.errors.postal_code }"
                >
                <p v-if="form.errors.postal_code" role="alert" class="text-xs text-red-400 mt-1">{{ form.errors.postal_code }}</p>
              </div>
            </div>

            <button
              type="submit"
              :disabled="form.processing"
              class="btn-kpop !w-auto !py-2.5 !px-6 text-sm disabled:opacity-50"
            >
              {{ form.processing ? 'Menyimpan...' : 'Simpan Alamat' }}
            </button>
          </form>
        </div>

        <div v-if="activeTab === 'wishlist'" class="pt-8">
          <div class="flex items-center justify-between mb-6">
            <div>
              <h3 class="text-lg font-bold text-white font-display uppercase tracking-wide">Wishlist Produk Impian</h3>
              <p class="text-xs text-gray-400 mt-0.5">Produk official & fanmade yang kamu simpan untuk checkout nanti.</p>
            </div>
            <span
              class="text-xs px-3 py-1 rounded-md font-mono tabular-nums font-bold border"
              style="color:var(--accent-pk);border-color:rgba(219,39,119,.3);background:rgba(219,39,119,.08);"
            >
              {{ wishlistItems.length }} Favorit
            </span>
          </div>

          <div v-if="wishlistItems.length > 0" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
            <div
              v-for="item in wishlistItems"
              :key="item.id"
              class="p-card flex flex-col justify-between group"
            >
              <div class="relative overflow-hidden rounded-xl aspect-square mb-3">
                <img
                  :src="item.img"
                  :alt="item.name"
                  class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
                >
                <button
                  type="button"
                  @click="removeFromWishlist(item.id)"
                  aria-label="Hapus dari wishlist"
                  title="Hapus dari wishlist"
                  class="absolute top-2 right-2 w-7 h-7 rounded-full bg-black/70 text-white keep-white flex items-center justify-center border border-white/15 hover:bg-red-600 transition-all hover:scale-110"
                >
                  <svg
                    aria-hidden="true"
                    class="w-3.5 h-3.5"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewBox="0 0 24 24"
                  >
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                  </svg>
                </button>
              </div>
              <div>
                <span
                  class="text-[9px] font-bold tracking-widest uppercase font-mono"
                  style="color:var(--accent-bl);"
                >
                  {{ item.group || 'SEVENTEEN' }}
                </span>
                <h4 class="text-xs font-semibold text-white line-clamp-2 mt-0.5">{{ item.name }}</h4>
                <p
                  class="text-xs font-mono tabular-nums font-bold mt-1.5"
                  style="color:var(--accent-pk);"
                >
                  {{ formatPrice(item.price) }}
                </p>
              </div>
              <button
                type="button"
                @click="addWishlistToCart(item)"
                class="mt-3 w-full py-2 rounded-lg text-xs font-bold btn-kpop"
              >
                + Keranjang
              </button>
            </div>
          </div>

          <div v-else class="text-center py-16 text-gray-400 space-y-3">
            <div class="w-12 h-12 mx-auto rounded-xl glass flex items-center justify-center">
              <svg
                aria-hidden="true"
                class="w-6 h-6"
                style="color:var(--accent-pk);"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"
                />
              </svg>
            </div>
            <p class="text-sm font-semibold text-white">Wishlist kamu masih kosong</p>
            <p class="text-xs text-gray-400 max-w-sm mx-auto">Klik ikon hati pada produk di katalog untuk menyimpannya di sini.</p>
            <Link
              href="/#catalog"
              class="inline-block mt-2 px-5 py-2 rounded-lg text-xs font-bold btn-kpop !w-auto"
            >
              Jelajahi Katalog
            </Link>
          </div>
        </div>

        <div v-if="activeTab === 'pesanan'" class="pt-8">
          <div class="flex items-center justify-between mb-6">
            <div>
              <h3 class="text-lg font-bold text-white font-display uppercase tracking-wide">Riwayat & Lacak Pengiriman</h3>
              <p class="text-xs text-gray-400 mt-0.5">Pantau status pesanan dan posisi resi paket secara real-time.</p>
            </div>
            <Link v-if="orderStats.total > orders.length" :href="route('orders.index')" class="text-sm hover:underline">
              Lihat semua pesanan
            </Link>
          </div>

          <div v-if="orders.length > 0" class="space-y-4">
            <div
              v-for="order in orders"
              :key="order.id"
              class="glass rounded-2xl p-5 border border-white/10 transition-all hover:border-[#89CFF0]/40"
            >
              <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-white/10">
                <div class="flex items-center gap-3">
                  <span
                    class="font-mono tabular-nums text-sm font-bold"
                    style="color:var(--accent-pk);"
                  >
                    {{ order.order_number }}
                  </span>
                  <span class="text-xs text-gray-400">{{ formatDate(order.created_at) }}</span>
                </div>
                <div class="flex items-center gap-2">
                  <span
                    class="px-2.5 py-0.5 rounded-full text-xs font-semibold"
                    :class="statusBadgeClass(order.status)"
                  >
                    {{ statusLabel(order.status) }}
                  </span>
                  <Link
                    :href="route('orders.show', order.id)"
                    class="text-xs font-semibold hover:underline"
                    style="color:var(--accent-bl);"
                  >
                    Detail Pesanan
                  </Link>
                </div>
              </div>

              <div class="py-3 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                  <div
                    class="w-12 h-12 rounded-lg bg-white/5 overflow-hidden flex-shrink-0 border border-white/10"
                  >
                    <img
                      v-if="order.items?.[0]?.product"
                      :src="getProductImage(order.items[0].product)"
                      :alt="order.items[0].product?.name || 'Produk pesanan'"
                      class="w-full h-full object-cover"
                    >
                  </div>
                  <div>
                    <p class="text-xs font-semibold text-white">
                      {{ order.items?.[0]?.product?.name || 'Pesanan Merch' }}
                      <span v-if="order.items?.length > 1" class="text-gray-400 font-normal">
                        + {{ order.items.length - 1 }} produk lainnya
                      </span>
                    </p>
                    <p v-if="canTrackOrderShipment(order)" class="text-[11px] text-gray-400 mt-0.5">
                      Kurir: <span class="text-white">{{ order.shipment?.courier_name || order.shipping_courier?.toUpperCase() || 'Menunggu proses' }}</span>
                      <span
                        v-if="order.shipment?.tracking_number"
                        class="ml-2 font-mono tabular-nums"
                        style="color:var(--accent-bl);"
                      >
                        Resi: {{ order.shipment.tracking_number }}
                      </span>
                    </p>
                    <p
                      v-else
                      class="text-[11px] mt-0.5"
                      :class="isOrderPaymentFailed(order) ? 'text-red-400' : 'text-gray-400'"
                    >
                      {{ isOrderPaymentFailed(order) ? 'Tidak ada pengiriman (dibatalkan / belum dibayar)' : 'Menunggu konfirmasi pembayaran sebelum pengiriman dibuat' }}
                    </p>
                  </div>
                </div>
                <div class="text-right">
                  <p class="text-[10px] uppercase text-gray-400 tracking-wider">Total Belanja</p>
                  <p
                    class="text-sm font-mono tabular-nums font-bold"
                    style="color:var(--accent-pk);"
                  >
                    {{ formatPrice(order.total || order.total_amount || 0) }}
                  </p>
                </div>
              </div>

              <div
                v-if="canTrackOrderShipment(order)"
                class="pt-2 border-t border-white/10 flex items-center justify-between"
              >
                <button
                  type="button"
                  @click="toggleOrderTracking(order.id)"
                  class="text-xs font-semibold flex items-center gap-1.5 hover:underline transition-colors duration-150"
                  style="color:var(--accent-bl);"
                >
                  <svg
                    aria-hidden="true"
                    class="w-3.5 h-3.5"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewBox="0 0 24 24"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"
                    /><circle cx="12" cy="10" r="3"/>
                  </svg>
                  <span>{{ expandedTracking === order.id ? 'Tutup Status Pelacakan' : 'Lacak Live Status Paket' }}</span>
                  <svg
                    aria-hidden="true"
                    class="w-3.5 h-3.5 transition-transform duration-150"
                    :class="expandedTracking === order.id ? 'rotate-180' : ''"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewBox="0 0 24 24"
                  >
                    <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                  </svg>
                </button>
                <Link
                  :href="route('orders.track', order.id)"
                  class="text-xs text-gray-400 hover:text-white inline-flex items-center gap-1"
                >
                  Buka Pelacakan Penuh
                  <svg
                    aria-hidden="true"
                    class="w-3 h-3"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewBox="0 0 24 24"
                  >
                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6" />
                  </svg>
                </Link>
              </div>

              <div
                v-if="canTrackOrderShipment(order) && expandedTracking === order.id"
                class="mt-4 pt-4 border-t border-white/10 animate-fadeIn"
              >
                <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400 mb-3">BOARDING PASS TIMELINE PENGIRIMAN</p>
                <div class="grid sm:grid-cols-5 gap-2.5">
                  <div
                    v-for="(step, sIdx) in getTrackingSteps(order)"
                    :key="sIdx"
                    class="brd !rounded-xl !p-0"
                    :class="step.done ? '' : 'opacity-45'"
                  >
                    <div class="brd-l !w-16 !p-2.5">
                      <span class="font-mono text-[8px] tracking-widest text-gray-400">STEP</span>
                      <span
                        class="font-display text-base font-bold tabular-nums"
                        :style="step.done ? { color: 'var(--accent-pk)' } : {}"
                      >
                        {{ String(sIdx + 1).padStart(2, '0') }}
                      </span>
                      <span
                        class="font-mono text-[8px] font-bold mt-1"
                        :style="step.done ? { color: 'var(--accent-bl)' } : {}"
                      >
                        {{ step.done ? 'DONE' : 'WAIT' }}
                      </span>
                    </div>
                    <div class="brd-r !p-3 flex items-center justify-between">
                      <p
                        class="text-[10px] font-bold uppercase tracking-wider leading-snug"
                        :class="step.done ? 'text-white' : 'text-gray-400'"
                      >
                        {{ step.label }}
                      </p>
                      <svg
                        v-if="step.done"
                        aria-hidden="true"
                        class="w-3.5 h-3.5 shrink-0"
                        style="color:var(--accent-pk);"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        viewBox="0 0 24 24"
                      >
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                      </svg>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div v-else class="text-center py-16 text-gray-400 space-y-3">
            <div class="w-12 h-12 mx-auto rounded-xl glass flex items-center justify-center">
              <svg
                aria-hidden="true"
                class="w-6 h-6"
                style="color:var(--accent-bl);"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"
                />
              </svg>
            </div>
            <p class="text-sm font-semibold text-white">Belum ada riwayat pesanan</p>
            <p class="text-xs text-gray-400">Pesanan kamu akan muncul di sini setelah kamu melakukan checkout.</p>
            <Link
              href="/#catalog"
              class="inline-block mt-2 px-5 py-2 rounded-lg text-xs font-bold btn-kpop !w-auto"
            >
              Mulai Belanja
            </Link>
          </div>
        </div>

        <div v-if="activeTab === 'keamanan'" class="pt-8">
          <h3 class="text-lg font-bold text-white mb-2 font-display uppercase tracking-wide">Keamanan & Ubah Password</h3>
          <p class="text-xs text-gray-400 mb-6">Pastikan akunmu tetap aman dengan kata sandi yang kuat.</p>

          <form @submit.prevent="submitPassword" class="space-y-4 max-w-md">
            <div>
              <label for="prof-cur-pwd" class="lbl mb-1.5">PASSWORD SAAT INI</label>
              <input
                id="prof-cur-pwd"
                v-model="pwdForm.current_password"
                type="password"
                required
                class="inp text-sm"
                :class="{ '!border-red-500': pwdForm.errors.current_password }"
                placeholder="Masukkan password saat ini"
              >
              <span
                v-if="pwdForm.errors.current_password"
                class="text-xs text-red-400 mt-1 block"
              >
                {{ pwdForm.errors.current_password }}
              </span>
            </div>
            <div>
              <label for="prof-new-pwd" class="lbl mb-1.5">PASSWORD BARU (MIN. 8 KARAKTER)</label>
              <input
                id="prof-new-pwd"
                v-model="pwdForm.password"
                type="password"
                required
                class="inp text-sm"
                :class="{ '!border-red-500': pwdForm.errors.password }"
                placeholder="Minimal 8 karakter"
              >
              <span v-if="pwdForm.errors.password" class="text-xs text-red-400 mt-1 block">
                {{ pwdForm.errors.password }}
              </span>
            </div>
            <div>
              <label for="prof-conf-pwd" class="lbl mb-1.5">KONFIRMASI PASSWORD BARU</label>
              <input
                id="prof-conf-pwd"
                v-model="pwdForm.password_confirmation"
                type="password"
                required
                class="inp text-sm"
                placeholder="Ulangi password baru"
              >
            </div>

            <button
              type="submit"
              :disabled="pwdForm.processing"
              class="btn-kpop !w-auto !py-2.5 !px-6 text-sm disabled:opacity-50"
            >
              {{ pwdForm.processing ? 'Menyimpan...' : 'Perbarui Password' }}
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
import { showCartError } from '@/utils/cart';
import { canTrackOrderShipment, isOrderPaymentFailed } from '@/utils/shipmentStatus';
import {
  customerOrderStatusBadgeClass as statusBadgeClass,
  customerOrderStatusLabel as statusLabel,
} from '@/utils/orderStatus';
import { formatRupiah as formatPrice, formatDate } from '@/utils/format';
import { getProductImage } from '@/utils/productImage';

const props = defineProps({
  user: Object,
  orderStats: { type: Object, required: true },
  orders: {
    type: Array,
    default: () => [],
  },
  suggestedProducts: {
    type: Array,
    default: () => [],
  },
  activePromotions: {
    type: Array,
    default: () => [],
  },
});

const expandedTracking = ref(null);

const tabs = [
  { id: 'biodata', label: 'Biodata & Bias' },
  { id: 'alamat', label: 'Alamat Pengiriman' },
  { id: 'wishlist', label: 'Wishlist Saya', badge: '' },
  { id: 'pesanan', label: 'Pesanan & Resi' },
  { id: 'keamanan', label: 'Keamanan' },
];

const requestedTab = typeof window !== 'undefined' && new URLSearchParams(window.location.search).get('tab');
const activeTab = ref(tabs.some((tab) => tab.id === requestedTab) ? requestedTab : 'biodata');

const biasPresets = [
  {
    name: 'Wonwoo',
    icon: '/images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Gamer Cat/id-11134207-822wj-mpa9euxgvjf04d@resize_w900_nl.webp',
  },
  { name: 'Jeonghan', icon: '/images/Commission-Porto/CHIBI/Carabiner/SEVENTEEN/Carabiner_Jeonghan.jpeg' },
  { name: 'Hoshi', icon: '/images/Commission-Porto/CHIBI/FanArt/SEVENTEEN/Hoshi_as_Bokuto_Haikyuu.jpeg' },
  {
    name: 'BabyTEEN',
    icon: '/images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/BabyTEEN/id-11134201-81ztf-mtknc51xpp1g23@resize_w900_nl.webp',
  },
  {
    name: 'SVT Wizard',
    icon: '/images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/SEVENTEEN Wizard/id-11134207-7ra0g-mdela9ib4ya446.webp',
  },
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
    const digits = val.replace(/\D/g, '').replace(/^(62|0)/, '');
    form.phone = digits ? '0' + digits : '';
  },
});

const userBias = computed(() => {
  const match = biasPresets.find((b) => b.icon === form.avatar);
  return match ? match.name : 'SEVENTEEN';
});

const userPoints = computed(() => props.orderStats.total * 150 + 50);

const promoLabel = ({ type, value }) => {
  if (type === 'percentage') return value + '%';
  if (type === 'free_shipping') return value ? 'Potongan ongkir hingga ' + formatPrice(value) : 'Gratis ongkir';
  return formatPrice(value);
};

const wishlistItems = ref([]);

const loadWishlist = () => {
  try {
    const raw = localStorage.getItem('napiripu_wishlist');
    if (raw) {
      wishlistItems.value = JSON.parse(raw);
    } else if (props.suggestedProducts?.length) {
      // Only seed the wishlist before the first local save.
      wishlistItems.value = props.suggestedProducts.slice(0, 3).map((p) => ({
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
  wishlistItems.value = wishlistItems.value.filter((i) => i.id !== id);
  localStorage.setItem('napiripu_wishlist', JSON.stringify(wishlistItems.value));
  window.dispatchEvent(new CustomEvent('napiripu-wishlist-updated'));
};

const addWishlistToCart = (item) => {
  router.post(
    route('cart.add'),
    {
      product_id: item.id,
      quantity: 1,
    },
    {
      preserveScroll: true,
      onError: showCartError,
      onSuccess: () => {
        window.dispatchEvent(
          new CustomEvent('napiripu-toast', {
            detail: { message: `${item.name} berhasil ditambahkan ke keranjang!`, type: 'success' },
          }),
        );
      },
    },
  );
};

const pwdForm = useForm({
  current_password: '',
  password: '',
  password_confirmation: '',
});

const submitProfile = () => {
  form.put(route('profile.update'), {
    preserveScroll: true,
    onError: (errors) => {
      const firstField = Object.keys(errors)[0];
      activeTab.value = ['address', 'city', 'province', 'postal_code'].includes(firstField) ? 'alamat' : 'biodata';
    },
    onSuccess: () => {
      window.dispatchEvent(
        new CustomEvent('napiripu-toast', {
          detail: { message: 'Profil kamu berhasil diperbarui!', type: 'success' },
        }),
      );
    },
  });
};

const submitPassword = () => {
  pwdForm.put(route('profile.password'), {
    preserveScroll: true,
    onSuccess: () => {
      pwdForm.reset();
      window.dispatchEvent(
        new CustomEvent('napiripu-toast', {
          detail: { message: 'Password kamu berhasil diubah!', type: 'success' },
        }),
      );
    },
  });
};

const toggleOrderTracking = (orderId) => {
  expandedTracking.value = expandedTracking.value === orderId ? null : orderId;
};

const getTrackingSteps = (order) => {
  const st = order.status;
  const paid =
    order.payment?.status === 'paid' ||
    ['confirmed', 'processing', 'shipped', 'delivered', 'completed'].includes(st);
  return [
    { label: 'Pesanan Diterima', done: true },
    { label: 'Pembayaran Valid', done: paid },
    { label: 'Sedang Dikemas', done: ['processing', 'shipped', 'delivered', 'completed'].includes(st) },
    { label: 'Dalam Pengiriman', done: ['shipped', 'delivered', 'completed'].includes(st) },
    { label: 'Sampai Tujuan', done: ['delivered', 'completed'].includes(st) },
  ];
};

const copyVoucher = (code) => {
  navigator.clipboard.writeText(code);
  window.dispatchEvent(
    new CustomEvent('napiripu-toast', {
      detail: { message: `Kode voucher ${code} berhasil disalin!`, type: 'success' },
    }),
  );
};

onMounted(() => {
  loadWishlist();
});
</script>
