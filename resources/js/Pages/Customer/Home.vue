<template>
  <CustomerLayout>
    <Head title="NAPIRIPU. — K-Pop Merch Store" />

    <section id="hero" class="min-h-[84vh] flex items-center relative overflow-hidden">
      <div
        aria-hidden="true"
        class="pointer-events-none absolute -top-24 -left-24 w-96 h-96 rounded-full opacity-25"
        style="background:radial-gradient(circle,var(--accent-bl),transparent 70%);filter:blur(140px);"
      ></div>
      <div
        aria-hidden="true"
        class="pointer-events-none absolute bottom-0 right-1/4 w-[28rem] h-[28rem] rounded-full opacity-20"
        style="background:radial-gradient(circle,var(--accent-pk),transparent 70%);filter:blur(120px);"
      ></div>
      <div
        aria-hidden="true"
        class="pointer-events-none absolute top-1/3 right-0 w-72 h-72 rounded-full opacity-15"
        style="background:radial-gradient(circle,#8b5cf6,transparent 70%);filter:blur(100px);"
      ></div>

      <div
        class="max-w-7xl mx-auto px-4 sm:px-6 py-16 lg:py-20 w-full grid md:grid-cols-5 gap-10 items-center relative z-10"
      >
        <div class="md:col-span-3 space-y-5">
          <div class="space-y-1 hero-title-wrap">
            <div
              class="font-display text-4xl sm:text-6xl lg:text-8xl font-bold uppercase tracking-tight leading-[.92] neon-bl"
              style="color:var(--accent-bl);">K-Pop</div>
            <div
              class="font-display text-4xl sm:text-6xl lg:text-8xl font-bold uppercase tracking-tight leading-[.92] grad-bp">Merch</div>
            <div
              class="font-display text-4xl sm:text-6xl lg:text-8xl font-bold uppercase tracking-tight leading-[.92] neon-pk"
              style="color:var(--accent-pk);">Store<span style="color:var(--ow);opacity:.35;">.</span></div>
          </div>
          <p class="text-sm sm:text-base max-w-lg" style="color:var(--ow);line-height:1.7;">
            Stiker, keychain, photocard, album, lightstick — official dan fanmade K-Pop merch pilihan. Drop terbatas, harga bersaing.
          </p>
          <div class="flex flex-wrap gap-3 pt-2">
            <a
              href="#catalog"
              @click.prevent="slideScrollToSection('catalog')"
              class="btn-kpop !w-auto inline-flex items-center gap-2 px-7 py-3.5 rounded-full font-bold text-xs tracking-wider uppercase transition-all hover:scale-105 shadow-lg"
            >
              BELANJA SEKARANG
              <svg
                aria-hidden="true"
                class="w-4 h-4"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                viewBox="0 0 24 24"
              >
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7 7 7-7 7" />
              </svg>
            </a>
            <a
              href="#flash"
              @click.prevent="slideScrollToSection('flash')"
              class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full font-bold text-xs tracking-wider uppercase transition-all hover:scale-105 flash-drop-btn"
            >
              <svg
                aria-hidden="true"
                class="w-4 h-4"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                viewBox="0 0 24 24"
              >
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 2 3 14h9l-1 8 10-12h-9l1-8z" />
              </svg>
              FLASH DROP
            </a>
          </div>
          <div class="flex items-center gap-6 pt-4">
            <div>
              <span
                class="font-display text-2xl font-bold tabular-nums neon-bl"
                style="color:var(--accent-bl);"
              >
                {{ allProducts?.length || 0 }}
              </span>
              <span class="text-xs ml-1.5" style="color:var(--ow);">Produk</span>
            </div>
            <div class="hero-divider"></div>
            <div>
              <span
                class="font-display text-2xl font-bold tabular-nums neon-pk"
                style="color:var(--accent-pk);"
              >
                {{ categories?.length || 0 }}
              </span>
              <span class="text-xs ml-1.5" style="color:var(--ow);">Kategori</span>
            </div>
            <div class="hero-divider"></div>
            <div>
              <span class="font-display text-2xl font-bold tabular-nums grad-bp">{{ totalPortoCount }}</span>
              <span class="text-xs ml-1.5" style="color:var(--ow);">Porto</span>
            </div>
          </div>
        </div>

        <div
          class="md:col-span-2 h-[360px] sm:h-[440px] relative overflow-hidden rounded-2xl"
          style="mask-image:linear-gradient(to bottom,transparent,black 10%,black 90%,transparent);-webkit-mask-image:linear-gradient(to bottom,transparent,black 10%,black 90%,transparent);"
        >
          <div class="conv gap-3">
            <button
              v-for="(photo, i) in [...heroPhotos, ...heroPhotos]"
              :key="'hero-'+i"
              type="button"
              @click="openLightbox({ img: photo, name: 'Official Merch Drop #' + ((i % heroPhotos.length) + 1), group: 'SEVENTEEN', subcat: 'Official Drop' })"
              :aria-label="'Lihat pratinjau drop #' + ((i % heroPhotos.length) + 1)"
              class="flex-shrink-0 w-full rounded-2xl overflow-hidden relative group cursor-pointer text-left"
              style="aspect-ratio:3/4"
            >
              <img
                :src="photo"
                :alt="'Pratinjau Drop #' + ((i % heroPhotos.length) + 1)"
                class="w-full h-full object-cover transition-all duration-500 group-hover:scale-110 group-hover:brightness-110"
                loading="lazy"
              >
              <div
                class="absolute inset-0"
                style="background:linear-gradient(to top,rgba(11,25,41,.72),transparent 50%)"
              ></div>
              <span
                class="absolute bottom-3 left-3 font-mono text-[10px] font-bold tracking-widest keep-white text-white"
              >
                NO.{{ String((i % heroPhotos.length) + 1).padStart(2, '0') }}
              </span>
            </button>
          </div>
        </div>
      </div>
    </section>

    <section id="flash" class="py-14 relative">
      <div class="gl max-w-5xl mx-auto mb-10"></div>
      <div class="max-w-7xl mx-auto px-4 sm:px-6 text-center">
        <p
          class="text-xs font-bold tracking-[.18em] uppercase mb-2 inline-flex items-center justify-center gap-1.5"
          style="color:var(--accent-pk);"
        >
          <svg
            aria-hidden="true"
            class="w-3.5 h-3.5"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            viewBox="0 0 24 24"
          >
            <path stroke-linecap="round" stroke-linejoin="round" d="M13 2 3 14h9l-1 8 10-12h-9l1-8z" />
          </svg>
          Flash Sale
        </p>
        <h2 class="font-display text-2xl sm:text-4xl font-bold uppercase tracking-tight mb-8">{{ flashTitle }}</h2>
        <div v-if="saleDeadline" class="flex items-center justify-center gap-2 sm:gap-4 flex-wrap">
          <div v-for="(unit, idx) in countdownUnits" :key="idx" class="flex items-center gap-2 sm:gap-4">
            <div class="flex flex-col items-center">
              <div class="px-3 sm:px-5 py-2 sm:py-3 rounded-xl cd-box">
                <span class="cd-d tabular-nums">{{ unit.value }}</span>
              </div>
              <span class="cd-l">{{ unit.label }}</span>
            </div>
            <span v-if="idx < 3" class="cd-c">:</span>
          </div>
        </div>
        <p v-if="saleDeadline" class="text-[11px] mt-5 tracking-wider" style="color:var(--ow);opacity:.7;">{{ countdownLabel }}</p>
        <a v-else href="#catalog" class="text-sm hover:underline" @click.prevent="slideScrollToSection('catalog')">Lihat katalog</a>
      </div>
    </section>

    <!-- Keep the category bar sticky only for the catalog and bundles. -->
    <div class="catalog-sticky-zone">
      <section
        class="py-4 sticky z-30 cat-sticky backdrop-blur-xl"
        id="catSticky"
        style="top:var(--header-h, 102px);"
      >
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
          <div
            class="flex gap-2 overflow-x-auto pb-1 no-sb"
            style="scrollbar-width:none;-ms-overflow-style:none;"
          >
            <button
              type="button"
              @click="selectCategory('Semua')"
              class="flex-shrink-0 px-4 py-2 rounded-full text-xs font-semibold tracking-wider uppercase transition-all duration-200 cat-pill"
              :class="{ 'is-active': activeCat === 'Semua' }"
            >
              Semua
            </button>
            <button
              v-for="cat in categories"
              :key="cat.id"
              type="button"
              @click="selectCategory(cat.name)"
              class="flex-shrink-0 px-4 py-2 rounded-full text-xs font-semibold tracking-wider uppercase transition-all duration-200 cat-pill"
              :class="{ 'is-active': activeCat === cat.name }"
            >
              {{ cat.name }}
            </button>
          </div>
        </div>
      </section>

      <section id="catalog" class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
          <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
            <div>
              <h2 class="font-display text-2xl sm:text-3xl font-bold uppercase tracking-tight">Katalog Merch</h2>
              <p class="text-xs mt-1 tabular-nums" style="color:var(--ow);">{{ filteredProducts.length }} produk ditemukan</p>
            </div>
            <div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
              <div
                class="search-box flex items-center gap-2 px-3.5 py-2 flex-1 sm:w-64 md:w-72 md:flex-initial"
              >
                <svg
                  aria-hidden="true"
                  class="w-4 h-4 flex-shrink-0"
                  style="color:var(--ow);"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                  />
                </svg>
                <input
                  id="catalogSearchInput"
                  v-model="searchTerm"
                  type="text"
                  aria-label="Cari merch favoritmu di katalog"
                  placeholder="Cari merch favoritmu..."
                  class="customer-search-input bg-transparent border-none outline-none text-sm flex-1 min-w-0"
                />
                <button
                  v-if="searchTerm"
                  type="button"
                  @click="searchTerm = ''"
                  aria-label="Hapus kata kunci pencarian"
                  class="p-0.5 rounded hover:bg-white/10 transition"
                  style="color:var(--ow);"
                >
                  <svg
                    aria-hidden="true"
                    class="w-3.5 h-3.5"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2.2"
                    viewBox="0 0 24 24"
                  >
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                  </svg>
                </button>
              </div>
              <div>
                <label for="sortSel" class="sr-only">Urutkan produk</label>
                <select
                  v-model="sortBy"
                  id="sortSel"
                  class="text-xs px-3 py-2.5 rounded-lg border outline-none !w-auto"
                >
                  <option value="default">Urutkan</option>
                  <option value="low">Harga: Rendah → Tinggi</option>
                  <option value="high">Harga: Tinggi → Rendah</option>
                  <option value="rate">Rating Tertinggi</option>
                </select>
              </div>
            </div>
          </div>

          <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-5">
            <ProductCard
              v-for="product in filteredProducts"
              :key="product.id"
              :product="product"
              :is-flash-sale="isFlashSale(product)"
              @quick-view="openQuickView"
            />
          </div>

          <div
            v-if="filteredProducts.length === 0"
            class="text-center py-16 space-y-3"
            style="color:var(--ow);"
          >
            <div
              class="w-12 h-12 rounded-xl mx-auto flex items-center justify-center border border-white/10"
              style="background:var(--card-bg);"
            >
              <svg
                aria-hidden="true"
                class="w-6 h-6"
                style="color:var(--accent-bl);"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                viewBox="0 0 24 24"
              >
                <circle cx="11" cy="11" r="8" /><path stroke-linecap="round" d="m21 21-4.3-4.3"/>
              </svg>
            </div>
            <p class="text-sm font-medium">Produk tidak ditemukan</p>
            <button
              v-if="searchTerm || activeCat !== 'Semua'"
              type="button"
              @click="searchTerm = ''; activeCat = 'Semua'"
              class="px-4 py-1.5 rounded-full text-xs font-semibold border border-white/15 hover:bg-white/10 transition"
            >
              Reset Filter
            </button>
          </div>
        </div>
      </section>

      <section id="bundle" class="py-16">
        <div class="gl max-w-5xl mx-auto mb-10"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
          <div class="text-center mb-10">
            <p class="text-xs font-bold tracking-[.18em] uppercase mb-2" style="color:var(--accent-pk);">Hemat Lebih Banyak</p>
            <h2 class="font-display text-2xl sm:text-3xl font-bold uppercase tracking-tight">Bundle Deals</h2>
          </div>
          <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <div
              v-for="(bundle, i) in bundles"
              :key="i"
              class="relative rounded-2xl overflow-hidden group bundle-card"
            >
              <div class="h-44 overflow-hidden">
                <img
                  :src="bundle.img"
                  :alt="bundle.name"
                  class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                  loading="lazy"
                >
              </div>
              <div
                class="absolute inset-0 pointer-events-none"
                style="background:linear-gradient(to top,var(--nv2) 20%,transparent 60%)"
              ></div>
              <div class="relative p-5 -mt-10">
                <span
                  class="text-[10px] font-bold tracking-widest uppercase"
                  style="color:var(--accent-bl)"
                >
                  {{ bundle.group }}
                </span>
                <h3 class="font-display text-lg font-bold uppercase tracking-tight mt-1">{{ bundle.name }}</h3>
                <p class="text-[11px] mt-1" style="color:var(--ow);opacity:.85">{{ bundle.items }}</p>
                <div class="flex items-center gap-3 mt-3">
                  <span
                    class="font-mono text-base font-bold tabular-nums"
                    style="color:var(--accent-pk)"
                  >
                    {{ formatPrice(bundle.price) }}
                  </span>
                  <span
                    class="font-mono text-xs line-through tabular-nums"
                    style="color:var(--ow);opacity:.6"
                  >
                    {{ formatPrice(bundle.origPrice) }}
                  </span>
                  <span class="tag tag-sale">HEMAT {{ Math.round((1 - bundle.price / bundle.origPrice) * 100) }}%</span>
                </div>
                <button
                  type="button"
                  @click="addBundleToCart(bundle)"
                  class="w-full mt-3 py-2.5 rounded-xl text-[11px] font-bold tracking-wider uppercase transition-all hover:scale-[1.02] bundle-btn"
                >
                  {{ bundle.product_id ? '+ Tambah bundle' : 'Lihat katalog' }}
                </button>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>

    <section id="porto" class="py-16">
      <div class="gl max-w-5xl mx-auto mb-10"></div>
      <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-8">
          <p class="text-xs font-bold tracking-[.18em] uppercase mb-2" style="color:var(--accent-bl);">Commission Porto</p>
          <h2 class="font-display text-2xl sm:text-3xl font-bold uppercase tracking-tight">Jenis Commission</h2>
          <p
            class="text-xs mt-2"
            style="color:var(--ow);opacity:.8;">Pilih jenis commission favoritmu — chibi cute atau normal detailed</p>
        </div>

        <div class="flex justify-center gap-2 mb-8">
          <button
            v-for="jenis in ['CHIBI', 'NORMAL']"
            :key="jenis"
            type="button"
            @click="activePorto = jenis"
            class="px-5 py-2 rounded-full text-xs font-bold tracking-wider uppercase transition-all duration-200 cat-pill"
            :class="{ 'is-active': activePorto === jenis }"
          >
            {{ jenis }}
          </button>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
          <button
            v-for="(item, i) in currentPorto"
            :key="i"
            type="button"
            @click="openLightbox(item)"
            class="brd w-full text-left cursor-pointer"
          >
            <div class="brd-l">
              <span class="font-mono text-[9px] tracking-widest mb-1" style="color:var(--ow);opacity:.7;">NO.</span>
              <span
                class="font-display text-xl font-bold tabular-nums"
                style="color:var(--accent-pk)"
              >
                {{ String(i + 1).padStart(2, '0') }}
              </span>
              <span
                class="font-mono text-[9px] font-bold tracking-widest mt-2"
                style="color:var(--accent-bl)"
              >
                {{ activePorto }}
              </span>
            </div>
            <div class="brd-r flex items-center gap-3 min-w-0">
              <img
                :src="item.img"
                :alt="item.name"
                class="w-14 h-14 rounded-lg object-cover flex-shrink-0"
                loading="lazy"
              >
              <div class="flex-1 min-w-0">
                <p
                  class="text-[10px] font-bold tracking-[.12em] uppercase"
                  style="color:var(--ow);opacity:.75;"
                >
                  {{ item.subcat }}
                </p>
                <p class="text-xs font-semibold mt-0.5 truncate text-white">{{ item.name }}</p>
                <p class="text-[9px] mt-0.5" style="color:var(--accent-bl);">{{ item.group }}</p>
              </div>
            </div>
          </button>
        </div>

        <div
          class="mt-8 glass rounded-2xl p-6 sm:p-7 border border-white/10 flex flex-col md:flex-row items-start md:items-center justify-between gap-5"
        >
          <div class="space-y-1.5 max-w-xl">
            <span
              class="inline-flex items-center gap-2 text-xs font-mono font-bold uppercase tracking-wider text-[#89CFF0]"
            >
              <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
              Open Slot Commission · Personal &amp; Commercial Use
            </span>
            <h3 class="font-display text-xl sm:text-2xl font-bold text-white">Punya Konsep Merch atau Fanart Sendiri?</h3>
            <p class="text-xs sm:text-sm text-gray-300 leading-relaxed">
              Mulai <span class="font-mono tabular-nums font-bold text-[#FF85A1]">Rp 55.000</span> (Headshot) untuk gaya Chibi atau Normal, lengkap dengan unggah referensi dan maksimal 3x revisi.
            </p>
          </div>
          <div class="flex flex-wrap gap-3 shrink-0">
            <Link
              :href="route('commission.index') + '#commission-form'"
              class="btn-kpop !rounded-lg !w-auto px-5 py-2.5 text-xs font-bold uppercase tracking-wider inline-flex items-center gap-2"
            >
              Isi Form Commission
              <svg
                aria-hidden="true"
                class="w-4 h-4"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                viewBox="0 0 24 24"
              >
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7 7 7-7 7" />
              </svg>
            </Link>
            <Link
              :href="route('commission.index') + '#pricelist'"
              class="px-5 py-2.5 rounded-lg text-xs font-bold uppercase tracking-wider border border-white/20 text-white hover:bg-white/10 transition-colors duration-150"
            >
              Pricelist &amp; S&amp;K
            </Link>
          </div>
        </div>
      </div>
    </section>

    <section id="gallery" class="py-16 overflow-hidden select-none">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 mb-8 text-center">
        <p class="text-xs font-bold tracking-[.18em] uppercase mb-2" style="color:var(--accent-pk);">Testimoni Pelanggan</p>
        <h2 class="font-display text-2xl sm:text-3xl font-bold uppercase tracking-tight">Roll Film</h2>
        <p
          class="text-xs mt-2"
          style="color:var(--ow);opacity:.8;">Real testimoni dari pembeli — geser untuk lihat lebih banyak</p>
      </div>

      <div class="relative filmstrip-wrap" style="background:var(--bk);padding:16px 0;">
        <div class="px-6 mb-2 overflow-hidden pointer-events-none">
          <div class="flex gap-5 f-strip" style="animation:tkSc 40s linear infinite;width:max-content;">
            <div v-for="n in 128" :key="'spt-'+n" class="sprocket"></div>
          </div>
        </div>

        <div
          ref="filmViewportRef"
          class="overflow-x-auto pb-2 px-6 no-sb"
          style="scrollbar-width:none;-webkit-overflow-scrolling:touch;"
          @mousedown="handleMouseDown"
          @mousemove="handleMouseMove"
          @mouseup="handleMouseUp"
          @mouseleave="handleMouseLeave"
          @contextmenu="handleContextMenu"
          @touchstart="handleTouchStart"
          @touchmove="handleTouchMove"
          @touchend="handleTouchEnd"
          @mouseenter="isHovering = true"
          @mouseleave.passive="isHovering = false"
        >
          <div class="f-strip w-max">
            <button
              v-for="(testi, i) in duplicatedTestiList"
              :key="'film-'+i"
              type="button"
              @click="handleFrameClick(testi, i % allTestiList.length)"
              :aria-label="'Lihat bukti testimoni dari ' + testi.name"
              class="f-frame mx-2 cursor-pointer text-left"
            >
              <img
                :src="testi.img"
                :alt="'Testimoni ' + testi.name"
                loading="lazy"
                class="pointer-events-none"
              >
              <div
                class="absolute inset-x-0 bottom-0 px-2 pt-6 pb-2 text-center pointer-events-none"
                style="background:linear-gradient(to top, rgba(6,13,23,.95) 0%, rgba(6,13,23,.85) 50%, transparent 100%);"
              >
                <div class="flex items-center justify-center gap-0.5 mb-1">
                  <svg
                    v-for="s in 5"
                    :key="s"
                    aria-hidden="true"
                    class="w-2.5 h-2.5 text-amber-400"
                    fill="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"
                    />
                  </svg>
                </div>
                <p class="text-[10px] font-semibold leading-tight line-clamp-1 keep-white text-white">
                  {{ testi.quote }}
                </p>
                <p
                  class="text-[8px] font-mono mt-1 tracking-wider"
                  style="color:#FF85A1;">— {{ testi.name }} · {{ testi.city }}</p>
              </div>
              <span
                class="absolute top-2 right-3 font-mono text-[10px] font-bold pointer-events-none tabular-nums"
                style="color:#FF85A1;text-shadow:0 1px 4px rgba(0,0,0,.6);"
              >
                {{ String((i % allTestiList.length) + 1).padStart(2, '0') }}
              </span>
            </button>
          </div>
        </div>

        <div class="px-6 mt-2 overflow-hidden pointer-events-none">
          <div class="flex gap-5 f-strip" style="animation:tkSc 40s linear infinite;width:max-content;">
            <div v-for="n in 128" :key="'spb-'+n" class="sprocket"></div>
          </div>
        </div>
      </div>

      <p class="text-center text-[11px] mt-3 tracking-wider" style="color:var(--ow);opacity:.65;">
        Geser untuk jelajah • Klik foto untuk melihat bukti
      </p>
    </section>

    <section class="py-14">
      <div class="max-w-5xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-6 text-center">
          <div class="space-y-2">
            <div
              class="w-12 h-12 mx-auto rounded-xl flex items-center justify-center"
              style="background:rgba(137,207,240,.14);"
            >
              <svg
                class="w-6 h-6"
                style="color:var(--accent-bl);"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                viewBox="0 0 24 24"
              >
                <path
                  d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"
                /><path d="m9 12 2 2 4-4"/>
              </svg>
            </div>
            <p class="text-xs font-semibold">100% Official</p>
            <p class="text-[10px]" style="color:var(--ow);opacity:.7;">Produk licensed resmi</p>
          </div>
          <div class="space-y-2">
            <div
              class="w-12 h-12 mx-auto rounded-xl flex items-center justify-center"
              style="background:rgba(255,133,161,.14);"
            >
              <svg
                class="w-6 h-6"
                style="color:var(--accent-pk);"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                viewBox="0 0 24 24"
              >
                <path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2" /><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/>
              </svg>
            </div>
            <p class="text-xs font-semibold">Pengiriman Cepat</p>
            <p class="text-[10px]" style="color:var(--ow);opacity:.7;">Same day &amp; express</p>
          </div>
          <div class="space-y-2">
            <div
              class="w-12 h-12 mx-auto rounded-xl flex items-center justify-center"
              style="background:rgba(137,207,240,.14);"
            >
              <svg
                class="w-6 h-6"
                style="color:var(--accent-bl);"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                viewBox="0 0 24 24"
              >
                <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8" /><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M8 16H3v5"/>
              </svg>
            </div>
            <p class="text-xs font-semibold">Garansi Retur</p>
            <p class="text-[10px]" style="color:var(--ow);opacity:.7;">7 hari mudah retur</p>
          </div>
          <div class="space-y-2">
            <div
              class="w-12 h-12 mx-auto rounded-xl flex items-center justify-center"
              style="background:rgba(255,133,161,.14);"
            >
              <svg
                class="w-6 h-6"
                style="color:var(--accent-pk);"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                viewBox="0 0 24 24"
              >
                <rect width="18" height="11" x="3" y="11" rx="2" ry="2" /><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
              </svg>
            </div>
            <p class="text-xs font-semibold">Bayar Aman</p>
            <p class="text-[10px]" style="color:var(--ow);opacity:.7;">COD, transfer, e-wallet</p>
          </div>
        </div>
      </div>
    </section>

    <section id="gate" class="py-16">
      <div class="gl max-w-4xl mx-auto mb-10"></div>
      <div class="max-w-3xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-10">
          <p class="text-xs font-bold tracking-[.18em] uppercase mb-2" style="color:var(--accent-bl);">Gate</p>
          <h2 class="font-display text-2xl sm:text-3xl font-bold uppercase tracking-tight">Hubungi Kami</h2>
        </div>
        <div class="space-y-4">
          <div v-for="(gate, i) in gates" :key="i" class="brd">
            <div class="brd-l">
              <span class="font-mono text-[9px] tracking-widest mb-1" style="color:var(--ow);opacity:.65">GATE</span>
              <span class="font-display text-xl font-bold" style="color:var(--accent-pk)">G{{ i + 1 }}</span>
              <span
                class="font-mono text-[9px] font-bold tracking-widest mt-2"
                style="color:var(--accent-bl)"
              >
                {{ gate.code }}
              </span>
            </div>
            <div class="brd-r flex items-center justify-between gap-3">
              <div>
                <p
                  class="text-[10px] font-bold tracking-[.12em] uppercase"
                  style="color:var(--ow);opacity:.65"
                >
                  {{ gate.label }}
                </p>
                <p class="font-mono text-sm font-bold mt-0.5 text-white">{{ gate.value }}</p>
              </div>
              <a
                :href="gate.url"
                target="_blank"
                rel="noopener"
                :aria-label="'Hubungi via ' + gate.label"
                class="flex-shrink-0 w-10 h-10 rounded-xl flex items-center justify-center transition-all hover:scale-110"
                style="background:rgba(137,207,240,.14);color:var(--accent-bl)"
              >
                <svg
                  v-if="gate.code === 'IG'"
                  aria-hidden="true"
                  width="16"
                  height="16"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                >
                  <rect
                    x="2"
                    y="2"
                    width="20"
                    height="20"
                    rx="5"
                    ry="5"
                  /><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
                </svg>
                <svg
                  v-else-if="gate.code === 'WA'"
                  aria-hidden="true"
                  width="16"
                  height="16"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                >
                  <path
                    d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"
                  />
                </svg>
                <svg
                  v-else-if="gate.code === 'TK'"
                  aria-hidden="true"
                  width="16"
                  height="16"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                >
                  <path d="M9 18V5l12-2v13" /><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/>
                </svg>
                <svg
                  v-else
                  aria-hidden="true"
                  width="16"
                  height="16"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                >
                  <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" /><polyline points="22,6 12,13 2,6"/>
                </svg>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <div
      v-if="quickViewProduct"
      class="fixed inset-0 z-50 bg-black/80 backdrop-blur-md flex items-center justify-center p-4"
      @click.self="quickViewProduct = null"
    >
      <div
        role="dialog"
        aria-modal="true"
        aria-labelledby="homeQuickViewTitle"
        class="glass-dark rounded-3xl p-6 sm:p-8 w-full max-w-2xl shadow-2xl border border-white/15 animate-fadeIn relative max-h-[90vh] overflow-y-auto"
      >
        <button
          type="button"
          @click="quickViewProduct = null"
          aria-label="Tutup pratinjau produk"
          class="absolute top-4 right-4 text-gray-400 hover:text-white p-2 rounded-lg transition"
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

        <div class="grid sm:grid-cols-2 gap-6 items-center">
          <div class="relative rounded-2xl overflow-hidden aspect-square border border-white/10">
            <img
              :src="getProductImage(quickViewProduct)"
              :alt="quickViewProduct.name"
              class="w-full h-full object-cover"
            >
          </div>
          <div class="space-y-3">
            <span class="text-[10px] font-bold tracking-widest uppercase" style="color:var(--accent-bl);">
              {{ quickViewProduct.group || 'SEVENTEEN' }} · {{ quickViewProduct.category?.name || 'Merch' }}
            </span>
            <h3 id="homeQuickViewTitle" class="text-lg font-bold text-white leading-tight">
              {{ quickViewProduct.name }}
            </h3>

            <div class="flex items-center gap-2">
              <span class="font-mono tabular-nums text-xl font-bold" style="color:var(--accent-pk);">
                {{ formatPrice(quickViewProduct.sale_price || quickViewProduct.price) }}
              </span>
              <span
                v-if="quickViewProduct.sale_price"
                class="font-mono tabular-nums text-xs line-through text-gray-500"
              >
                {{ formatPrice(quickViewProduct.price) }}
              </span>
            </div>

            <p class="text-xs text-gray-300 leading-relaxed">
              {{ quickViewProduct.description || 'Merchandise fanmade dengan hasil cetak rapi dan bahan awet untuk koleksi harian.' }}
            </p>

            <div class="pt-3 border-t border-white/10 flex items-center gap-3">
              <div class="flex items-center border border-white/15 rounded-xl" style="background:var(--bg);">
                <button
                  type="button"
                  @click="modalQty = Math.max(1, modalQty - 1)"
                  aria-label="Kurangi jumlah"
                  class="px-3 py-1.5 text-sm text-gray-400 hover:text-white">−</button>
                <span class="px-2 text-xs font-mono tabular-nums font-bold">{{ modalQty }}</span>
                <button
                  type="button"
                  @click="modalQty++"
                  aria-label="Tambah jumlah"
                  class="px-3 py-1.5 text-sm text-gray-400 hover:text-white">+</button>
              </div>
              <button
                type="button"
                @click="modalAddToCart"
                class="flex-1 py-2.5 px-4 rounded-xl bg-gradient-to-r from-[#89CFF0] to-[#FF85A1] text-[#060d17] keep-dark-text font-bold text-xs tracking-wider uppercase hover:scale-[1.02] transition-all shadow-lg"
              >
                + Tambah Keranjang
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div
      v-if="activeTestiModal !== null"
      class="fixed inset-0 z-50 bg-black/85 backdrop-blur-lg flex items-center justify-center p-3 sm:p-6"
      @click.self="closeTestiModal"
    >
      <div
        role="dialog"
        aria-modal="true"
        aria-label="Bukti testimoni pelanggan"
        class="glass-dark rounded-3xl p-5 sm:p-7 w-full max-w-2xl shadow-2xl border border-white/15 animate-fadeIn relative flex flex-col max-h-[92vh]"
      >
        <div class="flex items-center justify-between pb-3 border-b border-white/10">
          <div class="flex items-center gap-2.5">
            <span
              class="text-xs font-mono tabular-nums font-bold px-2.5 py-1 rounded-full border"
              style="color:var(--accent-pk);border-color:rgba(255,133,161,.3);background:rgba(255,133,161,.1);"
            >
              BUKTI TESTIMONI #{{ String(activeTestiIndex + 1).padStart(2, '0') }} / {{ allTestiList.length }}
            </span>
            <div class="flex items-center gap-0.5" aria-label="Rating 5 bintang">
              <svg
                v-for="s in 5"
                :key="s"
                aria-hidden="true"
                class="w-3.5 h-3.5 text-amber-400"
                fill="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"
                />
              </svg>
            </div>
          </div>
          <div class="flex items-center gap-2">
            <button
              type="button"
              @click="isZoomed = !isZoomed"
              class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-white/15 text-xs text-gray-300 hover:text-white hover:bg-white/10 transition"
              :aria-label="isZoomed ? 'Perkecil foto' : 'Perbesar foto'"
            >
              <svg
                aria-hidden="true"
                class="w-3.5 h-3.5"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                viewBox="0 0 24 24"
              >
                <circle cx="11" cy="11" r="8" /><path stroke-linecap="round" d="m21 21-4.3-4.3"/>
              </svg>
              {{ isZoomed ? 'Perkecil' : 'Zoom' }}
            </button>
            <button
              type="button"
              @click="closeTestiModal"
              aria-label="Tutup lightbox testimoni"
              class="p-1.5 rounded-xl border border-white/15 text-gray-400 hover:text-white hover:bg-white/10 transition"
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
        </div>

        <button
          type="button"
          class="my-4 rounded-2xl overflow-hidden bg-black/80 border border-white/10 flex items-center justify-center relative flex-1 min-h-[300px] max-h-[480px] w-full"
          :class="isZoomed ? 'overflow-auto cursor-zoom-out' : 'cursor-zoom-in'"
          :aria-label="isZoomed ? 'Perkecil foto testimoni' : 'Perbesar foto testimoni'"
          @click="isZoomed = !isZoomed"
        >
          <img
            :src="currentTesti?.img"
            :alt="'Bukti testimoni ' + (currentTesti?.name || 'pelanggan')"
            class="object-contain transition-transform duration-300"
            :class="isZoomed ? 'scale-150 max-w-none' : 'max-h-[460px] max-w-full'"
          >
        </button>

        <div
          class="p-4 rounded-2xl border border-white/10 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3"
          style="background:var(--bg);"
        >
          <div>
            <p class="text-sm font-semibold text-white leading-snug">"{{ currentTesti?.quote }}"</p>
            <p class="text-xs font-mono mt-1" style="color:var(--accent-bl);">
              — {{ currentTesti?.name }} · {{ currentTesti?.city }} <span class="text-gray-400 font-sans">(Pelanggan NAPIRIPU)</span>
            </p>
          </div>
          <div class="flex items-center gap-2 flex-shrink-0 self-end sm:self-center">
            <button
              type="button"
              @click="prevTesti"
              class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl border border-white/15 text-xs text-white font-semibold hover:bg-white/10 transition"
            >
              <svg
                aria-hidden="true"
                class="w-3.5 h-3.5"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                viewBox="0 0 24 24"
              >
                <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" />
              </svg>
              Prev
            </button>
            <button
              type="button"
              @click="nextTesti"
              class="inline-flex items-center gap-1 px-4 py-1.5 rounded-xl bg-gradient-to-r from-[#89CFF0] to-[#FF85A1] text-[#060d17] keep-dark-text text-xs font-bold hover:scale-105 transition-all shadow"
            >
              Next
              <svg
                aria-hidden="true"
                class="w-3.5 h-3.5"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                viewBox="0 0 24 24"
              >
                <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6" />
              </svg>
            </button>
          </div>
        </div>
      </div>
    </div>

    <div
      v-if="lightboxItem"
      class="fixed inset-0 z-50 bg-black/85 backdrop-blur-lg flex items-center justify-center p-4"
      @click.self="lightboxItem = null"
    >
      <div
        role="dialog"
        aria-modal="true"
        aria-labelledby="homeLightboxTitle"
        class="glass-dark rounded-3xl p-5 sm:p-6 w-full max-w-lg shadow-2xl border border-white/15 animate-fadeIn text-center relative"
      >
        <button
          type="button"
          @click="lightboxItem = null"
          aria-label="Tutup pratinjau karya"
          class="absolute top-4 right-4 text-gray-400 hover:text-white p-2 rounded-lg transition"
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
        <div class="rounded-2xl overflow-hidden aspect-square border border-white/10 mb-4 bg-black">
          <img :src="lightboxItem.img" :alt="lightboxItem.name" class="w-full h-full object-contain">
        </div>
        <p
          class="text-[10px] font-bold uppercase tracking-widest"
          style="color:var(--accent-bl);">{{ lightboxItem.group }} · {{ lightboxItem.subcat }}</p>
        <h3 id="homeLightboxTitle" class="text-base font-bold text-white mt-0.5">{{ lightboxItem.name }}</h3>
        <div class="mt-4 pt-3 border-t border-white/10 flex items-center justify-center gap-3">
          <Link
            :href="route('commission.index', { type: (lightboxItem.jenis || activePorto).toLowerCase() }) + '#commission-form'"
            class="inline-block px-6 py-2.5 rounded-lg bg-gradient-to-r from-[#89CFF0] to-[#FF85A1] text-[#060d17] keep-dark-text font-bold text-xs tracking-wider uppercase transition-opacity duration-150 hover:opacity-90 shadow-lg"
          >
            Pesan Custom Serupa
          </Link>
        </div>
      </div>
    </div>
  </CustomerLayout>
