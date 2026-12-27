<template>
  <div class="customer-shell min-h-screen flex flex-col justify-between">
    <div>
      <header ref="headerRef" class="sticky top-0 z-50 w-full">
        <div v-if="showAnnouncement" class="ann-bar" id="annBar">
          <div class="ann-track">
            <div class="flex items-center">
              <span
                v-for="(ann, idx) in announcements"
                :key="'ann1-'+idx"
                class="inline-flex items-center gap-2 px-7 whitespace-nowrap"
              >
                <span
                  class="w-1.5 h-1.5 rounded-full flex-shrink-0"
                  :style="{ background: ann.color === 'pk' ? 'var(--accent-pk)' : (ann.color === 'bl' ? 'var(--accent-bl)' : 'var(--wh)') }"
                ></span>
                <span
                  class="font-mono text-[11px] font-bold tracking-wider"
                  :style="{ color: ann.color === 'pk' ? 'var(--accent-pk)' : (ann.color === 'bl' ? 'var(--accent-bl)' : 'var(--wh)') }"
                >
                  {{ ann.text }}
                </span>
              </span>
            </div>
            <div class="flex items-center" aria-hidden="true">
              <span
                v-for="(ann, idx) in announcements"
                :key="'ann2-'+idx"
                class="inline-flex items-center gap-2 px-7 whitespace-nowrap"
              >
                <span
                  class="w-1.5 h-1.5 rounded-full flex-shrink-0"
                  :style="{ background: ann.color === 'pk' ? 'var(--accent-pk)' : (ann.color === 'bl' ? 'var(--accent-bl)' : 'var(--wh)') }"
                ></span>
                <span
                  class="font-mono text-[11px] font-bold tracking-wider"
                  :style="{ color: ann.color === 'pk' ? 'var(--accent-pk)' : (ann.color === 'bl' ? 'var(--accent-bl)' : 'var(--wh)') }"
                >
                  {{ ann.text }}
                </span>
              </span>
            </div>
          </div>
          <button
            type="button"
            class="ann-close"
            @click="dismissAnn"
            aria-label="Tutup pengumuman"
            title="Tutup Pengumuman"
          >
            <svg
              aria-hidden="true"
              width="12"
              height="12"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2.5"
              stroke-linecap="round"
            >
              <line x1="18" y1="6" x2="6" y2="18" /><line x1="6" y1="6" x2="18" y2="18"/>
            </svg>
          </button>
        </div>

        <nav
          aria-label="Navigasi utama"
          class="relative w-full backdrop-blur-xl transition-all duration-300 customer-nav"
          id="mainNav"
        >
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
          <a
            :href="route('home')"
            @click.prevent="handleHomeLink('top')"
            class="flex items-center gap-2.5 flex-shrink-0 group cursor-pointer"
          >
            <div
              class="w-8 h-8 rounded-lg flex items-center justify-center font-display font-bold text-sm text-[#060d17] keep-dark-text bg-gradient-to-br from-[#89CFF0] to-[#FF85A1] transition-transform duration-200 group-hover:scale-105 shadow-md"
            >
              E
            </div>
            <span class="font-display text-lg font-bold tracking-tight hidden sm:block">NAPIRIPU<span style="color:var(--accent-pk);">.</span></span>
          </a>

          <div class="hidden lg:flex items-center gap-6 text-xs font-semibold uppercase tracking-wider">
            <a
              :href="route('home')"
              @click.prevent="handleHomeLink('top')"
              class="nav-link"
              :class="{ active: isOnHome && activeHomeSection === 'top' }">Beranda</a>
            <a
              href="/#catalog"
              @click.prevent="handleHomeLink('catalog')"
              class="nav-link"
              :class="{ active: isOnHome && activeHomeSection === 'catalog' }">Katalog</a>
            <Link
              :href="route('commission.index')"
              class="nav-link"
              :class="{ active: $page.url.startsWith('/commission') }">Commission</Link>
            <a
              href="/#gate"
              @click.prevent="handleHomeLink('gate')"
              class="nav-link"
              :class="{ active: isOnHome && activeHomeSection === 'gate' }">Kontak</a>
            <Link
              v-if="$page.props.auth.user"
              :href="route('orders.index')"
              class="nav-link"
              :class="{ active: $page.url.startsWith('/orders') }">Pesanan</Link>
          </div>

          <div class="flex items-center gap-1.5 sm:gap-2.5">
            <button
              type="button"
              @click="toggleTheme"
              id="themeBtn"
              class="relative p-2 rounded-lg nav-icon-btn transition-colors duration-150"
              :title="theme === 'light' ? 'Mode Terang (klik ke Mode Gelap)' : 'Mode Gelap (klik ke Mode Terang)'"
              :aria-label="theme === 'light' ? 'Aktifkan Mode Gelap' : 'Aktifkan Mode Terang'"
            >
              <svg
                v-if="theme === 'light'"
                aria-hidden="true"
                id="themeIcon"
                class="w-5 h-5"
                style="color:var(--ow);"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <circle cx="12" cy="12" r="5" />
                <line x1="12" y1="1" x2="12" y2="3" />
                <line x1="12" y1="21" x2="12" y2="23" />
                <line x1="4.22" y1="4.22" x2="5.64" y2="5.64" />
                <line x1="18.36" y1="18.36" x2="19.78" y2="19.78" />
                <line x1="1" y1="12" x2="3" y2="12" />
                <line x1="21" y1="12" x2="23" y2="12" />
                <line x1="4.22" y1="19.78" x2="5.64" y2="18.36" />
                <line x1="18.36" y1="5.64" x2="19.78" y2="4.22" />
              </svg>
              <svg
                v-else
                aria-hidden="true"
                id="themeIcon"
                class="w-5 h-5"
                style="color:var(--ow);"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />
              </svg>
            </button>

            <button
              type="button"
              @click="openQuickTrack"
              class="relative p-2 rounded-lg nav-icon-btn transition-colors duration-150"
              title="Lacak Pengiriman"
              aria-label="Lacak pengiriman pesanan"
            >
              <svg
                aria-hidden="true"
                class="w-5 h-5"
                style="color:var(--ow);"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path
                  d="M16.5 9.4 7.55 4.24a1.78 1.78 0 0 0-2.5 1.55v12.42a1.78 1.78 0 0 0 2.5 1.55L16.5 14.6a1.78 1.78 0 0 0 0-3.2z"
                />
                <path d="M21 12H11" />
                <circle cx="18" cy="18" r="3" />
                <path d="m20.2 20.2 1.8 1.8" />
              </svg>
            </button>

            <button
              type="button"
              @click="openWishlist"
              class="relative p-2 rounded-lg nav-icon-btn transition-colors duration-150"
              title="Wishlist Saya"
              aria-label="Lihat wishlist saya"
            >
              <svg
                aria-hidden="true"
                class="w-5 h-5"
                style="color:var(--ow);"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path
                  d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"
                />
              </svg>
              <span
                v-if="wishlistCount > 0"
                class="absolute -top-1 -right-1 w-4 h-4 rounded-full text-[9px] font-bold flex items-center justify-center shadow-sm tabular-nums keep-dark-text"
                style="background:var(--pk);color:#060d17;"
              >
                {{ wishlistCount }}
              </span>
            </button>

            <Link
              :href="route($page.props.auth.user ? 'cart.index' : 'login')"
              class="relative p-2 rounded-lg nav-icon-btn transition-colors duration-150"
              title="Keranjang Belanja"
              aria-label="Keranjang belanja"
            >
              <svg
                aria-hidden="true"
                class="w-5 h-5"
                style="color:var(--ow);"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                <path d="M3 6h18" />
                <path d="M16 10a4 4 0 0 1-8 0" />
              </svg>
              <span
                v-if="effectiveCartCount > 0"
                class="absolute -top-1 -right-1 w-4 h-4 rounded-full text-[9px] font-bold flex items-center justify-center shadow-sm tabular-nums keep-dark-text"
                style="background:var(--pk);color:#060d17;"
              >
                {{ effectiveCartCount }}
              </span>
            </Link>

            <template v-if="$page.props.auth.user">
              <div class="relative" ref="userDropdown">
                <button
                  type="button"
                  @click="showUserMenu = !showUserMenu"
                  :aria-expanded="showUserMenu"
                  aria-haspopup="menu"
                  class="flex items-center gap-2 p-1.5 rounded-full hover:bg-white/10 transition border border-white/10"
                >
                  <div
                    class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold text-[#060d17] keep-dark-text bg-gradient-to-r from-[#89CFF0] to-[#FF85A1] overflow-hidden"
                  >
                    <img
                      v-if="$page.props.auth.user.avatar"
                      :src="$page.props.auth.user.avatar"
                      :alt="$page.props.auth.user.name"
                      class="w-full h-full object-cover"
                    >
                    <span v-else>{{ $page.props.auth.user.name.charAt(0).toUpperCase() }}</span>
                  </div>
                  <span class="text-xs font-semibold text-white hidden md:inline max-w-[90px] truncate">
                    {{ $page.props.auth.user.name }}
                  </span>
                  <svg
                    aria-hidden="true"
                    class="w-3.5 h-3.5 text-gray-400"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewBox="0 0 24 24"
                  >
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                  </svg>
                </button>

                <div
                  v-if="showUserMenu"
                  role="menu"
                  class="absolute right-0 mt-2 w-56 glass-dark rounded-2xl py-2 shadow-2xl border border-white/15 z-50"
                >
                  <div class="px-4 py-2.5 border-b border-white/10">
                    <p class="text-xs font-bold text-white">{{ $page.props.auth.user.name }}</p>
                    <p class="text-[11px] text-gray-400 truncate">{{ $page.props.auth.user.email }}</p>
                    <span
                      class="inline-block mt-1.5 text-[10px] font-mono px-2 py-0.5 rounded bg-pink-500/20 text-[#FF85A1] font-semibold"
                    >
                      VIP CARAT MEMBER
                    </span>
                  </div>

                  <div class="py-1">
                    <Link
                      :href="route('profile.index')"
                      class="flex items-center gap-2.5 px-4 py-2 text-xs text-gray-200 hover:bg-white/10 transition font-medium"
                    >
                      <svg
                        aria-hidden="true"
                        class="w-4 h-4 text-gray-400"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        viewBox="0 0 24 24"
                      >
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"
                        /><circle cx="12" cy="7" r="4" />
                      </svg>
                      <span>Profil & Akun Saya</span>
                    </Link>
                    <Link
                      :href="route('orders.index')"
                      class="flex items-center gap-2.5 px-4 py-2 text-xs text-gray-200 hover:bg-white/10 transition font-medium"
                    >
                      <svg
                        aria-hidden="true"
                        class="w-4 h-4 text-gray-400"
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
                      <span>Pesanan & Riwayat</span>
                    </Link>
                    <Link
                      v-if="$page.props.auth.user.role === 'admin'"
                      :href="route('admin.dashboard')"
                      class="flex items-center gap-2.5 px-4 py-2 text-xs text-yellow-300 hover:bg-white/10 transition font-medium"
                    >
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
                          d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"
                        />
                      </svg>
                      <span>Panel Admin</span>
                    </Link>
                  </div>

                  <div class="pt-1 border-t border-white/10">
                    <button
                      type="button"
                      @click="logout"
                      class="flex items-center gap-2.5 w-full text-left px-4 py-2 text-xs text-red-400 hover:bg-white/10 transition font-medium"
                    >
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
                          d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"
                        />
                      </svg>
                      <span>Keluar Akun</span>
                    </button>
                  </div>
                </div>
              </div>
            </template>

            <template v-else>
              <Link :href="route('login')" class="btn-kpop !py-1.5 !px-4 text-xs">
                MASUK
              </Link>
            </template>

            <button
              type="button"
              class="lg:hidden p-2 rounded-lg nav-icon-btn"
              @click="showMobileMenu = !showMobileMenu"
              aria-label="Menu navigasi"
              :aria-expanded="showMobileMenu"
            >
              <svg
                aria-hidden="true"
                class="w-5 h-5"
                style="color:var(--ow);"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <line
                  x1="4"
                  x2="20"
                  y1="12"
                  y2="12"
                /><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/>
              </svg>
            </button>
          </div>
        </div>

        <div
          v-if="showMobileMenu"
          class="lg:hidden px-4 pb-4 border-t border-white/10 backdrop-blur-xl customer-mobile-menu space-y-1.5 pt-3"
        >
          <a
            :href="route('home')"
            @click.prevent="handleHomeLink('top')"
            class="block py-2 px-3 rounded-lg hover:bg-white/10 text-xs font-semibold uppercase tracking-wider">Beranda</a>
          <a
            href="/#catalog"
            @click.prevent="handleHomeLink('catalog')"
            class="block py-2 px-3 rounded-lg hover:bg-white/10 text-xs font-semibold uppercase tracking-wider">Katalog Produk</a>
          <Link
            :href="route('commission.index')"
            @click="showMobileMenu = false"
            class="block py-2 px-3 rounded-lg hover:bg-white/10 text-xs font-semibold uppercase tracking-wider">Commission</Link>
          <a
            href="/#gate"
            @click.prevent="handleHomeLink('gate')"
            class="block py-2 px-3 rounded-lg hover:bg-white/10 text-xs font-semibold uppercase tracking-wider">Kontak / Gate</a>
          <button
            type="button"
            @click="openQuickTrack"
            class="w-full text-left py-2 px-3 rounded-lg hover:bg-white/10 text-xs font-semibold uppercase tracking-wider text-[#89CFF0]"
          >
            Lacak Pengiriman
          </button>
          <button
            type="button"
            @click="toggleTheme"
            class="w-full text-left py-2 px-3 rounded-lg hover:bg-white/10 text-xs font-semibold uppercase tracking-wider"
          >
            {{ theme === 'light' ? 'Ubah ke Mode Gelap' : 'Ubah ke Mode Terang' }}
          </button>
          <template v-if="$page.props.auth.user">
            <Link
              :href="route('profile.index')"
              class="block py-2 px-3 rounded-lg hover:bg-white/10 text-xs font-semibold uppercase tracking-wider text-[#FF85A1]"
            >
              Profil & Akun Saya
            </Link>
            <Link
              :href="route('orders.index')"
              class="block py-2 px-3 rounded-lg hover:bg-white/10 text-xs font-semibold uppercase tracking-wider">Pesanan Saya</Link>
            <button
              type="button"
              @click="logout"
              class="block w-full text-left py-2 px-3 rounded-lg hover:bg-white/10 text-xs font-semibold uppercase tracking-wider text-red-400">Keluar</button>
          </template>
        </div>
      </nav>
      </header>

      <div
        v-if="showTrackModal"
        class="fixed inset-0 z-50 bg-black/75 backdrop-blur-md flex items-center justify-center p-4"
        @click.self="showTrackModal = false"
      >
        <div
          role="dialog"
          aria-modal="true"
          aria-labelledby="trackModalTitle"
          class="modal-box !rounded-3xl p-6 sm:p-7"
        >
          <div class="flex items-center justify-between pb-4 border-b border-white/10">
            <div class="flex items-center gap-3">
              <div
                class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#89CFF0]/20 to-[#FF85A1]/20 text-[#89CFF0] flex items-center justify-center shrink-0"
              >
                <svg
                  aria-hidden="true"
                  class="w-5 h-5"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"
                  />
                </svg>
              </div>
              <div>
                <h3
                  id="trackModalTitle"
                  class="font-display font-bold text-lg text-white uppercase tracking-wide">Lacak Pengiriman Pesanan</h3>
                <p class="text-xs text-gray-400">Masukkan No. Pesanan akun Anda (misal: NP-8F3K9L2M)</p>
              </div>
            </div>
            <button
              type="button"
              @click="showTrackModal = false"
              aria-label="Tutup dialog pelacakan"
              class="text-gray-400 hover:text-white p-1.5 rounded-md transition-colors duration-150"
            >
              <svg
                aria-hidden="true"
                class="w-4 h-4"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                viewBox="0 0 24 24"
              >
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <div
            v-if="!$page.props.auth.user"
            class="mt-5 p-4 rounded-xl border border-white/10 bg-white/5 text-center space-y-3"
          >
            <p class="text-xs text-gray-300">Demi keamanan data pesanan, silakan masuk ke akun Anda terlebih dahulu untuk melacak pengiriman.</p>
            <Link
              :href="route('login')"
              @click="showTrackModal = false"
              class="btn-kpop !py-2 !px-5 text-xs inline-block !w-auto"
            >
              Masuk ke Akun
            </Link>
          </div>

          <form v-else @submit.prevent="lookupOrder" class="mt-5 flex gap-2">
            <input
              v-model="trackInput"
              type="text"
              aria-label="Nomor pesanan"
              placeholder="Masukkan Nomor Pesanan..."
              required
              class="inp text-sm flex-1"
            >
            <button
              type="submit"
              :disabled="isTrackLoading"
              class="btn-kpop !py-2 !px-5 text-xs disabled:opacity-50 inline-flex items-center gap-1.5"
            >
              <span>{{ isTrackLoading ? 'Mencari...' : 'Lacak' }}</span>
              <svg
                v-if="!isTrackLoading"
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
                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                />
              </svg>
            </button>
          </form>

          <div v-if="trackResult" class="mt-6 space-y-4">
            <div class="glass rounded-xl p-4 border border-white/10">
              <div class="flex items-center justify-between mb-1.5">
                <span class="font-mono text-sm font-bold text-[#FF85A1] tabular-nums">
                  {{ trackResult.order_number }}
                </span>
                <span
                  class="text-xs px-2.5 py-0.5 rounded-full font-semibold"
                  :class="customerOrderStatusBadgeClass(trackResult.status)"
                >
                  {{ customerOrderStatusLabel(trackResult.status) }}
                </span>
              </div>
              <p v-if="canTrackOrderShipment(trackResult)" class="text-xs text-gray-300">
                Kurir: <span class="text-white font-semibold">{{ trackResult.shipment?.courier_name || trackResult.shipping_courier?.toUpperCase() || 'Menunggu proses' }}</span>
                <span
                  v-if="trackResult.shipment?.tracking_number"
                  class="ml-2 font-mono text-[#89CFF0] tabular-nums"
                >
                  (Resi: {{ trackResult.shipment.tracking_number }})
                </span>
              </p>
              <p
                v-else
                class="text-xs"
                :class="isOrderPaymentFailed(trackResult) ? 'text-red-400' : 'text-gray-400'"
              >
                {{ isOrderPaymentFailed(trackResult) ? 'Tidak ada pengiriman — pesanan ini dibatalkan atau pembayaran gagal/kedaluwarsa.' : 'Pengiriman belum dibuat karena menunggu konfirmasi pembayaran.' }}
              </p>
            </div>

            <div v-if="canTrackOrderShipment(trackResult)" class="space-y-2">
              <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-2">Timeline Status Pengiriman</p>
              <div class="space-y-2">
                <div
                  v-for="(step, i) in getLookupSteps(trackResult)"
                  :key="i"
                  class="brd !rounded-lg !p-0"
                  :class="step.done ? '' : 'opacity-45'"
                >
                  <div class="brd-l !w-16 !p-2">
                    <span class="font-mono text-[8px] tracking-widest text-gray-400">STEP</span>
                    <span
                      class="font-display text-base font-bold tabular-nums"
                      :class="step.done ? 'text-[#FF85A1]' : 'text-gray-400'"
                    >
                      {{ String(i + 1).padStart(2, '0') }}
                    </span>
                    <span
                      class="font-mono text-[8px] font-bold mt-0.5"
                      :class="step.done ? 'text-[#89CFF0]' : 'text-gray-500'"
                    >
                      {{ step.done ? 'DONE' : 'WAIT' }}
                    </span>
                  </div>
                  <div class="brd-r !p-3 flex items-center justify-between">
                    <p
                      class="text-[11px] font-bold uppercase tracking-wider"
                      :class="step.done ? 'text-white' : 'text-gray-400'"
                    >
                      {{ step.label }}
                    </p>
                    <svg
                      v-if="step.done"
                      aria-hidden="true"
                      class="w-4 h-4 text-[#FF85A1]"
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

          <div
            v-if="trackError"
            class="mt-4 p-3 rounded-lg bg-red-500/10 border border-red-500/20 text-xs text-red-300 text-center"
          >
            {{ trackError }}
          </div>
        </div>
      </div>

      <main>
        <slot />
      </main>
    </div>

    <footer
      class="py-10 mt-16 customer-footer"
      style="background:var(--bk);border-top:1px solid rgba(255,255,255,.05);"
    >
      <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-8">
          <div>
            <div class="flex items-center gap-2 mb-3">
              <div
                class="w-7 h-7 rounded-lg flex items-center justify-center font-display font-bold text-xs text-[#060d17] keep-dark-text bg-gradient-to-br from-[#89CFF0] to-[#FF85A1] shadow"
              >
                E
              </div>
              <span class="font-display text-lg font-bold">NAPIRIPU<span style="color:var(--accent-pk);">.</span></span>
            </div>
            <p class="text-xs leading-relaxed footer-muted max-w-[26ch]">Official &amp; Fanmade K-Pop merchandise, kurasi langsung dari Seoul ke Indonesia.</p>
          </div>

          <div>
            <p class="text-xs font-bold tracking-wider uppercase mb-3 font-display" style="color:var(--ow);">Kategori</p>
            <div class="space-y-2 text-xs footer-links">
              <p v-for="catName in footerCategories" :key="catName">
                <a
                  :href="`/?category=${encodeURIComponent(catName)}#catalog`"
                  @click.prevent="handleHomeLink('catalog', catName)"
                  class="footer-link transition-colors duration-150"
                >
                  {{ catName }}
                </a>
              </p>
              <p><Link :href="route('commission.index')" class="footer-link transition-colors duration-150">Custom Commission Porto</Link></p>
            </div>
          </div>

          <div>
            <p class="text-xs font-bold tracking-wider uppercase mb-3 font-display" style="color:var(--ow);">Bantuan</p>
            <div class="space-y-2 text-xs footer-links">
              <p><a href="/#catalog" @click.prevent="handleHomeLink('catalog')" class="footer-link transition-colors duration-150">Cara Pesan</a></p>
              <p><button type="button" @click="openQuickTrack" class="footer-link transition-colors duration-150 text-left">Pengiriman &amp; Lacak Resi</button></p>
              <p><a href="/#gate" @click.prevent="handleHomeLink('gate')" class="footer-link transition-colors duration-150">Retur &amp; Hubungi Gate</a></p>
              <p><a href="/#flash" @click.prevent="handleHomeLink('flash')" class="footer-link transition-colors duration-150">Info Flash Drop</a></p>
            </div>
          </div>

          <div>
            <p class="text-xs font-bold tracking-wider uppercase mb-3 font-display" style="color:var(--ow);">Ikuti Kami</p>
            <div class="flex gap-2.5">
              <a
                href="https://www.instagram.com/napiripu?stkn=MTA4emwwYzUyeTAzOQ%3D%3D"
                target="_blank"
                rel="noopener"
                aria-label="Instagram @napiripu"
                title="Instagram @napiripu"
                class="w-10 h-10 rounded-xl flex items-center justify-center transition-all hover:scale-110 footer-social-btn footer-social-ig"
              >
                <svg
                  aria-hidden="true"
                  width="18"
                  height="18"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                >
                  <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
                  <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                  <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
                </svg>
              </a>

              <a
                href="https://www.tiktok.com/@napiripu?_r=1&_t=ZS-99zh9lRWOsH"
                target="_blank"
                rel="noopener"
                aria-label="TikTok @napiripu"
                title="TikTok @napiripu"
                class="w-10 h-10 rounded-xl flex items-center justify-center transition-all hover:scale-110 footer-social-btn footer-social-tt"
              >
                <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                  <path
                    d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5.8 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1.84-.1z"
                  />
                </svg>
              </a>

              <a
                href="https://x.com/napiripu"
                target="_blank"
                rel="noopener"
                aria-label="X @napiripu"
                title="X @napiripu"
                class="w-10 h-10 rounded-xl flex items-center justify-center transition-all hover:scale-110 footer-social-btn footer-social-x"
              >
                <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                  <path
                    d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"
                  />
                </svg>
              </a>
            </div>
          </div>
        </div>

        <div
          class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-[11px] footer-bottom"
        >
          <p>© 2026 NAPIRIPU. All rights reserved.</p>
          <p>NAPIRIPU — Official &amp; Fanmade K-Pop Store</p>
        </div>
      </div>
    </footer>

    <Transition name="slide-up">
      <div
        v-if="toast.show"
        role="status"
        class="fixed bottom-6 right-6 z-50 glass-dark rounded-xl px-4 py-3 border shadow-xl flex items-center gap-3 text-xs text-white max-w-sm"
        :class="toast.type === 'error' ? 'border-red-500/45' : 'border-emerald-500/40'"
      >
        <svg
          v-if="toast.type === 'success'"
          aria-hidden="true"
          class="w-4 h-4 text-emerald-400 shrink-0"
          fill="none"
          stroke="currentColor"
          stroke-width="2.2"
          viewBox="0 0 24 24"
        >
          <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
        </svg>
        <svg
          v-else-if="toast.type === 'error'"
          aria-hidden="true"
          class="w-4 h-4 text-red-400 shrink-0"
          fill="none"
          stroke="currentColor"
          stroke-width="2.2"
          viewBox="0 0 24 24"
        >
          <circle cx="12" cy="12" r="10" /><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01"/>
        </svg>
        <svg
          v-else
          aria-hidden="true"
          class="w-4 h-4 text-[#89CFF0] shrink-0"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          viewBox="0 0 24 24"
        >
          <circle cx="12" cy="12" r="10" /><path stroke-linecap="round" stroke-linejoin="round" d="M12 16v-4m0-4h.01"/>
        </svg>
        <span class="flex-1 leading-snug">{{ toast.message }}</span>
        <Link
          v-if="toast.actionHref"
          :href="toast.actionHref"
          @click="toast.show = false"
          class="px-2.5 py-1 rounded-lg text-[11px] font-bold whitespace-nowrap transition bg-[#89CFF0]/20 hover:bg-[#89CFF0]/30 shrink-0"
          style="color:var(--accent-bl);"
        >
          {{ toast.actionLabel || 'Lihat' }}
        </Link>
        <button
          type="button"
          @click="toast.show = false"
          aria-label="Tutup notifikasi"
          class="text-gray-400 hover:text-white p-1 rounded shrink-0"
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
    </Transition>
  </div>
</template>

<script setup>
import { ref, computed, nextTick, watch, onMounted, onUnmounted } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { useEscapeKey } from '@/composables/useEscapeKey';
import { navigateToHomeSection, getStickyHeaderHeight } from '@/composables/useSmoothSlide';
import { canTrackOrderShipment, isOrderPaymentFailed } from '@/utils/shipmentStatus';
import { customerOrderStatusBadgeClass, customerOrderStatusLabel } from '@/utils/orderStatus';

const props = defineProps({
  cartCount: { type: Number, default: 0 },
});

const page = usePage();
const effectiveCartCount = computed(() => Number(props.cartCount || page.props.cartCount || 0));

const headerRef = ref(null);
const showAnnouncement = ref(true);
const showMobileMenu = ref(false);
const showUserMenu = ref(false);
const showTrackModal = ref(false);
const activeHomeSection = ref('top');

const isOnHome = computed(() => {
  const url = page.url || '/';
  return url === '/' || url.startsWith('/?') || url.startsWith('/#');
});

const footerCategories = ['BabyTEEN', 'Wonwoo Edition', 'Going SVT Animal', 'SVT Wizard'];

let scrollSpyPausedUntil = 0;
let scrollSpyRaf = null;

const handleHomeLink = (section, category = null) => {
  showMobileMenu.value = false;
  if (isOnHome.value) {
    activeHomeSection.value = section;
    scrollSpyPausedUntil = Date.now() + 1900;
  }
  navigateToHomeSection(section, category);
};

const syncActiveHomeSectionFromScroll = () => {
  if (!isOnHome.value || Date.now() < scrollSpyPausedUntil) return;
  const headerH = getStickyHeaderHeight();
  const gateEl = document.getElementById('gate');
  const catEl = document.getElementById('catSticky') || document.getElementById('catalog');

  const nearBottom = window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 48;
  if (gateEl && (gateEl.getBoundingClientRect().top <= headerH + window.innerHeight * 0.42 || nearBottom)) {
    activeHomeSection.value = 'gate';
    return;
  }
  if (catEl && catEl.getBoundingClientRect().top <= headerH + 64) {
    activeHomeSection.value = 'catalog';
    return;
  }
  activeHomeSection.value = 'top';
};

const onScrollSpy = () => {
  if (scrollSpyRaf !== null) return;
  scrollSpyRaf = requestAnimationFrame(() => {
    scrollSpyRaf = null;
    syncActiveHomeSectionFromScroll();
  });
};

const handleSectionChanged = (e) => {
  const payload =
    typeof e.detail === 'object' && e.detail !== null ? e.detail : { section: e.detail, duration: 1200 };
  const nextSection = payload.section || 'top';
  const pauseMs = Number(payload.duration || 1200) + 100;
  if (nextSection === 'catalog' || nextSection === 'gate' || nextSection === 'top') {
    activeHomeSection.value = nextSection;
    scrollSpyPausedUntil = Date.now() + pauseMs;
  }
};

useEscapeKey(
  () => showTrackModal.value,
  () => {
    showTrackModal.value = false;
  },
);
useEscapeKey(
  () => showMobileMenu.value,
  () => {
    showMobileMenu.value = false;
  },
);
useEscapeKey(
  () => showUserMenu.value,
  () => {
    showUserMenu.value = false;
  },
);

const announcements = [
  { text: 'NEW! SEVENTEEN BabyTEEN Drops — Pre-order sekarang!', color: 'pk' },
  { text: 'COMMISSION — Open slot ilustrasi chibi & custom fanmade merch!', color: 'bl' },
  { text: 'Wonwoo Gamer Cat restock — Stok terbatas!', color: 'pk' },
  { text: 'Pengiriman real-time seluruh Indonesia via kurir ekspedisi resmi', color: 'bl' },
];

const updateHeaderHeightVar = () => {
  nextTick(() => {
    const h = headerRef.value?.offsetHeight || (showAnnouncement.value ? 102 : 64);
    document.documentElement.style.setProperty('--header-h', `${h}px`);
  });
};

const dismissAnn = () => {
  showAnnouncement.value = false;
  updateHeaderHeightVar();
};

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
    const res = await fetch(`/orders/lookup/${encodeURIComponent(trackInput.value.trim())}`, {
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
      },
    });
    if (res.status === 401) {
      trackError.value = 'Silakan masuk terlebih dahulu untuk melacak pesanan.';
      return;
    }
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
  const paid =
    order.payment?.status === 'paid' ||
    ['confirmed', 'processing', 'shipped', 'delivered', 'completed'].includes(st);
  return [
    { label: 'Pesanan Diterima', done: true },
    { label: 'Pembayaran Lunas', done: paid },
    { label: 'Sedang Dikemas', done: ['processing', 'shipped', 'delivered', 'completed'].includes(st) },
    { label: 'Dalam Pengiriman', done: ['shipped', 'delivered', 'completed'].includes(st) },
    { label: 'Sampai Tujuan', done: ['delivered', 'completed'].includes(st) },
  ];
};

