<template>
  <CustomerLayout>
    <Head title="NAPIRIPU - K-Pop Merch & Custom Commission Studio" />

    <!-- ═══ HERO ═══ -->
    <section class="min-h-[88vh] flex items-center relative overflow-hidden">
      <div class="absolute top-1/3 left-1/4 w-[500px] h-[500px] rounded-full opacity-[.07]" style="background:var(--bl);filter:blur(140px);"></div>
      <div class="absolute bottom-1/4 right-1/3 w-[400px] h-[400px] rounded-full opacity-[.06]" style="background:var(--pk);filter:blur(120px);"></div>
      <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[300px] h-[300px] rounded-full opacity-[.04]" style="background:var(--rd);filter:blur(100px);"></div>
      
      <div class="max-w-7xl mx-auto px-4 sm:px-6 py-20 w-full grid md:grid-cols-5 gap-10 items-center relative z-10">
        <div class="md:col-span-3 space-y-5">
          <div class="space-y-1">
            <div class="kin font-display text-4xl sm:text-6xl lg:text-8xl font-bold uppercase tracking-tight leading-[.92]" style="color:#89CFF0;">K-Pop</div>
            <div class="kin font-display text-4xl sm:text-6xl lg:text-8xl font-bold uppercase tracking-tight leading-[.92]" style="background:linear-gradient(135deg,#89CFF0,#FF85A1);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">Merch</div>
            <div class="kin font-display text-4xl sm:text-6xl lg:text-8xl font-bold uppercase tracking-tight leading-[.92]" style="color:#FF85A1;text-shadow:0 0 20px rgba(255,133,161,.6),0 0 80px rgba(255,133,161,.15);">Store<span style="color:#a0a4c0;opacity:.3;">.</span></div>
          </div>
          <p class="kin text-sm sm:text-base max-w-lg" style="color:var(--ow);line-height:1.7;">
            Stiker, keychain akrilik, photocard holder, standee — official & fanmade K-Pop merch premium dari Seoul ke kotamu. Drop terbatas, kualitas terbaik. 🇰🇷 × 🇮🇩
          </p>
          <div class="kin flex flex-wrap gap-3 pt-2">
            <a href="#catalog" class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl font-bold text-sm transition-all hover:scale-105 shadow-xl" style="background:#89CFF0;color:#060d17;box-shadow:0 0 25px rgba(137,207,240,.25);">
              BELANJA SEKARANG →
            </a>
            <Link :href="route('commission.index')" class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl font-bold text-sm transition-all hover:scale-105 shadow-xl" style="background:rgba(255,133,161,.15);color:#FF85A1;border:1px solid rgba(255,133,161,.25);">
              🎨 ORDER CUSTOM COMMISSION
            </Link>
          </div>
          <div class="kin flex items-center gap-6 pt-4">
            <div><span class="font-display text-2xl font-bold" style="color:#89CFF0;">2.5K+</span><span class="text-xs ml-1" style="color:var(--ow);">Produk Terjual</span></div>
            <div style="width:1px;height:24px;background:rgba(255,255,255,.1);"></div>
            <div><span class="font-display text-2xl font-bold" style="color:#FF85A1;">500+</span><span class="text-xs ml-1" style="color:var(--ow);">Custom Porto</span></div>
            <div style="width:1px;height:24px;background:rgba(255,255,255,.1);"></div>
            <div><span class="font-display text-2xl font-bold" style="color:var(--wh);">4.9</span><span class="text-xs ml-1" style="color:var(--ow);">★ Rating</span></div>
          </div>
        </div>

        <div class="md:col-span-2 h-[360px] sm:h-[440px] relative overflow-hidden rounded-3xl border border-white/10 shadow-2xl" style="mask-image:linear-gradient(to bottom,transparent,black 10%,black 90%,transparent);-webkit-mask-image:linear-gradient(to bottom,transparent,black 10%,black 90%,transparent);">
          <div class="conv gap-3">
            <div v-for="(photo, i) in [...heroPhotos, ...heroPhotos]" :key="'hero-'+i"
                 class="flex-shrink-0 w-full rounded-2xl overflow-hidden relative group cursor-pointer"
                 @click="openLightbox({ img: photo, name: 'NAPIRIPU Merch Drop #' + (i + 1), group: 'Official Drop', subcat: 'K-Pop Goods' })"
                 style="aspect-ratio:3/4">
              <img :src="photo" alt="" class="w-full h-full object-cover transition-all duration-500 group-hover:scale-110 group-hover:brightness-110" loading="lazy">
              <div class="absolute inset-0" style="background:linear-gradient(to top,rgba(11,25,41,.7),transparent 50%)"></div>
              <span class="absolute bottom-3 left-3 font-mono text-[10px] font-bold tracking-widest text-[#FF85A1]">
                NO.{{ String(i % heroPhotos.length + 1).padStart(2, '0') }}
              </span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ═══ PROFIL STUDIO NAPIRIPU (#about) ═══ -->
    <section id="about" class="py-16 relative">
      <div class="gl max-w-5xl mx-auto mb-12"></div>
      <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center max-w-3xl mx-auto mb-12">
          <p class="text-xs font-bold tracking-[.18em] uppercase mb-2 text-[#89CFF0]">✦ Profil Studio & Identitas ✦</p>
          <h2 class="font-display text-2xl sm:text-4xl font-bold uppercase tracking-tight text-white">
            NAPIRIPU CREATIVE STUDIO
          </h2>
          <p class="text-xs sm:text-sm text-gray-300 mt-3 leading-relaxed">
            Berdiri sejak 2022, NAPIRIPU adalah studio kreatif independen spesialis merchandise K-Pop official & fanmade di Indonesia. Dari ilustrasi chibi lucu hingga photocard holder akrilik elegan, kami menghidupkan kecintaanmu pada idola dengan kualitas craftsmanship terbaik.
          </p>
        </div>

        <!-- 4 Craftsmanship Interactive Feature Cards -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
          <div v-for="(item, idx) in studioPillars" :key="idx"
               class="p-6 rounded-3xl bg-[#0b1929]/80 border border-white/10 hover:border-pink-500/40 transition-all duration-300 hover:-translate-y-1.5 shadow-xl group">
            <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-2xl mb-4 group-hover:scale-110 transition-transform"
                 :style="{ background: item.bg }">
              {{ item.icon }}
            </div>
            <h3 class="font-display text-base font-bold text-white mb-1.5">{{ item.title }}</h3>
            <p class="text-xs text-gray-400 leading-relaxed">{{ item.desc }}</p>
          </div>
        </div>

        <!-- Interactive Voucher Banner Box -->
        <div class="mt-12 p-6 sm:p-8 rounded-3xl bg-gradient-to-r from-blue-900/30 via-purple-900/20 to-pink-900/30 border border-pink-500/30 flex flex-col md:flex-row items-center justify-between gap-6 shadow-2xl">
          <div class="space-y-1 text-center md:text-left">
            <span class="text-[10px] font-mono uppercase tracking-widest px-2.5 py-1 rounded-full bg-pink-500/20 text-[#FF85A1] font-bold">
              KLAIM DISKON PELANGGAN
            </span>
            <h3 class="text-xl sm:text-2xl font-bold font-display text-white mt-2">Diskon 15% Untuk Belanja Pertamamu!</h3>
            <p class="text-xs text-gray-300">Gunakan kode voucher di bawah saat checkout tanpa syarat minimal belanja.</p>
          </div>
          <div class="flex items-center gap-3">
            <div class="px-5 py-3 rounded-2xl bg-[#060d17] border border-pink-400/50 font-mono text-base font-bold text-[#FF85A1] tracking-wider shadow-inner">
              NAPIRIPU26
            </div>
            <button @click="copyVoucher('NAPIRIPU26')"
                    class="px-5 py-3 rounded-2xl font-bold text-xs bg-gradient-to-r from-[#89CFF0] to-[#FF85A1] text-[#060d17] hover:scale-105 active:scale-95 transition shadow-lg">
              Salin Kode 📋
            </button>
          </div>
        </div>
      </div>
    </section>

    <!-- ═══ FLASH SALE COUNTDOWN ═══ -->
    <section id="flash" class="py-14 relative">
      <div class="gl max-w-5xl mx-auto mb-10"></div>
      <div class="max-w-7xl mx-auto px-4 sm:px-6 text-center">
        <p class="text-xs font-bold tracking-[.18em] uppercase mb-2" style="color:var(--pk);">⚡ Flash Sale</p>
        <h2 class="font-display text-2xl sm:text-4xl font-bold uppercase tracking-tight mb-8">Diskon Hingga 40%</h2>
        <div class="flex items-center justify-center gap-2 sm:gap-4 flex-wrap">
          <div v-for="(unit, idx) in countdownUnits" :key="idx" class="flex items-center gap-2 sm:gap-4">
            <div class="flex flex-col items-center">
              <div class="px-3 sm:px-5 py-2 sm:py-3 rounded-xl" style="background:var(--nv2);border:1px solid rgba(255,255,255,.06)">
                <span class="cd-d">{{ unit.value }}</span>
              </div>
              <span class="cd-l">{{ unit.label }}</span>
            </div>
            <span v-if="idx < 3" class="cd-c">:</span>
          </div>
        </div>
        <p class="text-[11px] mt-5 tracking-wider" style="color:var(--ow);opacity:.4;">{{ countdownLabel }}</p>
      </div>
    </section>

    <!-- ═══ CATEGORIES (sticky) ═══ -->
    <section class="py-6 sticky z-30 backdrop-blur-xl" id="catSticky" style="background:rgba(11,25,41,.92);border-top:1px solid rgba(255,255,255,.03);border-bottom:1px solid rgba(255,255,255,.03);">
      <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex gap-2 overflow-x-auto pb-1 no-sb" style="scrollbar-width:none;">
          <button @click="activeCat = 'Semua'" class="flex-shrink-0 px-4 py-2 rounded-xl text-xs font-semibold tracking-wider uppercase transition-all"
            :style="activeCat === 'Semua' ? 'background:linear-gradient(135deg,var(--bl),var(--pk));color:var(--bk);box-shadow:0 0 20px rgba(137,207,240,.15)' : 'background:rgba(255,255,255,.04);color:var(--ow)'">
            Semua
          </button>
          <button v-for="cat in categories" :key="cat.id" @click="activeCat = cat.name"
            class="flex-shrink-0 px-4 py-2 rounded-xl text-xs font-semibold tracking-wider uppercase transition-all"
            :style="activeCat === cat.name ? 'background:linear-gradient(135deg,var(--bl),var(--pk));color:var(--bk);box-shadow:0 0 20px rgba(137,207,240,.15)' : 'background:rgba(255,255,255,.04);color:var(--ow)'">
            {{ cat.name }}
          </button>
        </div>
      </div>
    </section>

    <!-- ═══ CATALOG GRID ═══ -->
    <section id="catalog" class="py-12">
      <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex items-end justify-between mb-8">
          <div>
            <h2 class="font-display text-2xl sm:text-3xl font-bold uppercase tracking-tight">Katalog Merch SEVENTEEN</h2>
            <p class="text-xs mt-1" style="color:var(--ow);">{{ filteredProducts.length }} produk ditemukan • Hover untuk Tambah Keranjang & Wishlist</p>
          </div>
          <select v-model="sortBy" class="text-xs px-3 py-2 rounded-xl bg-[#060d17] border outline-none text-white" style="border-color:rgba(255,255,255,.1);">
            <option value="default">Urutkan Rekomendasi</option>
            <option value="low">Harga: Rendah → Tinggi</option>
            <option value="high">Harga: Tinggi → Rendah</option>
            <option value="rate">Rating Tertinggi</option>
          </select>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-5">
          <ProductCard v-for="product in filteredProducts" :key="product.id"
                       :product="product"
                       @quick-view="openQuickView" />
        </div>

        <div v-if="filteredProducts.length === 0" class="text-center py-20" style="color:var(--ow);opacity:.4">
          <p class="text-lg mb-2">😭</p>
          <p class="text-sm">Produk kategori ini belum tersedia.</p>
        </div>
      </div>
    </section>

    <!-- ═══ BUNDLE DEALS ═══ -->
    <section class="py-16">
      <div class="gl max-w-5xl mx-auto mb-10"></div>
      <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-10">
          <p class="text-xs font-bold tracking-[.18em] uppercase mb-2" style="color:var(--pk);">Hemat Lebih Banyak</p>
          <h2 class="font-display text-2xl sm:text-3xl font-bold uppercase tracking-tight">Bundle Deals Spesial</h2>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
          <div v-for="(bundle, i) in bundles" :key="i" class="p-card group relative flex flex-col justify-between">
            <div class="relative overflow-hidden rounded-t-xl" style="aspect-ratio:3/4">
              <img :src="bundle.img" :alt="bundle.name" class="p-img w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
              <span class="absolute top-2.5 left-2.5 tag tag-sale shadow">BUNDLE PACK</span>
              <span class="absolute top-2.5 right-2.5 text-[9px] font-bold px-2 py-0.5 rounded-md shadow" style="background:rgba(251,191,36,.2);color:#fbbf24">-{{ Math.round((1 - bundle.price / bundle.origPrice) * 100) }}%</span>
            </div>
            <div class="p-4 flex-1 flex flex-col justify-between">
              <div>
                <span class="text-[10px] font-bold tracking-widest uppercase" style="color:var(--bl)">{{ bundle.group }}</span>
                <h3 class="text-sm font-semibold mt-1">{{ bundle.name }}</h3>
                <p class="text-[11px] mt-1" style="color:var(--ow);opacity:.6;">{{ bundle.items }}</p>
              </div>
              <div class="mt-4 pt-3 border-t border-white/5 flex items-center justify-between">
                <div>
                  <span class="font-mono text-sm font-bold" style="color:var(--pk)">{{ formatPrice(bundle.price) }}</span>
                  <span class="font-mono text-[11px] line-through ml-2" style="color:var(--ow);opacity:.4">{{ formatPrice(bundle.origPrice) }}</span>
                </div>
                <Link :href="route('products.index')" class="text-xs font-bold text-[#89CFF0] hover:underline">
                  Beli Bundle →
                </Link>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ═══ COMMISSION PORTO ═══ -->
    <section id="porto" class="py-16">
      <div class="gl max-w-5xl mx-auto mb-10"></div>
      <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-8">
          <p class="text-xs font-bold tracking-[.18em] uppercase mb-2" style="color:var(--bl);">Portofolio Interaktif</p>
          <h2 class="font-display text-2xl sm:text-3xl font-bold uppercase tracking-tight">Hasil Commission Pelanggan</h2>
          <p class="text-xs mt-2" style="color:var(--ow);opacity:.6;">Klik salah satu kartu untuk melihat preview HD resolusi penuh</p>
        </div>
        <div class="flex justify-center gap-2 mb-8">
          <button v-for="jenis in ['CHIBI', 'NORMAL']" :key="jenis" @click="activePorto = jenis"
            class="px-5 py-2 rounded-xl text-xs font-bold tracking-wider uppercase transition-all"
            :style="activePorto === jenis ? 'background:linear-gradient(135deg,var(--bl),var(--pk));color:var(--bk)' : 'background:rgba(255,255,255,.04);color:var(--ow)'">
            {{ jenis }} STYLE
          </button>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
          <div v-for="(item, i) in currentPorto" :key="i"
               @click="openLightbox(item)"
               class="p-card group cursor-pointer hover:border-pink-500/40 transition-all duration-200">
            <div class="relative overflow-hidden rounded-t-xl" style="aspect-ratio:3/4">
              <img :src="item.img" :alt="item.name" class="p-img w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" loading="lazy">
              <span class="absolute top-2.5 left-2.5 tag tag-new">{{ item.subcat }}</span>
              <span class="absolute bottom-2.5 right-2.5 px-2 py-0.5 rounded-lg bg-black/60 backdrop-blur-sm text-[10px] text-white">🔍 Preview HD</span>
            </div>
            <div class="p-3 sm:p-4">
              <span class="text-[10px] font-bold tracking-widest uppercase" style="color:var(--bl)">{{ item.group }} · {{ activePorto }}</span>
              <h3 class="text-xs sm:text-sm font-semibold mt-1">{{ item.name }}</h3>
            </div>
          </div>
        </div>
        <div class="text-center mt-10">
          <Link :href="route('commission.index')" class="inline-flex items-center gap-2 px-8 py-3.5 rounded-2xl font-bold text-sm transition-all hover:scale-105 shadow-xl" style="background:linear-gradient(135deg,var(--bl),var(--pk));color:var(--bk);">
            BUAT CUSTOM COMMISSION SEKARANG →
          </Link>
        </div>
      </div>
    </section>

    <!-- ═══ ROLL FILM TESTIMONI (AUTO-SCROLL & DRAGABLE) ═══ -->
    <section id="gallery" class="py-16 overflow-hidden select-none">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 mb-6">
        <div class="flex flex-col md:flex-row items-center justify-between gap-4 text-center md:text-left">
          <div>
            <div class="flex items-center justify-center md:justify-start gap-2 mb-1.5">
              <span class="w-2 h-2 rounded-full bg-pink-500 animate-ping"></span>
              <p class="text-xs font-bold tracking-[.18em] uppercase text-[#FF85A1]">✦ Real Buyer Reviews ✦</p>
            </div>
            <h2 class="font-display text-2xl sm:text-4xl font-bold uppercase tracking-tight text-white">
              Roll Film Testimoni Carat
            </h2>
            <p class="text-xs text-gray-400 mt-1">
              Geser samping otomatis • <strong class="text-[#89CFF0]">Klik kanan / kiri mouse & tahan untuk drag</strong> • Klik foto untuk lihat bukti testimoni penuh
            </p>
          </div>

          <!-- Controls: Manual Navigation & Auto-scroll Toggle -->
          <div class="flex items-center gap-2">
            <button @click="scrollManual(-350)" class="px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-xs text-white font-bold transition flex items-center gap-1 shadow" title="Geser ke Kiri">
              ◀ Geser
            </button>
            <button @click="toggleAutoScroll"
                    class="px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow"
                    :class="isAutoScrolling ? 'bg-pink-500/20 text-[#FF85A1] border border-pink-500/40' : 'bg-white/10 text-gray-300'">
              <span>{{ isAutoScrolling ? '⏸ Jeda Auto' : '▶ Putar Auto' }}</span>
            </button>
            <button @click="scrollManual(350)" class="px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-xs text-white font-bold transition flex items-center gap-1 shadow" title="Geser ke Kanan">
              Geser ▶
            </button>
          </div>
        </div>
      </div>

      <!-- 35mm Roll Film Outer Wrapper -->
      <div class="relative py-6 bg-[#04080e] border-y border-white/10 shadow-2xl">
        <!-- Top Sprocket Holes -->
        <div class="flex gap-4 px-4 mb-3 overflow-hidden opacity-60 pointer-events-none">
          <div v-for="n in 80" :key="'spt-'+n" class="w-3.5 h-2.5 rounded-sm bg-white/15 flex-shrink-0"></div>
        </div>

        <!-- Scrollable Film Strip Container with Drag Listeners -->
        <div ref="filmViewportRef"
             class="overflow-x-auto pb-4 px-4 no-sb cursor-grab active:cursor-grabbing select-none"
             style="scrollbar-width:none; -webkit-overflow-scrolling:touch;"
             @mousedown="handleMouseDown"
             @mousemove="handleMouseMove"
             @mouseup="handleMouseUp"
             @mouseleave="handleMouseLeave"
             @contextmenu="handleContextMenu"
             @touchstart="handleTouchStart"
             @touchmove="handleTouchMove"
             @touchend="handleTouchEnd"
             @mouseenter="isHovering = true"
             @mouseleave.passive="isHovering = false">
          
          <div class="flex gap-4 w-max">
            <!-- Render Testimonial Frames (Duplicated for Seamless Infinite Loop) -->
            <div v-for="(testi, i) in duplicatedTestiList" :key="'film-'+i"
                 @click="handleFrameClick(testi, i % allTestiList.length)"
                 class="f-frame group flex-shrink-0 relative overflow-hidden rounded-xl border-2 border-white/10 hover:border-[#FF85A1] transition-all duration-300 shadow-xl bg-[#0b1929]"
                 style="width: 270px; height: 185px;">
              
              <!-- Screenshot Proof Image -->
              <img :src="testi.img" :alt="testi.name" loading="lazy"
                   class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105 filter brightness-95 group-hover:brightness-105 pointer-events-none">

              <!-- Film Negative Frame Header & Number -->
              <div class="absolute top-2 left-2 right-2 flex items-center justify-between text-[9px] font-mono font-bold tracking-wider pointer-events-none">
                <span class="px-1.5 py-0.5 rounded bg-black/70 text-[#89CFF0] backdrop-blur-sm">
                  CARAT-400
                </span>
                <span class="px-1.5 py-0.5 rounded bg-black/70 text-[#FF85A1] backdrop-blur-sm">
                  #{{ String((i % allTestiList.length) + 1).padStart(2, '0') }}
                </span>
              </div>

              <!-- Bottom Overlay Caption with 5 Stars & Customer Quote -->
              <div class="absolute inset-x-0 bottom-0 px-3 pt-6 pb-2.5 text-center pointer-events-none"
                   style="background: linear-gradient(to top, rgba(6,13,23,0.95) 0%, rgba(6,13,23,0.8) 60%, transparent 100%);">
                <div class="text-[10px] text-yellow-300 font-bold mb-0.5">★★★★★</div>
                <p class="text-[11px] font-semibold text-white leading-tight line-clamp-1">
                  "{{ testi.quote }}"
                </p>
                <p class="text-[9px] font-mono text-[#89CFF0] mt-0.5 tracking-wider truncate">
                  — {{ testi.name }} · {{ testi.city }}
                </p>
              </div>

              <!-- Click hint indicator on hover -->
              <div class="absolute inset-0 bg-[#89CFF0]/10 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center pointer-events-none">
                <span class="px-3 py-1 rounded-xl bg-black/80 text-white text-[10px] font-bold tracking-wider border border-white/20 shadow-lg">
                  🔍 KLIK UNTUK BUKTI
                </span>
              </div>
            </div>
          </div>
        </div>

        <!-- Bottom Sprocket Holes -->
        <div class="flex gap-4 px-4 mt-3 overflow-hidden opacity-60 pointer-events-none">
          <div v-for="n in 80" :key="'spb-'+n" class="w-3.5 h-2.5 rounded-sm bg-white/15 flex-shrink-0"></div>
        </div>
      </div>
      
      <!-- Interactive drag instruction pill -->
      <div class="text-center mt-3">
        <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/5 border border-white/10 text-[11px] text-gray-400 font-mono">
          <span>🖱️ Tahan & geser mouse kanan / kiri untuk drag</span>
          <span>•</span>
          <span>🔍 Klik frame untuk bukti testimoni lengkap</span>
        </span>
      </div>
    </section>

    <!-- ═══ INTERACTIVE FAQ ACCORDION ═══ -->
    <section id="faq" class="py-16">
      <div class="gl max-w-4xl mx-auto mb-10"></div>
      <div class="max-w-3xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-10">
          <p class="text-xs font-bold tracking-[.18em] uppercase mb-2 text-[#89CFF0]">Pertanyaan Populer</p>
          <h2 class="font-display text-2xl sm:text-3xl font-bold uppercase tracking-tight text-white">FAQ Pelanggan</h2>
        </div>
        <div class="space-y-3">
          <div v-for="(faq, fIdx) in faqs" :key="fIdx"
               class="p-4 rounded-2xl bg-[#0b1929]/80 border border-white/10 transition-colors">
            <button @click="toggleFaq(fIdx)" class="w-full flex items-center justify-between text-left text-sm font-semibold text-white">
              <span>{{ faq.q }}</span>
              <span class="text-xs text-[#89CFF0] font-mono ml-2">{{ activeFaq === fIdx ? '▲' : '▼' }}</span>
            </button>
            <div v-if="activeFaq === fIdx" class="mt-2.5 pt-2.5 border-t border-white/5 text-xs text-gray-300 leading-relaxed animate-fadeIn">
              {{ faq.a }}
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ═══ GATE / CONTACT ═══ -->
    <section id="gate" class="py-16">
      <div class="gl max-w-4xl mx-auto mb-10"></div>
      <div class="max-w-3xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-10">
          <p class="text-xs font-bold tracking-[.18em] uppercase mb-2" style="color:var(--bl);">Gate</p>
          <h2 class="font-display text-2xl sm:text-3xl font-bold uppercase tracking-tight">Hubungi Kami</h2>
        </div>
        <div class="space-y-4">
          <a v-for="(gate, i) in gates" :key="i" :href="gate.url" target="_blank" rel="noopener"
            class="flex items-center gap-4 p-4 rounded-2xl transition-all hover:scale-[1.02]"
            style="background:var(--nv);border:1px solid rgba(255,255,255,.06);">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center text-xs font-bold" style="background:rgba(137,207,240,.12);color:var(--bl);">
              {{ gate.code }}
            </div>
            <div class="flex-1">
              <p class="text-[10px] font-bold tracking-widest uppercase" style="color:var(--ow);opacity:.5;">{{ gate.label }}</p>
              <p class="text-sm font-semibold">{{ gate.value }}</p>
            </div>
            <span style="color:var(--ow);opacity:.3;">→</span>
          </a>
        </div>
      </div>
    </section>

    <!-- ═══ INTERACTIVE PRODUCT QUICK VIEW MODAL ═══ -->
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

    <!-- ═══ INTERACTIVE BUKTI TESTIMONI LIGHTBOX MODAL ═══ -->
    <div v-if="activeTestiModal !== null"
         class="fixed inset-0 z-50 bg-black/92 backdrop-blur-lg flex items-center justify-center p-3 sm:p-6"
         @click.self="closeTestiModal">
      <div class="glass-dark rounded-3xl p-5 sm:p-7 w-full max-w-2xl shadow-2xl border border-white/20 animate-fadeIn relative flex flex-col max-h-[92vh]">
        <!-- Modal Top Bar -->
        <div class="flex items-center justify-between pb-3 border-b border-white/10">
          <div class="flex items-center gap-2">
            <span class="text-xs font-mono font-bold px-2.5 py-1 rounded-full bg-pink-500/20 text-[#FF85A1] border border-pink-500/30">
              BUKTI TESTIMONI #{{ String(activeTestiIndex + 1).padStart(2, '0') }} / {{ allTestiList.length }}
            </span>
            <span class="text-xs text-yellow-300 font-bold">★★★★★</span>
          </div>
          <div class="flex items-center gap-2">
            <button @click="isZoomed = !isZoomed"
                    class="px-2.5 py-1 rounded-xl bg-white/10 hover:bg-white/20 text-xs text-gray-300 hover:text-white transition"
                    :title="isZoomed ? 'Perkecil' : 'Perbesar'">
              {{ isZoomed ? '🔍 Perkecil' : '🔍 Zoom' }}
            </button>
            <button @click="closeTestiModal" class="p-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-xs text-gray-400 hover:text-white transition">
              ✕
            </button>
          </div>
        </div>

        <!-- Screenshot Proof Viewport -->
        <div class="my-4 rounded-2xl overflow-hidden bg-black/70 border border-white/10 flex items-center justify-center relative flex-1 min-h-[300px] max-h-[480px]"
             :class="isZoomed ? 'overflow-auto cursor-zoom-out' : 'cursor-zoom-in'"
             @click="isZoomed = !isZoomed">
          <img :src="currentTesti?.img" :alt="currentTesti?.name"
               class="object-contain transition-transform duration-200"
               :class="isZoomed ? 'scale-150 max-w-none' : 'max-h-[460px] max-w-full'">
        </div>

        <!-- Customer Review Text & Navigation Footer -->
        <div class="p-4 rounded-2xl bg-[#060d17]/90 border border-white/10 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
          <div>
            <p class="text-sm font-semibold text-white leading-snug">"{{ currentTesti?.quote }}"</p>
            <p class="text-xs font-mono text-[#89CFF0] mt-1">
              — {{ currentTesti?.name }} · {{ currentTesti?.city }} <span class="text-gray-400 font-sans">(Verified Carat Customer 💎)</span>
            </p>
          </div>
          <div class="flex items-center gap-2 flex-shrink-0 self-end sm:self-center">
            <button @click="prevTesti" class="px-3.5 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-xs text-white font-bold transition">
              ◀ Prev
            </button>
            <button @click="nextTesti" class="px-3.5 py-1.5 rounded-xl bg-gradient-to-r from-[#89CFF0] to-[#FF85A1] text-[#060d17] text-xs font-bold transition hover:scale-105">
              Next ▶
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- ═══ COMMISSION PORTO LIGHTBOX MODAL ═══ -->
    <div v-if="lightboxItem" class="fixed inset-0 z-50 bg-black/90 backdrop-blur-md flex items-center justify-center p-4" @click.self="lightboxItem = null">
      <div class="glass-dark rounded-3xl p-5 sm:p-6 w-full max-w-lg shadow-2xl border border-white/20 animate-fadeIn text-center relative">
        <button @click="lightboxItem = null" class="absolute top-4 right-4 text-gray-400 hover:text-white p-2">✕</button>
        <div class="rounded-2xl overflow-hidden aspect-square border border-white/10 mb-4 bg-black">
          <img :src="lightboxItem.img" :alt="lightboxItem.name" class="w-full h-full object-contain">
        </div>
        <p class="text-[10px] font-bold uppercase tracking-widest text-[#89CFF0]">{{ lightboxItem.group }} · {{ lightboxItem.subcat }}</p>
        <h3 class="text-base font-bold text-white mt-0.5">{{ lightboxItem.name }}</h3>
        <div class="mt-4 pt-3 border-t border-white/10 flex items-center justify-center gap-3">
          <Link :href="route('commission.index')" class="px-6 py-2 rounded-xl text-xs font-bold bg-gradient-to-r from-[#89CFF0] to-[#FF85A1] text-[#060d17]">
            Pesan Custom Serupa 🎨
          </Link>
        </div>
      </div>
    </div>
  </CustomerLayout>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import CustomerLayout from '@/Layouts/CustomerLayout.vue';
import ProductCard from '@/Components/ProductCard.vue';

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
const sortBy = ref('default');
const activePorto = ref('CHIBI');
const activeFaq = ref(0);

// Quick View State
const quickViewProduct = ref(null);
const modalQty = ref(1);

// Lightbox for Porto
const lightboxItem = ref(null);

// ═══ TESTI QUOTES DATA (32 REAL ITEMS MATCHING TEMPLATE) ═══
const TESTI_QUOTES = [
  { quote: 'Packing rapi banget, fast respond!', name: 'Dinda', city: 'Jakarta' },
  { quote: 'Barang ori, sesuai foto. Worth it!', name: 'Sari', city: 'Bandung' },
  { quote: 'Detail chibi gokil, jago banget!', name: 'Rina', city: 'Surabaya' },
  { quote: 'Dikirim cepet, packing aman. Recommended!', name: 'Ayu', city: 'Yogyakarta' },
  { quote: 'Lanyard lucu parah, temen pada nanya', name: 'Tania', city: 'Semarang' },
  { quote: 'Carabiner premium, nggak gampang rusak', name: 'Rizki', city: 'Bekasi' },
  { quote: 'Bonus poster freebies, terharu 🤍', name: 'Maya', city: 'Depok' },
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

// ═══ ROLL FILM AUTO-SCROLL & DRAG MECHANICS ═══
const filmViewportRef = ref(null);
const isAutoScrolling = ref(true);
const isHovering = ref(false);
const autoScrollSpeed = 1.0;
let animationFrameId = null;

// Dragging State (Supports Left Click & Right Click Drag)
const isDragging = ref(false);
let startX = 0;
let startScrollLeft = 0;
let dragDistance = 0;

const startAutoScroll = () => {
  const step = () => {
    if (filmViewportRef.value && isAutoScrolling.value && !isHovering.value && !isDragging.value) {
      filmViewportRef.value.scrollLeft += autoScrollSpeed;
      // When reaching half width, seamlessly loop back
      if (filmViewportRef.value.scrollLeft >= filmViewportRef.value.scrollWidth / 2) {
        filmViewportRef.value.scrollLeft = 0;
      }
    }
    animationFrameId = requestAnimationFrame(step);
  };
  animationFrameId = requestAnimationFrame(step);
};

const toggleAutoScroll = () => {
  isAutoScrolling.value = !isAutoScrolling.value;
};

const scrollManual = (delta) => {
  if (filmViewportRef.value) {
    filmViewportRef.value.scrollBy({ left: delta, behavior: 'smooth' });
  }
};

// Mouse Drag Events (Supports Left Click button 0 & Right Click button 2)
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
  // Prevent context menu to allow smooth right-click drag!
  e.preventDefault();
};

const handleGlobalContextMenu = (e) => {
  if (wasRightClickDrag || isDragging.value || dragDistance > 8) {
    e.preventDefault();
  }
};

// Touch Events for Mobile Drag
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

// ═══ TESTI PROOF LIGHTBOX MODAL ═══
const activeTestiModal = ref(null);
const activeTestiIndex = ref(0);
const isZoomed = ref(false);

const currentTesti = computed(() => {
  return allTestiList.value[activeTestiIndex.value] || null;
});

const handleFrameClick = (testi, index) => {
  // Only trigger modal open if the user wasn't dragging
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
  activeTestiIndex.value = (activeTestiIndex.value - 1 + allTestiList.value.length) % allTestiList.value.length;
  isZoomed.value = false;
};

const handleKeyDown = (e) => {
  if (activeTestiModal.value !== null) {
    if (e.key === 'ArrowRight') nextTesti();
    else if (e.key === 'ArrowLeft') prevTesti();
    else if (e.key === 'Escape') closeTestiModal();
  }
};

// ═══ OTHER UTILS ═══
const studioPillars = [
  { icon: '💎', title: 'Laser-Cut Acrylic', desc: 'Akrilik bening 4mm double-side tahan gores dengan finishing halus.', bg: 'rgba(137,207,240,.15)' },
  { icon: '🎨', title: 'Ultra HD Japanese UV', desc: 'Warna cetak tajam, anti luntur, dan dilapisi pelindung glitter/hologram.', bg: 'rgba(255,133,161,.15)' },
  { icon: '📦', title: '3-Layer Bubble Wrap', desc: 'Kemasan ekstra aman dengan box eksklusif dan bonus photocard freebies.', bg: 'rgba(137,207,240,.15)' },
  { icon: '✨', title: 'Custom Fan Art', desc: 'Bisa custom desain idol apa saja: Chibi cute atau Normal full detail.', bg: 'rgba(255,133,161,.15)' },
];

const faqs = [
  { q: 'Bagaimana cara memesan Custom Commission?', a: 'Klik menu "Custom Commission", pilih tipe (Chibi / Normal), masukkan jumlah figur, unggah referensi foto idolamu, dan kirim pesanan. Kami akan menghubungimu via WhatsApp untuk konfirmasi sketsa!' },
  { q: 'Berapa lama proses pembuatan merch custom?', a: 'Proses sketsa memakan waktu 2-4 hari kerja. Setelah kamu menyetujui preview, produksi akrilik dan packing membutuhkan 3-5 hari sebelum dikirimkan.' },
  { q: 'Apakah pengiriman mendukung seluruh Indonesia?', a: 'Ya! Kami bekerja sama dengan JNE, J&T, SiCepat, AnterAja, dan POS Indonesia dengan jangkauan 34 provinsi serta estimasi tiba 1-4 hari.' },
  { q: 'Apakah menerima pembayaran COD dan E-Wallet?', a: 'Tentu saja! Kami menerima COD (Bayar di Tempat), QRIS (GoPay, OVO, ShopeePay, DANA), dan Virtual Account semua bank nasional.' },
  { q: 'Bagaimana jika pesanan saya rusak saat sampai?', a: 'Kami memberikan garansi penggantian 100% jika produk cacat atau rusak selama kamu menyertakan video unboxing saat paket tiba.' },
];

const toggleFaq = (idx) => {
  activeFaq.value = activeFaq.value === idx ? null : idx;
};

const copyVoucher = (code) => {
  navigator.clipboard.writeText(code);
  window.dispatchEvent(new CustomEvent('napiripu-toast', {
    detail: { message: `✨ Kode voucher ${code} berhasil disalin! Diskon 15% aktif saat checkout.`, type: 'success' }
  }));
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

const openLightbox = (item) => {
  lightboxItem.value = item;
};

const formatPrice = (n) => 'Rp ' + Number(n).toLocaleString('id-ID');

const getProductImage = (product) => {
  if (product?.images) {
    const imgs = typeof product.images === 'string' ? JSON.parse(product.images) : product.images;
    if (imgs && imgs.length > 0) return '/' + imgs[0];
  }
  return '/images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Birthday Edition/id-11134207-81ztg-mfc49bp9soi171@resize_w900_nl.webp';
};

const filteredProducts = computed(() => {
  let list = [...(props.allProducts || [])];
  if (activeCat.value !== 'Semua') {
    list = list.filter(p => p.category?.name === activeCat.value);
  }
  if (sortBy.value === 'low') list.sort((a, b) => (a.sale_price || a.price) - (b.sale_price || b.price));
  else if (sortBy.value === 'high') list.sort((a, b) => (b.sale_price || b.price) - (a.sale_price || a.price));
  else if (sortBy.value === 'rate') list.sort((a, b) => b.rating_avg - a.rating_avg);
  return list;
});

const currentPorto = computed(() => {
  return props.commissionPorto?.[activePorto.value] || [];
});

const countdown = ref({ days: 0, hours: 0, minutes: 0, seconds: 0 });
const countdownLabel = ref('');
let countdownInterval = null;

const countdownUnits = computed(() => [
  { value: String(countdown.value.days).padStart(2, '0'), label: 'HARI' },
  { value: String(countdown.value.hours).padStart(2, '0'), label: 'JAM' },
  { value: String(countdown.value.minutes).padStart(2, '0'), label: 'MENIT' },
  { value: String(countdown.value.seconds).padStart(2, '0'), label: 'DETIK' },
]);

onMounted(() => {
  startAutoScroll();

  window.addEventListener('mousemove', handleMouseMove);
  window.addEventListener('mouseup', handleMouseUp);
  window.addEventListener('contextmenu', handleGlobalContextMenu);
  window.addEventListener('keydown', handleKeyDown);

  if (props.dropDate) {
    const tgt = new Date(props.dropDate).getTime();
    countdownLabel.value = new Date(props.dropDate).toLocaleString('id-ID', {
      dateStyle: 'full', timeStyle: 'short', timeZone: 'Asia/Seoul'
    }) + ' KST';

    const updateCD = () => {
      let d = Math.max(0, tgt - Date.now());
      const dd = Math.floor(d / 864e5); d %= 864e5;
      const hh = Math.floor(d / 36e5); d %= 36e5;
      const mm = Math.floor(d / 6e4); d %= 6e4;
      const ss = Math.floor(d / 1e3);
      countdown.value = { days: dd, hours: hh, minutes: mm, seconds: ss };
    };
    updateCD();
    countdownInterval = setInterval(updateCD, 1000);
  }
});

onUnmounted(() => {
  if (animationFrameId) cancelAnimationFrame(animationFrameId);
  if (countdownInterval) clearInterval(countdownInterval);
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