</template>

<script setup>
import { ref, computed, nextTick, onMounted, onUnmounted } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import CustomerLayout from '@/Layouts/CustomerLayout.vue';
import ProductCard from '@/Components/ProductCard.vue';
import { useEscapeKey } from '@/composables/useEscapeKey';
import { slideScrollToSection, getStickyHeaderHeight } from '@/composables/useSmoothSlide';
import { useProductQuickView } from '@/composables/useProductQuickView';
import { showCartError } from '@/utils/cart';
import { formatRupiah as formatPrice } from '@/utils/format';
import { getProductImage } from '@/utils/productImage';
import { discountPercentage, isActiveFlashSale } from '@/utils/productSale';

const props = defineProps({
  categories: Array,
  allProducts: Array,
  featuredProducts: Array,
  flashSaleProducts: Array,
  activePromo: Object,
  heroPhotos: Array,
  bundles: Array,
  commissionPorto: Object,
  testiGallery: Array,
  gates: Array,
  announcements: Array,
  dropDate: String,
});

const page = usePage();
const activeCat = ref('Semua');
const searchTerm = ref('');
const sortBy = ref('default');
const activePorto = ref('CHIBI');

const totalPortoCount = computed(
  () => (props.commissionPorto?.CHIBI?.length || 0) + (props.commissionPorto?.NORMAL?.length || 0),
);