const toast = ref({ show: false, message: '', type: 'success', actionHref: '', actionLabel: '' });
let toastTimeout = null;
let lastCustomToastAt = 0;

const resolveToastAction = (message, type, extra = {}) => {
  if (extra.actionHref) {
    return { actionHref: extra.actionHref, actionLabel: extra.actionLabel || 'Lihat' };
  }
  const onCartPage = (page.url || '').startsWith('/cart');
  if (
    page.props.auth.user &&
    !onCartPage &&
    type === 'success' &&
    typeof message === 'string' &&
    message.toLowerCase().includes('keranjang')
  ) {
    return { actionHref: route('cart.index'), actionLabel: 'Lihat Keranjang' };
  }
  return { actionHref: '', actionLabel: '' };
};

const showToast = (message, type = 'success', extra = {}) => {
  if (!message) return;
  if (extra.fromFlash && Date.now() - lastCustomToastAt < 400) {
    return;
  }
  if (!extra.fromFlash) {
    lastCustomToastAt = Date.now();
  }
  if (toastTimeout) clearTimeout(toastTimeout);
  const action = resolveToastAction(message, type, extra);
  toast.value = { show: true, message, type, ...action };
  toastTimeout = setTimeout(() => {
    toast.value.show = false;
  }, 4000);
};