const { quickViewProduct, modalQty, openQuickView, modalAddToCart } = useProductQuickView(page);

const lightboxItem = ref(null);

useEscapeKey(
  () => !!lightboxItem.value,
  () => {
    lightboxItem.value = null;
  },
);

const TESTI_QUOTES = [
  { quote: 'Packing rapi banget, fast respond!', name: 'Dinda', city: 'Jakarta' },
  { quote: 'Barang ori, sesuai foto. Worth it!', name: 'Sari', city: 'Bandung' },
  { quote: 'Detail chibi gokil, jago banget!', name: 'Rina', city: 'Surabaya' },
  { quote: 'Dikirim cepet, packing aman. Recommended!', name: 'Ayu', city: 'Yogyakarta' },
  { quote: 'Lanyard lucu parah, temen pada nanya', name: 'Tania', city: 'Semarang' },
  { quote: 'Carabiner premium, nggak gampang rusak', name: 'Rizki', city: 'Bekasi' },
  { quote: 'Bonus poster freebies, terharu', name: 'Maya', city: 'Depok' },
  { quote: 'Keychain NCT127 ori, hologram lengkap', name: 'Putri', city: 'Tangerang' },
  { quote: 'Photocard holder protected banget', name: 'Nadia', city: 'Bogor' },
  { quote: 'Sticker sheet glossy, warna vibrant', name: 'Sasa', city: 'Medan' },
  { quote: 'Handfan BabyMonster premium quality', name: 'Lia', city: 'Makassar' },
  { quote: 'Pelayanan ramah, dikirim super cepat', name: 'Dewi', city: 'Denpasar' },
  { quote: 'Standee HD banget, printing tajam', name: 'Rara', city: 'Palembang' },
  { quote: 'Mini lanyard jadi favorit harian', name: 'Yuni', city: 'Malang' },
  { quote: 'Pin button warna sharp, nggak luntur', name: 'Lala', city: 'Sukabumi' },
  { quote: 'Commission chibi-nya insane hasilnya', name: 'Sheila', city: 'Cirebon' },
  { quote: 'Freebies doll Haechan lucu parah', name: 'Riri', city: 'Garut' },
  { quote: 'COD dipakaiin, kurir sopan. Mantap!', name: 'Lina', city: 'Bekasi' },
  { quote: 'Harga bersaing, kualitas premium', name: 'Bunga', city: 'Jakarta' },
  { quote: 'PC BTS Arirang ori, hologram jelas', name: 'Sasa', city: 'Lampung' },
  { quote: 'Bonus poster NCT127, surprise banget', name: 'Anin', city: 'Padang' },
  { quote: 'Keranjang K-pop paling lengkap', name: 'Tya', city: 'Tegal' },
  { quote: 'Packing dijamin aman, bubble wrap rapat', name: 'Mega', city: 'Pekalongan' },
  { quote: 'Respon penjual cepet, sabar ngajarin', name: 'Ratna', city: 'Klaten' },
  { quote: 'Lanyard NCT127 detail, bandana cantik', name: 'Indah', city: 'Sukabumi' },
  { quote: 'Handfan Jaehyun HQ, dipake konser mantap', name: 'Tyas', city: 'Purwokerto' },
  { quote: 'Keychain Taesan lucu, jadi koleksi', name: 'Wati', city: 'Jember' },
  { quote: 'PC holder protektif, worth it banget', name: 'Ning', city: 'Tasikmalaya' },
  { quote: 'Bonus pin Jaehee Riku, happy banget', name: 'Lia', city: 'Madiun' },
  { quote: 'Sticker iKON kualitas printing tajam', name: 'Yuna', city: 'Surabaya' },
  { quote: 'Sample commission dikirim transparan', name: 'Via', city: 'Salatiga' },
  { quote: 'Pelayanan top, seumur hidup langganan!', name: 'Yanti', city: 'Cilacap' },
];

const allTestiList = computed(() => {
  const gallery = props.testiGallery || [];
  return gallery.map((img, idx) => {
    const q = TESTI_QUOTES[idx] || TESTI_QUOTES[idx % TESTI_QUOTES.length];
    return {
      img,
      quote: q.quote,
      name: q.name,
      city: q.city,
    };
  });
});

const duplicatedTestiList = computed(() => {
  return [...allTestiList.value, ...allTestiList.value];
});

const filmViewportRef = ref(null);
const isAutoScrolling = ref(true);
const isHovering = ref(false);
const autoScrollSpeed = 1.0;
let animationFrameId = null;

const isDragging = ref(false);
let startX = 0;
let startScrollLeft = 0;
let dragDistance = 0;

const startAutoScroll = () => {
  const step = () => {
    if (filmViewportRef.value && isAutoScrolling.value && !isHovering.value && !isDragging.value) {
      filmViewportRef.value.scrollLeft += autoScrollSpeed;
      if (filmViewportRef.value.scrollLeft >= filmViewportRef.value.scrollWidth / 2) {
        filmViewportRef.value.scrollLeft = 0;
      }
    }
    animationFrameId = requestAnimationFrame(step);
  };
  animationFrameId = requestAnimationFrame(step);
};

// Both mouse buttons can drag the gallery.
let wasRightClickDrag = false;