const logout = () => {
  router.post(route('logout'));
  showUserMenu.value = false;
};

const handleToastEvent = (e) => {
  if (e.detail?.message) {
    showToast(e.detail.message, e.detail.type || 'success', {
      actionHref: e.detail.actionHref,
      actionLabel: e.detail.actionLabel,
    });
  }
};

watch(
  () => page.props.flash,
  (flash) => {
    if (flash?.success) {
      showToast(flash.success, 'success', { fromFlash: true });
    } else if (flash?.error) {
      showToast(flash.error, 'error', { fromFlash: true });
    }
  },
  { deep: false },
);

const THEME_KEY = 'napiripu_theme';
const resolveStoredTheme = () => {
  try {
    const saved = localStorage.getItem(THEME_KEY);
    return saved === 'dark' || saved === 'light' ? saved : 'light';
  } catch (e) {
    return 'light';
  }
};

const theme = ref(resolveStoredTheme());

const applyTheme = (val) => {
  const next = val === 'dark' ? 'dark' : 'light';
  theme.value = next;
  if (typeof document !== 'undefined') {
    document.documentElement.setAttribute('data-theme', next);
  }
  try {
    localStorage.setItem(THEME_KEY, next);
  } catch (e) {}
};

const toggleTheme = () => {
  applyTheme(theme.value === 'dark' ? 'light' : 'dark');
};