const handleMouseDown = (e) => {
  if (e.button !== 0 && e.button !== 2) return;
  isDragging.value = true;
  dragDistance = 0;
  startX = e.pageX;
  if (e.button === 2) {
    wasRightClickDrag = true;
  }
  if (filmViewportRef.value) {
    startScrollLeft = filmViewportRef.value.scrollLeft;
  }
};

const handleMouseMove = (e) => {
  if (!isDragging.value || !filmViewportRef.value) return;
  e.preventDefault();
  const currentX = e.pageX;
  const walk = (currentX - startX) * 1.6;
  dragDistance += Math.abs(currentX - startX);

  const halfWidth = filmViewportRef.value.scrollWidth / 2;
  let targetScroll = startScrollLeft - walk;

  if (targetScroll <= 0) {
    filmViewportRef.value.scrollLeft = halfWidth + targetScroll;
    startX = currentX;
    startScrollLeft = filmViewportRef.value.scrollLeft;
  } else if (targetScroll >= halfWidth) {
    filmViewportRef.value.scrollLeft = targetScroll - halfWidth;
    startX = currentX;
    startScrollLeft = filmViewportRef.value.scrollLeft;
  } else {
    filmViewportRef.value.scrollLeft = targetScroll;
  }
};

const handleMouseUp = () => {
  if (isDragging.value) {
    isDragging.value = false;
    setTimeout(() => {
      wasRightClickDrag = false;
    }, 150);
  }
};

const handleMouseLeave = () => {
  isHovering.value = false;
};

const handleContextMenu = (e) => {
  e.preventDefault();
};

const handleGlobalContextMenu = (e) => {
  if (wasRightClickDrag || isDragging.value || dragDistance > 8) {
    e.preventDefault();
  }
};

const handleTouchStart = (e) => {
  if (e.touches.length !== 1) return;
  isDragging.value = true;
  dragDistance = 0;
  startX = e.touches[0].pageX;
  if (filmViewportRef.value) {
    startScrollLeft = filmViewportRef.value.scrollLeft;
  }
};

const handleTouchMove = (e) => {
  if (!isDragging.value || !filmViewportRef.value || e.touches.length !== 1) return;
  const currentX = e.touches[0].pageX;
  const walk = (currentX - startX) * 1.5;
  dragDistance += Math.abs(currentX - startX);
  filmViewportRef.value.scrollLeft = startScrollLeft - walk;
};

const handleTouchEnd = () => {
  isDragging.value = false;
};

const activeTestiModal = ref(null);
const activeTestiIndex = ref(0);
const isZoomed = ref(false);

const currentTesti = computed(() => {
  return allTestiList.value[activeTestiIndex.value] || null;
});

const handleFrameClick = (testi, index) => {
  if (dragDistance > 6) return;
  openTestiModal(index);
};