onMounted(() => {
  applyTheme(resolveStoredTheme());
  updateHeaderHeightVar();
  updateWishlistCount();
  window.addEventListener('napiripu-wishlist-updated', updateWishlistCount);
  window.addEventListener('napiripu-toast', handleToastEvent);
  window.addEventListener('napiripu-section-changed', handleSectionChanged);
  window.addEventListener('scroll', onScrollSpy, { passive: true });
  window.addEventListener('resize', updateHeaderHeightVar, { passive: true });

  if (isOnHome.value) {
    const initialHash = window.location.hash.replace('#', '');
    if (['catalog', 'gate'].includes(initialHash)) {
      activeHomeSection.value = initialHash;
      scrollSpyPausedUntil = Date.now() + 1900;
    } else {
      syncActiveHomeSectionFromScroll();
    }
  }

  if (page.props.flash?.success) {
    showToast(page.props.flash.success, 'success', { fromFlash: true });
  } else if (page.props.flash?.error) {
    showToast(page.props.flash.error, 'error', { fromFlash: true });
  }
});

onUnmounted(() => {
  window.removeEventListener('napiripu-wishlist-updated', updateWishlistCount);
  window.removeEventListener('napiripu-toast', handleToastEvent);
  window.removeEventListener('napiripu-section-changed', handleSectionChanged);
  window.removeEventListener('scroll', onScrollSpy);
  window.removeEventListener('resize', updateHeaderHeightVar);
  if (scrollSpyRaf !== null) cancelAnimationFrame(scrollSpyRaf);
  queueMicrotask(() => {
    if (typeof document !== 'undefined' && !document.querySelector('.customer-shell')) {
      document.documentElement.removeAttribute('data-theme');
    }
  });
});
</script>

<style scoped>
.nav-link {
  font-size: 0.75rem;
  font-weight: 600;
  letter-spacing: 0.05em;
  color: var(--ow);
  transition: all 0.2s;
  position: relative;
  padding: 0.25rem 0;
}

.nav-link:hover, .nav-link.active {
  color: var(--wh);
}

.nav-link.active::after {
  content: '';
  position: absolute;
  bottom: -4px;
  left: 0;
  width: 100%;
  height: 2px;
  border-radius: 2px;
  background: linear-gradient(90deg, #89CFF0, #FF85A1);
}

.slide-up-enter-active, .slide-up-leave-active {
  transition: opacity 0.2s cubic-bezier(0.16, 1, 0.3, 1), transform 0.2s cubic-bezier(0.16, 1, 0.3, 1);
}

.slide-up-enter-from, .slide-up-leave-to {
  opacity: 0;
  transform: translateY(20px);
}
</style>