const openTestiModal = (index) => {
  activeTestiIndex.value = index;
  activeTestiModal.value = true;
  isZoomed.value = false;
};

const closeTestiModal = () => {
  activeTestiModal.value = null;
  isZoomed.value = false;
};

const nextTesti = () => {
  activeTestiIndex.value = (activeTestiIndex.value + 1) % allTestiList.value.length;
  isZoomed.value = false;
};

const prevTesti = () => {
  activeTestiIndex.value =
    (activeTestiIndex.value - 1 + allTestiList.value.length) % allTestiList.value.length;
  isZoomed.value = false;
};

const handleKeyDown = (e) => {
  if (activeTestiModal.value !== null) {
    if (e.key === 'ArrowRight') nextTesti();
    else if (e.key === 'ArrowLeft') prevTesti();
    else if (e.key === 'Escape') closeTestiModal();
  }
};

const resolveCategoryName = (raw) => {
  if (!raw) return 'Semua';
  const target = String(raw).trim().toLowerCase();
  const match = (props.categories || []).find(
    (c) => c.name?.toLowerCase() === target || c.slug?.toLowerCase() === target,
  );
  return match ? match.name : 'Semua';
};

const selectCategory = (catName) => {
  activeCat.value = catName;
  const bundleEl = document.getElementById('bundle');
  const catBar = document.getElementById('catSticky');
  const threshold = getStickyHeaderHeight() + (catBar?.offsetHeight || 72) + 20;
  if (bundleEl && bundleEl.getBoundingClientRect().top <= threshold) {
    slideScrollToSection('catalog');
  }
};

const handleSelectCategoryEvent = (e) => {
  activeCat.value = resolveCategoryName(e.detail);
};

const handleSearchEvent = (e) => {
  searchTerm.value = e.detail || '';
};

const addBundleToCart = (bundle) => {
  if (!bundle.product_id) {
    slideScrollToSection('catalog');
    return;
  }
  if (!page.props.auth.user) {
    router.visit(route('login'));
    return;
  }

  router.post(
    route('cart.add'),
    {
      product_id: bundle.product_id,
      quantity: 1,
    },
    {
      preserveScroll: true,
      onError: showCartError,
      onSuccess: () => {
        window.dispatchEvent(
          new CustomEvent('napiripu-toast', {
            detail: {
              message: `"${bundle.name}" ditambahkan ke keranjang!`,
              type: 'success',
              actionHref: route('cart.index'),
              actionLabel: 'Lihat Keranjang',
            },
          }),
        );
      },
    },
  );
};

const openLightbox = (item) => {
  lightboxItem.value = item;
};

const filteredProducts = computed(() => {
  let list = [...(props.allProducts || [])];
  if (activeCat.value !== 'Semua') {
    list = list.filter((p) => p.category?.name === activeCat.value);
  }
  if (searchTerm.value.trim()) {
    const q = searchTerm.value.trim().toLowerCase();
    list = list.filter(
      (p) =>
        p.name.toLowerCase().includes(q) ||
        (p.group || '').toLowerCase().includes(q) ||
        (p.category?.name || '').toLowerCase().includes(q),
    );
  }
  if (sortBy.value === 'low') list.sort((a, b) => (a.sale_price || a.price) - (b.sale_price || b.price));
  else if (sortBy.value === 'high')
    list.sort((a, b) => (b.sale_price || b.price) - (a.sale_price || a.price));
  else if (sortBy.value === 'rate') list.sort((a, b) => b.rating_avg - a.rating_avg);
  return list;
});

const currentPorto = computed(() => {
  return props.commissionPorto?.[activePorto.value] || [];
});

const saleClock = ref(Date.now());
let countdownInterval = null;

const isFlashSale = (product) => isActiveFlashSale(product, saleClock.value);

const saleProducts = computed(() => (props.allProducts || []).filter((p) => p.is_flash_sale));
const saleDeadlines = computed(() => saleProducts.value
  .map((p) => Date.parse(p.flash_sale_ends_at))
  .filter(Number.isFinite)
  .sort((a, b) => a - b));
const saleDeadline = computed(() => saleDeadlines.value.find((time) => time > saleClock.value));
const flashTitle = computed(() => {
  const active = saleProducts.value.filter(isFlashSale);
  if (!active.length) return 'Belum ada flash sale aktif';
  const largest = Math.max(...active.map(discountPercentage));
  return largest ? 'Diskon hingga ' + largest + '%' : 'Flash sale sedang berlangsung';
});

const countdownLabel = computed(() => new Date(saleDeadline.value).toLocaleString('id-ID', {
  dateStyle: 'full', timeStyle: 'short', timeZone: 'Asia/Seoul',
}) + ' KST');

const countdownUnits = computed(() => {
  const seconds = Math.ceil((saleDeadline.value - saleClock.value) / 1000);
  const pad = (n) => String(Math.floor(n)).padStart(2, '0');
  return [
    { value: pad(seconds / 86400), label: 'HARI' },
    { value: pad((seconds / 3600) % 24), label: 'JAM' },
    { value: pad((seconds / 60) % 60), label: 'MENIT' },
    { value: pad(seconds % 60), label: 'DETIK' },
  ];
});

onMounted(() => {
  startAutoScroll();

  window.addEventListener('napiripu-search', handleSearchEvent);
  window.addEventListener('napiripu-select-category', handleSelectCategoryEvent);
  window.addEventListener('mousemove', handleMouseMove);
  window.addEventListener('mouseup', handleMouseUp);
  window.addEventListener('contextmenu', handleGlobalContextMenu);
  window.addEventListener('keydown', handleKeyDown);

  const urlParams = new URLSearchParams(window.location.search);
  if (urlParams.has('category')) {
    activeCat.value = resolveCategoryName(urlParams.get('category'));
  }
  if (urlParams.has('search')) {
    searchTerm.value = urlParams.get('search') || '';
  }

  const hash = window.location.hash.replace('#', '');
  if (hash && ['catalog', 'gate', 'flash', 'bundle', 'porto'].includes(hash)) {
    nextTick(() => {
      requestAnimationFrame(() => {
        slideScrollToSection(hash);
      });
    });
  }

  if (saleDeadline.value) {
    countdownInterval = setInterval(() => {
      saleClock.value = Date.now();
      if (!saleDeadline.value) clearInterval(countdownInterval);
    }, 1000);
  }
});

onUnmounted(() => {
  if (animationFrameId) cancelAnimationFrame(animationFrameId);
  if (countdownInterval) clearInterval(countdownInterval);
  window.removeEventListener('napiripu-search', handleSearchEvent);
  window.removeEventListener('napiripu-select-category', handleSelectCategoryEvent);
  window.removeEventListener('mousemove', handleMouseMove);
  window.removeEventListener('mouseup', handleMouseUp);
  window.removeEventListener('contextmenu', handleGlobalContextMenu);
  window.removeEventListener('keydown', handleKeyDown);
});
</script>

<style scoped>
.f-frame {
  user-select: none;
  -webkit-user-select: none;
  -webkit-user-drag: none;
}

.f-frame img {
  -webkit-user-drag: none;
  user-select: none;
}
</style>
