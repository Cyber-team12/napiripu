<template>
  <CustomerLayout>
    <Head title="Custom Commission" />

    <section class="py-10 px-4">
      <div class="max-w-6xl mx-auto">
        <div
          class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10 pb-8 border-b border-white/10"
        >
          <div class="max-w-2xl">
            <div
              class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-mono font-bold tracking-wider uppercase mb-3 border border-[#89CFF0]/30 bg-[#89CFF0]/10 text-[#89CFF0]"
            >
              <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
              Open Commission · Local &amp; International
            </div>
            <h1 class="text-3xl md:text-4xl font-bold font-display text-white tracking-tight">
              Custom K-Pop Commission
            </h1>
            <p class="text-gray-300 mt-2.5 text-sm sm:text-base leading-relaxed max-w-prose">
              Pesan ilustrasi Chibi atau Normal sesuai art style NAPIRIPU untuk fanart, keychain, carabiner, cahol, freebies konser, maupun kebutuhan desain kustom lainnya.
            </p>
          </div>

          <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <button
              type="button"
              @click="activeMainTab = 'order'"
              class="px-4 py-2.5 rounded-lg text-xs font-bold tracking-wider uppercase border transition-colors duration-150"
              :class="activeMainTab === 'order'
                ? 'bg-[#89CFF0] text-[#060d17] keep-dark-text border-transparent'
                : 'bg-white/5 text-gray-300 border-white/15 hover:bg-white/10'"
            >
              Pricelist &amp; Form Order
            </button>
            <button
              v-if="user"
              type="button"
              @click="activeMainTab = 'history'"
              class="px-4 py-2.5 rounded-lg text-xs font-bold tracking-wider uppercase border transition-colors duration-150 inline-flex items-center gap-2"
              :class="activeMainTab === 'history'
                ? 'bg-[#FF85A1] text-[#060d17] keep-dark-text border-transparent'
                : 'bg-white/5 text-gray-300 border-white/15 hover:bg-white/10'"
            >
              <span>Riwayat Pengajuan</span>
              <span class="px-1.5 py-0.5 rounded bg-black/20 font-mono tabular-nums text-[11px]">
                {{ myCommissions.length }}
              </span>
            </button>
          </div>
        </div>

        <div
          v-if="$page.props.flash?.success"
          role="status"
          class="mb-6 rounded-xl border border-emerald-500/40 bg-emerald-500/10 px-4 py-3.5 text-sm text-emerald-400 flex items-start gap-3"
        >
          <svg
            aria-hidden="true"
            class="w-5 h-5 shrink-0 mt-0.5"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"
            />
          </svg>
          <div>
            <p class="font-semibold">{{ $page.props.flash.success }}</p>
            <p class="text-xs opacity-85 mt-0.5">Tim Admin akan meninjau spesifikasi dan gambar referensimu sebelum konfirmasi pengerjaan &amp; pembayaran.</p>
          </div>
        </div>
        <div
          v-if="$page.props.flash?.error"
          role="alert"
          class="mb-6 rounded-xl border border-red-500/40 bg-red-500/10 px-4 py-3.5 text-sm text-red-300 flex items-start gap-3"
        >
          <svg
            aria-hidden="true"
            class="w-5 h-5 shrink-0 mt-0.5"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"
            />
          </svg>
          <span>{{ $page.props.flash.error }}</span>
        </div>

        <div v-show="activeMainTab === 'order'" class="space-y-14">

          <section id="pricelist" aria-labelledby="pricelistHeading">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
              <div>
                <p class="text-xs font-mono font-bold uppercase tracking-widest text-[#89CFF0] mb-1">Official Price Guide</p>
                <h2 id="pricelistHeading" class="text-2xl font-bold font-display text-white">Daftar Harga &amp; Ketentuan</h2>
              </div>
              <div class="flex flex-wrap gap-2">
                <button
                  type="button"
                  @click="posterModal = { title: 'Poster Pricelist Resmi NAPIRIPU', img: '/images/Commission-Porto/Pricelist.jpeg' }"
                  class="px-3.5 py-2 rounded-lg text-xs font-semibold border border-white/15 bg-white/5 hover:bg-white/10 text-gray-200 transition-colors duration-150 inline-flex items-center gap-1.5"
                >
                  <svg
                    aria-hidden="true"
                    class="w-4 h-4 text-[#89CFF0]"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewBox="0 0 24 24"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"
                    />
                  </svg>
                  Lihat Poster Pricelist
                </button>
                <button
                  type="button"
                  @click="posterModal = { title: 'Terms & Condition Resmi NAPIRIPU', img: '/images/Commission-Porto/Terms & Condition.jpeg' }"
                  class="px-3.5 py-2 rounded-lg text-xs font-semibold border border-white/15 bg-white/5 hover:bg-white/10 text-gray-200 transition-colors duration-150 inline-flex items-center gap-1.5"
                >
                  <svg
                    aria-hidden="true"
                    class="w-4 h-4 text-[#FF85A1]"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewBox="0 0 24 24"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z"
                    />
                  </svg>
                  Lihat Poster T&amp;C
                </button>
              </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
              <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="glass rounded-xl p-5 border border-white/10">
                  <div class="flex items-center justify-between mb-4 pb-3 border-b border-white/10">
                    <div>
                      <span class="text-[11px] font-mono font-bold uppercase tracking-wider text-[#89CFF0]">Paket 01</span>
                      <h3 class="text-lg font-bold text-white mt-0.5">Chibi Style</h3>
                    </div>
                    <span
                      class="px-2.5 py-1 rounded-md text-xs font-mono font-semibold bg-[#89CFF0]/15 text-[#89CFF0]">Cute</span>
                  </div>
                  <div class="space-y-2">
                    <button
                      v-for="tier in pricelist.chibi"
                      :key="'chibi-' + tier.key"
                      type="button"
                      @click="quickSelectTier('chibi', tier.key)"
                      class="w-full text-left flex items-center justify-between gap-3 px-3 py-2.5 rounded-lg border transition-colors duration-150"
                      :class="form.type === 'chibi' && form.style === tier.key
                        ? 'border-[#89CFF0] bg-[#89CFF0]/15'
                        : 'border-white/10 bg-white/5 hover:border-[#89CFF0]/50'"
                    >
                      <div>
                        <span class="text-sm font-semibold text-white block">{{ tier.label }}</span>
                        <span class="text-xs text-gray-400">{{ tier.desc }}</span>
                      </div>
                      <span class="font-mono tabular-nums text-sm font-bold text-[#89CFF0] shrink-0">
                        Rp {{ formatPrice(tier.price) }}
                      </span>
                    </button>
                  </div>
                </div>

                <div class="glass rounded-xl p-5 border border-white/10">
                  <div class="flex items-center justify-between mb-4 pb-3 border-b border-white/10">
                    <div>
                      <span class="text-[11px] font-mono font-bold uppercase tracking-wider text-[#FF85A1]">Paket 02</span>
                      <h3 class="text-lg font-bold text-white mt-0.5">Normal Style</h3>
                    </div>
                    <span
                      class="px-2.5 py-1 rounded-md text-xs font-mono font-semibold bg-[#FF85A1]/15 text-[#FF85A1]">Detailed</span>
                  </div>
                  <div class="space-y-2">
                    <button
                      v-for="tier in pricelist.normal"
                      :key="'normal-' + tier.key"
                      type="button"
                      @click="quickSelectTier('normal', tier.key)"
                      class="w-full text-left flex items-center justify-between gap-3 px-3 py-2.5 rounded-lg border transition-colors duration-150"
                      :class="form.type === 'normal' && form.style === tier.key
                        ? 'border-[#FF85A1] bg-[#FF85A1]/15'
                        : 'border-white/10 bg-white/5 hover:border-[#FF85A1]/50'"
                    >
                      <div>
                        <span class="text-sm font-semibold text-white block">{{ tier.label }}</span>
                        <span class="text-xs text-gray-400">{{ tier.desc }}</span>
                      </div>
                      <span class="font-mono tabular-nums text-sm font-bold text-[#FF85A1] shrink-0">
                        Rp {{ formatPrice(tier.price) }}
                      </span>
                    </button>
                  </div>
                </div>

                <p class="sm:col-span-2 text-xs text-gray-400">
                  *Klik salah satu paket di atas untuk langsung mengisi form di bawah. Tarif berlaku per karakter untuk Personal Use (belum termasuk aksesori/background detail &amp; In Rush).
                </p>
              </div>

              <div class="lg:col-span-5 glass rounded-xl p-5 border border-white/10 space-y-4">
                <div class="flex items-center justify-between">
                  <h3 class="text-base font-bold text-white">Ketentuan &amp; Batasan (DO / DON'T)</h3>
                  <span class="text-xs font-mono text-gray-400">7–10 Hari Kerja</span>
                </div>

                <div class="grid grid-cols-2 gap-3 text-xs">
                  <div class="rounded-lg border border-emerald-500/25 bg-emerald-500/10 p-3">
                    <p class="font-bold uppercase tracking-wider text-emerald-400 mb-2">Melayani (DO)</p>
                    <ul class="space-y-1 text-gray-200">
                      <li v-for="item in terms.do_list" :key="item" class="flex items-start gap-1.5">
                        <span aria-hidden="true" class="text-emerald-400 font-bold">+</span>
                        <span>{{ item }}</span>
                      </li>
                    </ul>
                  </div>
                  <div class="rounded-lg border border-red-500/25 bg-red-500/10 p-3">
                    <p class="font-bold uppercase tracking-wider text-red-400 mb-2">Menolak (DON'T)</p>
                    <ul class="space-y-1 text-gray-200">
                      <li v-for="item in terms.dont_list" :key="item" class="flex items-start gap-1.5">
                        <span aria-hidden="true" class="text-red-400 font-bold">-</span>
                        <span>{{ item }}</span>
                      </li>
                    </ul>
                  </div>
                </div>

                <ul class="space-y-1.5 text-xs text-gray-300 border-t border-white/10 pt-3">
                  <li><strong class="text-white">Revisi:</strong> Maksimal {{ terms.max_revisions }}x revisi minor (lebih dari itu dikenakan biaya tambahan).</li>
                  <li><strong class="text-white">In Rush:</strong> Pengerjaan prioritas mulai dari +50% total biaya.</li>
                  <li><strong class="text-white">File Akhir:</strong> {{ terms.file_formats }}.</li>
                  <li><strong class="text-white">Perlindungan Karya:</strong> Dilarang keras memakai, melatih, atau memproses hasil maupun referensi dengan AI.</li>
                </ul>
              </div>
            </div>
          </section>

          <section id="portfolio" aria-labelledby="portfolioHeading">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
              <div>
                <p class="text-xs font-mono font-bold uppercase tracking-widest text-[#FF85A1] mb-1">Portofolio Karya</p>
                <h2 id="portfolioHeading" class="text-2xl font-bold font-display text-white">Contoh Hasil Commission</h2>
              </div>
              <div class="flex gap-2">
                <button
                  v-for="j in portoJenis"
                  :key="j"
                  type="button"
                  @click="activePorto = j"
                  class="px-4 py-2 rounded-lg text-xs font-bold tracking-wider uppercase border transition-colors duration-150"
                  :class="j === activePorto
                    ? 'bg-[#89CFF0] text-[#060d17] keep-dark-text border-transparent'
                    : 'bg-white/5 text-gray-300 border-white/15 hover:bg-white/10'"
                >
                  {{ j }}
                </button>
              </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3">
              <button
                v-for="(item, idx) in filteredPorto"
                :key="idx"
                type="button"
                :aria-label="'Lihat detail karya ' + item.name"
                class="group relative aspect-square w-full text-left rounded-lg overflow-hidden border border-white/10 hover:border-[#FF85A1]/60 transition-colors duration-150"
                @click="openLightbox(item)"
              >
                <img
                  :src="'/' + item.img"
                  :alt="item.name"
                  class="w-full h-full object-cover"
                  loading="lazy"
                />
                <div
                  class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/20 to-transparent opacity-0 group-hover:opacity-100 group-focus-visible:opacity-100 transition-opacity duration-150 flex items-end p-3"
                >
                  <div class="min-w-0">
                    <p class="text-white keep-white text-xs font-semibold truncate">{{ item.name }}</p>
                    <p class="text-[11px] font-medium truncate" style="color:#FF85A1;">{{ item.group }} · {{ item.subcat }}</p>
                  </div>
                </div>
              </button>
            </div>
          </section>

          <section id="commission-form" aria-labelledby="commissionFormHeading" class="pt-4">
            <div class="mb-6">
              <p class="text-xs font-mono font-bold uppercase tracking-widest text-[#89CFF0] mb-1">Formulir Pengajuan</p>
              <h2 id="commissionFormHeading" class="text-2xl font-bold font-display text-white">Form Pemesanan Commission</h2>
              <p class="text-sm text-gray-400 mt-1 max-w-prose">
                Lengkapi detail spesifikasi ilustrasi dan unggah referensi gambar. Admin akan meninjau pengajuanmu sebelum penagihan dilakukan.
              </p>
            </div>

            <div v-if="user" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
              <form
                id="commissionOrderForm"
                @submit.prevent="submitCommission"
                class="lg:col-span-7 glass rounded-xl p-6 sm:p-7 space-y-6 border border-white/10"
              >

                <!-- Art style and framing -->
                <fieldset class="space-y-4">
                  <legend class="text-sm font-bold uppercase tracking-wider text-white mb-2">1. Pilih Gaya &amp; Paket Framing</legend>

                  <div>
                    <span class="text-xs text-gray-400 block mb-2">Gaya Ilustrasi *</span>
                    <div class="grid grid-cols-2 gap-3">
                      <label
                        class="flex items-start gap-3 p-3.5 rounded-lg border cursor-pointer transition-colors duration-150"
                        :class="form.type === 'chibi'
                          ? 'border-[#89CFF0] bg-[#89CFF0]/15'
                          : 'border-white/15 bg-white/5 hover:border-white/30'"
                      >
                        <input
                          type="radio"
                          v-model="form.type"
                          value="chibi"
                          class="mt-0.5 accent-[#89CFF0]"
                        />
                        <div>
                          <span class="text-sm font-bold text-white block">Chibi Style</span>
                          <span class="text-xs text-gray-400">Proporsi mungil &amp; menggemaskan</span>
                        </div>
                      </label>
                      <label
                        class="flex items-start gap-3 p-3.5 rounded-lg border cursor-pointer transition-colors duration-150"
                        :class="form.type === 'normal'
                          ? 'border-[#FF85A1] bg-[#FF85A1]/15'
                          : 'border-white/15 bg-white/5 hover:border-white/30'"
                      >
                        <input
                          type="radio"
                          v-model="form.type"
                          value="normal"
                          class="mt-0.5 accent-[#FF85A1]"
                        />
                        <div>
                          <span class="text-sm font-bold text-white block">Normal Style</span>
                          <span class="text-xs text-gray-400">Proporsi penuh &amp; detail tinggi</span>
                        </div>
                      </label>
                    </div>
                  </div>

                  <div>
                    <span class="text-xs text-gray-400 block mb-2">Framing / Crop Ilustrasi *</span>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                      <label
                        v-for="tier in currentTypeTiers"
                        :key="tier.key"
                        class="flex flex-col justify-between p-3.5 rounded-lg border cursor-pointer transition-colors duration-150"
                        :class="form.style === tier.key
                          ? 'border-[#89CFF0] bg-[#89CFF0]/15'
                          : 'border-white/15 bg-white/5 hover:border-white/30'"
                      >
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                          <span class="text-sm font-bold text-white">{{ tier.label }}</span>
                          <input
                            type="radio"
                            v-model="form.style"
                            :value="tier.key"
                            class="accent-[#89CFF0]"
                          />
                        </div>
                        <span class="font-mono tabular-nums text-sm font-bold text-[#89CFF0]">Rp {{ formatPrice(tier.price) }}</span>
                        <span class="text-[11px] text-gray-400 mt-1">{{ tier.desc }}</span>
                      </label>
                    </div>
                    <p v-if="form.errors.style" class="text-xs text-red-400 mt-1.5">{{ form.errors.style }}</p>
                  </div>
                </fieldset>

                <!-- Service output and usage license -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-white/10">
                  <div>
                    <label
                      for="comm-service"
                      class="text-xs text-gray-300 font-medium mb-1.5 block">Kebutuhan / Output Merchandise *</label>
                    <select
                      id="comm-service"
                      v-model="form.service_type"
                      class="form-input"
                      :class="{ '!border-red-500': form.errors.service_type }"
                      :aria-invalid="Boolean(form.errors.service_type)"
                    >
                      <option v-for="srv in services" :key="srv.key" :value="srv.key">
                        {{ srv.label }}
                      </option>
                    </select>
                    <p class="text-[11px] text-gray-400 mt-1">{{ activeServiceHint }}</p>
                    <p v-if="form.errors.service_type" class="text-xs text-red-400 mt-1">
                      {{ form.errors.service_type }}
                    </p>
                  </div>

                  <div>
                    <label class="text-xs text-gray-300 font-medium mb-1.5 block">Lisensi Penggunaan *</label>
                    <div class="grid grid-cols-2 gap-2.5">
                      <label
                        class="flex items-center gap-2 px-3 py-2.5 rounded-lg border cursor-pointer text-xs font-semibold transition-colors duration-150"
                        :class="form.usage_type === 'personal'
                          ? 'border-[#89CFF0] bg-[#89CFF0]/15 text-white'
                          : 'border-white/15 bg-white/5 text-gray-300'"
                      >
                        <input
                          type="radio"
                          v-model="form.usage_type"
                          value="personal"
                          class="accent-[#89CFF0]"
                        />
                        <span>Personal Use</span>
                      </label>
                      <label
                        class="flex items-center gap-2 px-3 py-2.5 rounded-lg border cursor-pointer text-xs font-semibold transition-colors duration-150"
                        :class="form.usage_type === 'commercial'
                          ? 'border-[#FF85A1] bg-[#FF85A1]/15 text-white'
                          : 'border-white/15 bg-white/5 text-gray-300'"
                      >
                        <input
                          type="radio"
                          v-model="form.usage_type"
                          value="commercial"
                          class="accent-[#FF85A1]"
                        />
                        <span>Commercial Use</span>
                      </label>
                    </div>
                    <p class="text-[11px] text-gray-400 mt-1">
                      {{ form.usage_type === 'commercial' ? 'Harga komersial dikonfirmasi ulang oleh Admin via tinjauan.' : 'Sesuai tarif standar pada pricelist.' }}
                    </p>
                  </div>
                </div>

                <!-- Person count, background and add-ons -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-white/10">
                  <div>
                    <label
                      for="comm-count"
                      class="text-xs text-gray-300 font-medium mb-1.5 block">Jumlah Karakter (1–10) *</label>
                    <div class="flex items-center gap-2">
                      <button
                        type="button"
                        @click="form.person_count = Math.max(1, form.person_count - 1)"
                        aria-label="Kurangi jumlah karakter"
                        class="w-10 h-10 rounded-lg border border-white/15 bg-white/5 hover:bg-white/10 text-white font-bold transition-colors duration-150"
                      >
                        -
                      </button>
                      <input
                        id="comm-count"
                        v-model.number="form.person_count"
                        type="number"
                        min="1"
                        max="10"
                        class="form-input text-center font-mono tabular-nums flex-1"
                        :class="{ '!border-red-500': form.errors.person_count }"
                        :aria-invalid="Boolean(form.errors.person_count)"
                      />
                      <button
                        type="button"
                        @click="form.person_count = Math.min(10, form.person_count + 1)"
                        aria-label="Tambah jumlah karakter"
                        class="w-10 h-10 rounded-lg border border-white/15 bg-white/5 hover:bg-white/10 text-white font-bold transition-colors duration-150"
                      >
                        +
                      </button>
                    </div>
                    <p v-if="form.errors.person_count" class="text-xs text-red-400 mt-1">
                      {{ form.errors.person_count }}
                    </p>
                  </div>

                  <div>
                    <label for="comm-bg" class="text-xs text-gray-300 font-medium mb-1.5 block">Pilihan Background *</label>
                    <select
                      id="comm-bg"
                      v-model="form.background"
                      class="form-input"
                      :class="{ '!border-red-500': form.errors.background }"
                    >
                      <option v-for="bg in backgrounds" :key="bg.key" :value="bg.key">
                        {{ bg.label }} {{ bg.fee > 0 ? `(+Rp ${formatPrice(bg.fee)}+)`: '(Gratis)' }}
                      </option>
                    </select>
                    <p class="text-[11px] text-gray-400 mt-1">{{ activeBackgroundDesc }}</p>
                    <p v-if="form.errors.background" class="text-xs text-red-400 mt-1">{{ form.errors.background }}</p>
                  </div>

                  <label
                    class="flex items-start gap-3 p-3.5 rounded-lg border cursor-pointer transition-colors duration-150"
                    :class="form.add_accessories
                      ? 'border-[#89CFF0] bg-[#89CFF0]/15'
                      : 'border-white/15 bg-white/5 hover:border-white/30'"
                  >
                    <input
                      id="comm-acc"
                      type="checkbox"
                      v-model="form.add_accessories"
                      class="mt-0.5 accent-[#89CFF0]"
                    />
                    <div class="text-xs">
                      <span class="font-bold text-white block">Tambahan Aksesori / Properti (+Rp 5.000+)</span>
                      <span class="text-gray-400">Kacamata, lightstick, topi, boneka mini, atau item tambahan lain.</span>
                    </div>
                  </label>

                  <label
                    class="flex items-start gap-3 p-3.5 rounded-lg border cursor-pointer transition-colors duration-150"
                    :class="form.is_rush
                      ? 'border-[#FF85A1] bg-[#FF85A1]/15'
                      : 'border-white/15 bg-white/5 hover:border-white/30'"
                  >
                    <input
                      id="comm-rush"
                      type="checkbox"
                      v-model="form.is_rush"
                      class="mt-0.5 accent-[#FF85A1]"
                    />
                    <div class="text-xs">
                      <span class="font-bold text-white block">In Rush / Prioritas Cepat (+50%)</span>
                      <span class="text-gray-400">Mendahulukan antrean untuk deadline mendesak (fee mulai 50%).</span>
                    </div>
                  </label>
                </div>

                <!-- Contact, deadline and request detail -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-white/10">
                  <div>
                    <label for="comm-contact" class="text-xs text-gray-300 font-medium mb-1.5 block">
                      Kontak Pengiriman File (Email / WA / IG) *
                    </label>
                    <input
                      id="comm-contact"
                      v-model="form.delivery_contact"
                      type="text"
                      placeholder="cth: nama@email.com atau IG @username"
                      class="form-input"
                      :class="{ '!border-red-500': form.errors.delivery_contact }"
                      :aria-invalid="Boolean(form.errors.delivery_contact)"
                      required
                    />
                    <p class="text-[11px] text-gray-400 mt-1">Soft file JPEG/PNG dikirim via Google Drive atau Email.</p>
                    <p
                      v-if="form.errors.delivery_contact"
                      class="text-xs text-red-400 mt-1"
                    >
                      {{ form.errors.delivery_contact }}
                    </p>
                  </div>

                  <div>
                    <label for="comm-deadline" class="text-xs text-gray-300 font-medium mb-1.5 block">
                      Target Tanggal Selesai (Opsional)
                    </label>
                    <input
                      id="comm-deadline"
                      v-model="form.preferred_deadline"
                      type="date"
                      :min="todayDate"
                      class="form-input"
                      :class="{ '!border-red-500': form.errors.preferred_deadline }"
                    />
                    <p class="text-[11px] text-gray-400 mt-1">Estimasi standar 7–10 hari kerja sesuai antrean.</p>
                    <p
                      v-if="form.errors.preferred_deadline"
                      class="text-xs text-red-400 mt-1"
                    >
                      {{ form.errors.preferred_deadline }}
                    </p>
                  </div>

                  <div class="sm:col-span-2">
                    <label for="comm-desc" class="text-xs text-gray-300 font-medium mb-1.5 block">
                      Deskripsi Detail Request *
                    </label>
                    <textarea
                      id="comm-desc"
                      v-model="form.description"
                      rows="4"
                      class="form-input"
                      :class="{ '!border-red-500': form.errors.description }"
                      :aria-invalid="Boolean(form.errors.description)"
                      placeholder="Tuliskan nama bias/karakter, referensi pose, ekspresi wajah, warna dominan, outfit/era, aksesori, atau teks khusus yang diinginkan..."
                      required
                    ></textarea>
                    <div class="flex justify-between items-center mt-1">
                      <p v-if="form.errors.description" class="text-xs text-red-400">{{ form.errors.description }}</p>
                      <span v-else class="text-[11px] text-gray-400">Minimal 10 karakter agar detail ilustrasi akurat.</span>
                      <span class="text-[11px] font-mono tabular-nums text-gray-400">{{ form.description.length }}/2000</span>
                    </div>
                  </div>
                </div>

                <!-- Reference images drag and drop uploader -->
                <div class="pt-4 border-t border-white/10 space-y-3">
                  <div class="flex items-center justify-between gap-2">
                    <label for="comm-refs" class="text-xs text-gray-300 font-medium">
                      Gambar Referensi (Opsional, maks. 5 foto)
                    </label>
                    <span class="text-xs font-mono tabular-nums text-gray-400">{{ referencePreviews.length }}/5 dipilih</span>
                  </div>

                  <div
                    class="rounded-lg border border-dashed p-5 text-center transition-colors duration-150"
                    :class="isDragging
                      ? 'border-[#89CFF0] bg-[#89CFF0]/10'
                      : 'border-white/20 bg-white/5 hover:border-[#89CFF0]/50'"
                    @dragover.prevent="isDragging = true"
                    @dragleave.prevent="isDragging = false"
                    @drop.prevent="handleDropFiles"
                  >
                    <input
                      id="comm-refs"
                      ref="refInput"
                      type="file"
                      multiple
                      accept="image/jpeg,image/png,image/webp,image/gif"
                      @change="handleFileSelect"
                      class="sr-only"
                    />
                    <svg
                      aria-hidden="true"
                      class="w-8 h-8 mx-auto mb-2 text-[#89CFF0]"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="1.6"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"
                      />
                    </svg>
                    <p class="text-xs text-gray-300 mb-2">Seret &amp; lepas foto pose, outfit, atau palet warna di sini</p>
                    <button
                      type="button"
                      @click="$refs.refInput.click()"
                      class="px-4 py-1.5 rounded-md text-xs font-semibold border border-white/20 bg-white/10 hover:bg-white/15 text-white transition-colors duration-150"
                    >
                      Pilih File Gambar
                    </button>
                    <p class="text-[11px] text-gray-400 mt-2">Format: JPG, PNG, WebP, GIF · Maks. 5 MB per gambar</p>
                  </div>

                  <p v-if="uploadWarning" role="alert" class="text-xs text-amber-400">{{ uploadWarning }}</p>
                  <p v-if="form.errors.reference_images" class="text-xs text-red-400">
                    {{ form.errors.reference_images }}
                  </p>
                  <p v-if="referenceFileError" class="text-xs text-red-400">{{ referenceFileError }}</p>

                  <div
                    v-if="referencePreviews.length > 0"
                    class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3 pt-1"
                  >
                    <div
                      v-for="(item, index) in referencePreviews"
                      :key="item.id"
                      class="relative rounded-lg overflow-hidden border border-white/15 bg-black/30"
                    >
                      <img
                        :src="item.url"
                        :alt="'Pratinjau referensi ' + item.name"
                        class="w-full aspect-square object-cover"
                      />
                      <button
                        type="button"
                        @click="removeReferenceFile(index)"
                        :aria-label="'Hapus gambar referensi ' + item.name"
                        class="absolute top-1.5 right-1.5 w-6 h-6 rounded-md bg-black/75 text-white keep-white hover:bg-red-600 flex items-center justify-center transition-colors duration-150"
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
                      <div class="px-2 py-1 text-[10px] text-gray-300 truncate bg-black/60 keep-white">
                        {{ item.name }}
                      </div>
                    </div>
                  </div>

                  <div
                    class="rounded-lg border border-[#89CFF0]/25 bg-[#89CFF0]/10 p-3 flex items-start gap-2.5 text-xs text-gray-200"
                  >
                    <svg
                      aria-hidden="true"
                      class="w-4 h-4 text-[#89CFF0] shrink-0 mt-0.5"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"
                      />
                    </svg>
                    <span>
                      <strong class="text-white">Jaminan Privasi &amp; Non-AI:</strong> Gambar referensi tersimpan aman secara lokal dan ditinjau langsung oleh ilustrator, tanpa pernah dikirim atau dilatih ke AI.
                    </span>
                  </div>
                </div>
              </form>

              <aside class="lg:col-span-5 lg:sticky lg:top-24 space-y-5">
                <div class="glass rounded-xl p-6 border border-white/10 space-y-4">
                  <div class="flex items-center justify-between pb-3 border-b border-white/10">
                    <h3 class="text-lg font-bold font-display text-white">Ringkasan Estimasi</h3>
                    <span
                      class="px-2.5 py-1 rounded-md text-xs font-mono font-semibold bg-[#89CFF0]/15 text-[#89CFF0]"
                    >
                      {{ form.usage_type === 'commercial' ? 'Commercial' : 'Personal Use' }}
                    </span>
                  </div>

                  <dl class="space-y-2.5 text-sm">
                    <div class="flex justify-between gap-2">
                      <dt class="text-gray-400">Paket</dt>
                      <dd class="text-white font-semibold text-right">{{ commissionTypeLabel(form.type) }} · {{ commissionStyleLabel(form.style) }}</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                      <dt class="text-gray-400">Kebutuhan</dt>
                      <dd class="text-white text-right">{{ commissionServiceLabel(form.service_type) }}</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                      <dt class="text-gray-400">Tarif Dasar ({{ form.person_count }} karakter)</dt>
                      <dd class="text-white font-mono tabular-nums">Rp {{ formatPrice(priceBreakdown.characterSubtotal) }}</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                      <dt class="text-gray-400">Background</dt>
                      <dd class="text-white font-mono tabular-nums">
                        {{ priceBreakdown.bgFee > 0 ? '+Rp ' + formatPrice(priceBreakdown.bgFee) : 'Rp 0' }}
                      </dd>
                    </div>
                    <div v-if="form.add_accessories" class="flex justify-between gap-2">
                      <dt class="text-gray-400">Tambahan Aksesori</dt>
                      <dd class="text-[#89CFF0] font-mono tabular-nums">+Rp {{ formatPrice(priceBreakdown.accessoriesFee) }}</dd>
                    </div>
                    <div v-if="form.is_rush" class="flex justify-between gap-2">
                      <dt class="text-gray-400">Prioritas In Rush (+50%)</dt>
                      <dd class="text-[#FF85A1] font-mono tabular-nums">+Rp {{ formatPrice(priceBreakdown.rushFee) }}</dd>
                    </div>
                  </dl>

                  <div class="pt-3 border-t border-white/10 flex items-baseline justify-between gap-2">
                    <div>
                      <span class="text-sm font-semibold text-white block">Estimasi Total</span>
                      <span class="text-[11px] text-gray-400">DP 50% / Pelunasan setelah ACC Admin</span>
                    </div>
                    <span class="text-2xl font-bold font-mono tabular-nums text-[#FF85A1]">
                      Rp {{ formatPrice(priceBreakdown.total) }}
                    </span>
                  </div>

                  <div
                    v-if="form.usage_type === 'commercial'"
                    class="rounded-lg border border-amber-500/30 bg-amber-500/10 p-3 text-xs text-amber-300"
                  >
                    Catatan Commercial Use: nominal di atas adalah patokan awal; Admin akan menetapkan penawaran harga komersial final saat peninjauan.
                  </div>

                  <div class="pt-3 border-t border-white/10">
                    <label
                      class="flex items-start gap-3 cursor-pointer text-xs text-gray-300 leading-relaxed"
                    >
                      <input
                        id="comm-agree"
                        type="checkbox"
                        v-model="form.agreed_to_terms"
                        form="commissionOrderForm"
                        class="mt-0.5 accent-[#FF85A1]"
                      />
                      <span>
                        Saya menyetujui <strong class="text-white">Terms &amp; Conditions</strong> NAPIRIPU (DO/DON'T: no NSFW/gore/BL/GL, maks. 3x revisi, pengerjaan 7–10 hari kerja, Cancel = No Refund, dan larangan keras pemrosesan AI).
                      </span>
                    </label>
                    <p
                      v-if="form.errors.agreed_to_terms"
                      class="text-xs text-red-400 mt-1.5"
                    >
                      {{ form.errors.agreed_to_terms }}
                    </p>
                  </div>

                  <button
                    type="submit"
                    form="commissionOrderForm"
                    :disabled="form.processing"
                    class="btn-kpop !rounded-lg w-full py-3 text-sm font-bold disabled:opacity-50"
                  >
                    {{ form.processing ? 'Mengirim Pengajuan...' : 'Kirim Pengajuan Commission' }}
                  </button>
                </div>
              </aside>
            </div>

            <div v-else class="glass rounded-xl p-8 text-center border border-white/10 max-w-2xl mx-auto">
              <div
                class="w-12 h-12 mx-auto mb-4 rounded-xl flex items-center justify-center bg-[#89CFF0]/15 text-[#89CFF0]"
              >
                <svg
                  aria-hidden="true"
                  class="w-6 h-6"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="1.8"
                  viewBox="0 0 24 24"
                >
                  <rect width="18" height="11" x="3" y="11" rx="2" ry="2" /><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
              </div>
              <h3 class="text-lg font-bold text-white mb-2">Masuk untuk Mengajukan Commission</h3>
              <p class="text-sm text-gray-400 mb-5">
                Silakan masuk atau daftar akun pelanggan agar kamu bisa mengirim form commission, mengunggah referensi, dan memantau progres peninjauan Admin.
              </p>
              <div class="flex flex-wrap justify-center gap-3">
                <Link :href="route('login')" class="btn-kpop !rounded-lg !w-auto px-6 py-2.5 text-sm">Masuk</Link>
                <Link
                  :href="route('register')"
                  class="px-6 py-2.5 rounded-lg text-sm font-semibold border border-white/20 text-white hover:bg-white/10 transition-colors duration-150">Daftar Akun</Link>
              </div>
            </div>
          </section>
        </div>

        <section
          v-if="user && activeMainTab === 'history'"
          id="my-commissions"
          aria-labelledby="historyHeading"
          class="space-y-6"
        >
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
              <h2 id="historyHeading" class="text-2xl font-bold font-display text-white">Riwayat Pengajuan Commission Saya</h2>
              <p class="text-sm text-gray-400 mt-1">Pantau status peninjauan Admin, harga final, kuota revisi, dan hasil ilustrasi.</p>
            </div>
            <button
              type="button"
              @click="activeMainTab = 'order'"
              class="btn-kpop !rounded-lg !w-auto px-5 py-2.5 text-xs uppercase tracking-wider"
            >
              + Ajukan Commission Baru
            </button>
          </div>

          <div v-if="myCommissions.length > 0" class="space-y-4">
            <article
              v-for="item in myCommissions"
              :key="item.id"
              class="glass rounded-xl p-5 border border-white/10 space-y-4"
            >
              <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-white/10">
                <div class="flex flex-wrap items-center gap-2.5">
                  <span class="font-mono tabular-nums text-sm font-bold text-[#89CFF0]">
                    {{ item.commission_number }}
                  </span>
                  <span class="text-xs text-gray-400">{{ formatDate(item.created_at) }}</span>
                  <span
                    v-if="item.is_rush"
                    class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#FF85A1]/20 text-[#FF85A1]">IN RUSH</span>
                  <span
                    v-if="item.usage_type === 'commercial'"
                    class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-amber-500/20 text-amber-300">COMMERCIAL</span>
                </div>
                <span
                  class="px-3 py-1 rounded-full text-xs font-semibold"
                  :class="customerCommissionStatusBadgeClass(item.status)"
                >
                  {{ commissionStatusLabel(item.status) }}
                </span>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
                <div class="md:col-span-7 space-y-1.5">
                  <p class="text-sm font-bold text-white">
                    {{ commissionTypeLabel(item.type) }} — {{ commissionStyleLabel(item.style) }} ({{ item.person_count }} karakter)
                  </p>
                  <p class="text-xs text-gray-400">
                    Kebutuhan: <span class="text-gray-200">{{ commissionServiceLabel(item.service_type) }}</span> ·
                    Background: <span class="text-gray-200">{{ commissionBackgroundLabel(item.background) }}</span>
                    <span v-if="item.add_accessories"> · +Aksesori</span>
                  </p>
                  <p class="text-xs text-gray-300 line-clamp-2">{{ item.description }}</p>
                </div>

                <div class="md:col-span-5 flex flex-wrap md:flex-col md:items-end justify-between gap-2">
                  <div class="md:text-right">
                    <span class="text-[11px] text-gray-400 block">Harga {{ item.status === 'pending' ? 'Estimasi' : 'Ditetapkan Admin' }}</span>
                    <span class="text-lg font-bold font-mono tabular-nums text-[#FF85A1]">Rp {{ formatPrice(item.total_price) }}</span>
                  </div>
                  <div class="flex flex-wrap items-center gap-2 text-xs">
                    <span class="font-mono tabular-nums text-gray-400">Revisi: {{ item.revision_count }}/{{ item.max_revisions }}</span>
                    <span v-if="item.deadline_at" class="text-[#89CFF0]">Target: {{ formatDate(item.deadline_at) }}</span>
                  </div>
                </div>
              </div>

              <div
                v-if="item.admin_notes"
                class="rounded-lg border border-[#89CFF0]/30 bg-[#89CFF0]/10 px-3.5 py-2.5 text-xs text-gray-200"
              >
                <strong class="text-[#89CFF0]">Catatan Admin:</strong> {{ item.admin_notes }}
              </div>

              <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-white/10">
                <div class="flex items-center gap-2 text-xs text-gray-400">
                  <span>Referensi: {{ (item.reference_images || []).length }} file</span>
                  <span aria-hidden="true">·</span>
                  <span>Hasil: {{ (item.result_images || []).length }} file</span>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                  <button
                    type="button"
                    @click="openDetailModal(item)"
                    class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border border-white/15 bg-white/5 hover:bg-white/10 text-white transition-colors duration-150"
                  >
                    Lihat Detail &amp; Hasil
                  </button>
                  <button
                    v-if="item.status === 'pending'"
                    type="button"
                    @click="confirmCancelId === item.id ? executeCancel(item) : (confirmCancelId = item.id)"
                    class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border border-red-500/40 bg-red-500/10 hover:bg-red-500/20 text-red-400 transition-colors duration-150"
                  >
                    {{ confirmCancelId === item.id ? 'Klik Lagi untuk Konfirmasi Batal' : 'Batalkan Pengajuan' }}
                  </button>
                </div>
              </div>
            </article>
          </div>

          <div v-else class="glass rounded-xl p-12 text-center border border-white/10 space-y-3">
            <p class="text-base font-semibold text-white">Belum ada pengajuan commission</p>
            <p class="text-sm text-gray-400 max-w-md mx-auto">Mulai ajukan ilustrasi kustom atau freebies K-Pop pertamamu melalui formulir commission.</p>
            <button
              type="button"
              @click="activeMainTab = 'order'"
              class="btn-kpop !rounded-lg !w-auto px-5 py-2.5 text-xs uppercase tracking-wider"
            >
              Isi Form Commission
            </button>
          </div>
        </section>
      </div>
    </section>

    <Teleport to="body">
      <div
        v-if="lightboxItem"
        class="customer-shell fixed inset-0 z-[100] bg-black/85 backdrop-blur-md flex items-center justify-center p-4"
        @click.self="lightboxItem = null"
      >
        <div
          role="dialog"
          aria-modal="true"
          aria-labelledby="commissionLightboxTitle"
          class="relative max-w-2xl w-full glass-dark border border-white/15 rounded-xl p-4 sm:p-5"
        >
          <button
            type="button"
            @click="lightboxItem = null"
            aria-label="Tutup pratinjau karya"
            class="absolute top-3 right-3 text-gray-300 hover:text-white p-1.5 rounded-lg bg-white/10 transition-colors duration-150"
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
          <img
            :src="'/' + lightboxItem.img"
            :alt="lightboxItem.name"
            class="w-full rounded-lg max-h-[70vh] object-contain bg-black"
          />
          <div class="mt-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
              <p id="commissionLightboxTitle" class="text-white font-semibold">{{ lightboxItem.name }}</p>
              <p class="text-xs text-[#FF85A1]">{{ lightboxItem.group }} · {{ lightboxItem.subcat }} · {{ lightboxItem.jenis }}</p>
            </div>
            <button
              type="button"
              @click="applyPortoToForm(lightboxItem)"
              class="btn-kpop !rounded-lg !w-auto px-4 py-2 text-xs uppercase tracking-wider shrink-0"
            >
              Pilih Gaya {{ lightboxItem.jenis }}
            </button>
          </div>
        </div>
      </div>
    </Teleport>

    <Teleport to="body">
      <div
        v-if="posterModal"
        class="customer-shell fixed inset-0 z-[100] bg-black/85 backdrop-blur-md flex items-center justify-center p-4"
        @click.self="posterModal = null"
      >
        <div
          role="dialog"
          aria-modal="true"
          aria-labelledby="posterModalTitle"
          class="relative max-w-3xl w-full glass-dark border border-white/15 rounded-xl p-4 sm:p-5"
        >
          <div class="flex items-center justify-between gap-3 mb-3">
            <h3 id="posterModalTitle" class="text-white font-bold text-base">{{ posterModal.title }}</h3>
            <button
              type="button"
              @click="posterModal = null"
              aria-label="Tutup poster"
              class="text-gray-400 hover:text-white p-1.5 rounded-lg bg-white/10"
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
          <img
            :src="posterModal.img"
            :alt="posterModal.title"
            class="w-full rounded-lg max-h-[78vh] object-contain bg-black"
          />
        </div>
      </div>
    </Teleport>

    <Teleport to="body">
      <div
        v-if="detailCommission"
        class="customer-shell fixed inset-0 z-[100] bg-black/80 backdrop-blur-md flex items-center justify-center p-4"
        @click.self="detailCommission = null"
      >
        <div
          role="dialog"
          aria-modal="true"
          aria-labelledby="detailCommTitle"
          class="relative max-w-2xl w-full glass-dark border border-white/15 rounded-xl p-5 sm:p-6 max-h-[90vh] overflow-y-auto space-y-5"
        >
          <div class="flex items-start justify-between gap-3 pb-3 border-b border-white/10">
            <div>
              <div class="flex items-center gap-2.5 flex-wrap">
                <h3
                  id="detailCommTitle"
                  class="font-mono font-bold text-lg text-[#89CFF0]"
                >
                  {{ detailCommission.commission_number }}
                </h3>
                <span
                  class="px-2.5 py-0.5 rounded-full text-xs font-semibold"
                  :class="customerCommissionStatusBadgeClass(detailCommission.status)"
                >
                  {{ commissionStatusLabel(detailCommission.status) }}
                </span>
              </div>
              <p class="text-xs text-gray-400 mt-1">Diajukan {{ formatDate(detailCommission.created_at) }}</p>
            </div>
            <button
              type="button"
              @click="detailCommission = null"
              aria-label="Tutup rincian commission"
              class="text-gray-400 hover:text-white p-1.5 rounded-lg"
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

          <div class="grid sm:grid-cols-2 gap-3 text-xs bg-white/5 rounded-lg p-4 border border-white/10">
            <div><span class="text-gray-400 block">Gaya &amp; Framing</span><strong class="text-white">{{ commissionTypeLabel(detailCommission.type) }} · {{ commissionStyleLabel(detailCommission.style) }}</strong></div>
            <div><span class="text-gray-400 block">Layanan &amp; Lisensi</span><strong class="text-white">{{ commissionServiceLabel(detailCommission.service_type) }} ({{ commissionUsageLabel(detailCommission.usage_type) }})</strong></div>
            <div><span class="text-gray-400 block">Karakter &amp; Latar</span><strong class="text-white">{{ detailCommission.person_count }} org · {{ commissionBackgroundLabel(detailCommission.background) }}</strong></div>
            <div><span class="text-gray-400 block">Kontak Pengiriman</span><strong class="text-white">{{ detailCommission.delivery_contact || '-' }}</strong></div>
            <div><span class="text-gray-400 block">Total Biaya</span><strong class="font-mono tabular-nums text-[#FF85A1] text-sm">Rp {{ formatPrice(detailCommission.total_price) }}</strong></div>
            <div><span class="text-gray-400 block">Kuota Revisi</span><strong class="font-mono tabular-nums text-white">{{ detailCommission.revision_count }} / {{ detailCommission.max_revisions }} kali</strong></div>
          </div>

          <div>
            <p class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-1.5">Deskripsi Request</p>
            <p
              class="text-sm text-gray-200 whitespace-pre-line bg-white/5 rounded-lg p-3.5 border border-white/10"
            >
              {{ detailCommission.description }}
            </p>
          </div>

          <div
            v-if="detailCommission.admin_notes"
            class="rounded-lg border border-[#89CFF0]/30 bg-[#89CFF0]/10 p-3.5 text-sm text-gray-200"
          >
            <p class="text-xs font-bold uppercase tracking-wider text-[#89CFF0] mb-1">Catatan &amp; Arahan Admin</p>
            <p class="whitespace-pre-line">{{ detailCommission.admin_notes }}</p>
          </div>

          <div
            v-if="detailCommission.revision_notes"
            class="rounded-lg border border-[#FF85A1]/30 bg-[#FF85A1]/10 p-3.5 text-xs text-gray-200"
          >
            <p class="font-bold uppercase tracking-wider text-[#FF85A1] mb-1">Riwayat Permintaan Revisi</p>
            <p class="whitespace-pre-line">{{ detailCommission.revision_notes }}</p>
          </div>

          <div v-if="(detailCommission.reference_images || []).length > 0">
            <p class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-2">Gambar Referensi Pelanggan</p>
            <div class="grid grid-cols-3 sm:grid-cols-5 gap-2.5">
              <a
                v-for="(img, idx) in detailCommission.reference_images"
                :key="'ref-' + idx"
                :href="resolveCommissionAssetUrl(img, detailCommission.id, 'reference', idx)"
                target="_blank"
                rel="noopener"
                class="aspect-square rounded-lg overflow-hidden border border-white/15 hover:border-[#89CFF0] block"
              >
                <img
                  :src="resolveCommissionAssetUrl(img, detailCommission.id, 'reference', idx)"
                  :alt="'Referensi ' + (idx + 1)"
                  class="w-full h-full object-cover"
                />
              </a>
            </div>
          </div>

          <div v-if="(detailCommission.result_images || []).length > 0">
            <p class="text-xs font-bold uppercase tracking-wider text-emerald-400 mb-2">Preview / Hasil Ilustrasi dari Admin</p>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
              <a
                v-for="(img, idx) in detailCommission.result_images"
                :key="'res-' + idx"
                :href="resolveCommissionAssetUrl(img, detailCommission.id, 'result', idx)"
                target="_blank"
                rel="noopener"
                class="aspect-square rounded-lg overflow-hidden border border-emerald-500/35 hover:border-emerald-400 block"
              >
                <img
                  :src="resolveCommissionAssetUrl(img, detailCommission.id, 'result', idx)"
                  :alt="'Hasil commission ' + (idx + 1)"
                  class="w-full h-full object-cover"
                />
              </a>
            </div>
          </div>

          <form
            v-if="canRequestRevision(detailCommission)"
            @submit.prevent="submitRevision"
            class="pt-4 border-t border-white/10 space-y-3"
          >
            <label for="comm-rev-notes" class="text-xs font-bold uppercase tracking-wider text-white block">
              Ajukan Revisi Minor (Sisa kuota: {{ detailCommission.max_revisions - detailCommission.revision_count }}x)
            </label>
            <textarea
              id="comm-rev-notes"
              v-model="revisionForm.revision_notes"
              rows="3"
              class="form-input"
              :class="{ '!border-red-500': revisionForm.errors.revision_notes }"
              placeholder="Jelaskan bagian gambar yang perlu direvisi (mis: warna rambut, ekspresi, aksesori)..."
              required
            ></textarea>
            <p
              v-if="revisionForm.errors.revision_notes"
              class="text-xs text-red-400"
            >
              {{ revisionForm.errors.revision_notes }}
            </p>
            <button
              type="submit"
              :disabled="revisionForm.processing"
              class="px-4 py-2 rounded-lg text-xs font-bold bg-[#FF85A1] text-[#060d17] keep-dark-text hover:opacity-90 disabled:opacity-50"
            >
              {{ revisionForm.processing ? 'Mengirim Revisi...' : 'Kirim Permintaan Revisi' }}
            </button>
          </form>
        </div>
      </div>
    </Teleport>
  </CustomerLayout>
</template>

<script setup>
import { ref, computed, watch, onUnmounted } from 'vue';
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import CustomerLayout from '@/Layouts/CustomerLayout.vue';
import { useEscapeKey } from '@/composables/useEscapeKey';
import {
  commissionStatusLabel,
  customerCommissionStatusBadgeClass,
  commissionTypeLabel,
  commissionStyleLabel,
  commissionUsageLabel,
  commissionBackgroundLabel,
  commissionServiceLabel,
  resolveCommissionAssetUrl,
} from '@/utils/commissionStatus';
import { formatPrice as formatNumber, formatOptionalDate as formatDate } from '@/utils/format';

const props = defineProps({
  porto: Object,
  portoJenis: Array,
  pricelist: Object,
  services: Array,
  backgrounds: Array,
  terms: Object,
  myCommissions: {
    type: Array,
    default: () => [],
  },
  initialSelection: {
    type: Object,
    default: () => ({ type: 'chibi', style: 'half_body', service_type: 'kpop_fanart', tab: 'order' }),
  },
});

const page = usePage();
const user = computed(() => page.props.auth?.user || null);

const activeMainTab = ref(props.initialSelection?.tab === 'history' ? 'history' : 'order');
const activePorto = ref((props.initialSelection?.type || 'chibi').toUpperCase());
const lightboxItem = ref(null);
const posterModal = ref(null);
const detailCommission = ref(null);
const confirmCancelId = ref(null);
const isDragging = ref(false);
const uploadWarning = ref('');
const refInput = ref(null);
const referencePreviews = ref([]);

useEscapeKey(
  () => !!lightboxItem.value,
  () => {
    lightboxItem.value = null;
  },
);
useEscapeKey(
  () => !!posterModal.value,
  () => {
    posterModal.value = null;
  },
);
useEscapeKey(
  () => !!detailCommission.value,
  () => {
    detailCommission.value = null;
  },
);

const todayDate = new Date().toISOString().split('T')[0];

const form = useForm({
  type: props.initialSelection?.type || 'chibi',
  style: props.initialSelection?.style || 'half_body',
  service_type: props.initialSelection?.service_type || 'kpop_fanart',
  usage_type: 'personal',
  person_count: 1,
  background: 'plain',
  add_accessories: false,
  is_rush: false,
  delivery_contact: user.value?.email || user.value?.phone || '',
  preferred_deadline: '',
  description: '',
  agreed_to_terms: false,
  reference_images: [],
});

const revisionForm = useForm({
  revision_notes: '',
});

watch(
  () => props.myCommissions,
  (updatedList) => {
    if (!detailCommission.value) return;
    const fresh = (updatedList || []).find((c) => c.id === detailCommission.value.id);
    if (fresh) detailCommission.value = fresh;
  },
  { deep: true },
);

watch(
  () => props.initialSelection?.tab,
  (tab) => {
    if (tab === 'history' && user.value) {
      activeMainTab.value = 'history';
    }
  },
);

const filteredPorto = computed(() => props.porto?.[activePorto.value] || []);
const currentTypeTiers = computed(() => props.pricelist?.[form.type] || props.pricelist?.chibi || []);
const activeServiceHint = computed(() => {
  return (props.services || []).find((s) => s.key === form.service_type)?.hint || '';
});
const activeBackgroundDesc = computed(() => {
  return (props.backgrounds || []).find((b) => b.key === form.background)?.desc || '';
});

const priceBreakdown = computed(() => {
  const tier = currentTypeTiers.value.find((t) => t.key === form.style);
  const unitPrice = Number(tier?.price || 70000);
  const safeCount = Math.max(1, Number(form.person_count || 1));
  const characterSubtotal = unitPrice * safeCount;
  const bgObj = (props.backgrounds || []).find((b) => b.key === form.background);
  const bgFee = Number(bgObj?.fee || 0);
  const accessoriesFee = form.add_accessories ? 5000 : 0;
  const subtotalBeforeRush = characterSubtotal + bgFee + accessoriesFee;
  const rushFee = form.is_rush ? Math.round(subtotalBeforeRush * 0.5) : 0;

  return {
    unitPrice,
    characterSubtotal,
    bgFee,
    accessoriesFee,
    rushFee,
    total: subtotalBeforeRush + rushFee,
  };
});

const referenceFileError = computed(() => {
  const entry = Object.entries(form.errors).find(([key]) => key.startsWith('reference_images.'));
  return entry ? entry[1] : '';
});

const formatPrice = (value) => formatNumber(Number(value || 0));

const openLightbox = (item) => {
  lightboxItem.value = item;
};

const scrollToCommissionForm = () => {
  activeMainTab.value = 'order';
  setTimeout(() => {
    document.getElementById('commission-form')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }, 60);
};

const quickSelectTier = (type, style) => {
  form.type = type;
  form.style = style;
  scrollToCommissionForm();
};

const applyPortoToForm = (item) => {
  const normalizedType = String(item.jenis || 'CHIBI').toLowerCase() === 'normal' ? 'normal' : 'chibi';
  form.type = normalizedType;
  lightboxItem.value = null;
  scrollToCommissionForm();
};

const addFiles = (files) => {
  uploadWarning.value = '';
  const allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
  const currentCount = referencePreviews.value.length;
  const incoming = Array.from(files || []);

  for (const file of incoming) {
    if (referencePreviews.value.length >= 5) {
      uploadWarning.value = 'Maksimal 5 gambar referensi yang dapat diunggah.';
      break;
    }
    if (!allowedTypes.includes(file.type)) {
      uploadWarning.value = 'Beberapa file diabaikan karena bukan format JPG/PNG/WebP/GIF.';
      continue;
    }
    if (file.size > 5 * 1024 * 1024) {
      uploadWarning.value = `File "${file.name}" melebihi batas 5 MB.`;
      continue;
    }
    referencePreviews.value.push({
      id: `${file.name}-${file.size}-${Date.now()}-${Math.random()}`,
      name: file.name,
      file,
      url: URL.createObjectURL(file),
    });
  }

  if (currentCount !== referencePreviews.value.length) {
    form.reference_images = referencePreviews.value.map((p) => p.file);
  }
};

const handleFileSelect = (e) => {
  addFiles(e.target.files);
  e.target.value = '';
};

const handleDropFiles = (e) => {
  isDragging.value = false;
  addFiles(e.dataTransfer?.files);
};

const removeReferenceFile = (idx) => {
  const removed = referencePreviews.value[idx];
  if (removed?.url) {
    URL.revokeObjectURL(removed.url);
  }
  referencePreviews.value.splice(idx, 1);
  form.reference_images = referencePreviews.value.map((p) => p.file);
  uploadWarning.value = '';
};

const clearReferencePreviews = () => {
  for (const item of referencePreviews.value) {
    if (item.url) URL.revokeObjectURL(item.url);
  }
  referencePreviews.value = [];
};

onUnmounted(clearReferencePreviews);

const submitCommission = () => {
  form.post(route('commission.store'), {
    forceFormData: true,
    preserveScroll: true,
    onSuccess: () => {
      clearReferencePreviews();
      form.reset(
        'description',
        'preferred_deadline',
        'agreed_to_terms',
        'reference_images',
        'add_accessories',
        'is_rush',
      );
      activeMainTab.value = 'history';
    },
  });
};

const openDetailModal = (item) => {
  detailCommission.value = item;
  revisionForm.reset();
  revisionForm.clearErrors();
};

const executeCancel = (item) => {
  confirmCancelId.value = null;
  router.patch(route('commission.cancel', item.id), {}, { preserveScroll: true });
};

const canRequestRevision = (item) => {
  if (!item) return false;
  return (
    ['accepted', 'in_progress', 'completed'].includes(item.status) && item.revision_count < item.max_revisions
  );
};

const submitRevision = () => {
  if (!detailCommission.value) return;
  revisionForm.post(route('commission.revision', detailCommission.value.id), {
    preserveScroll: true,
    onSuccess: () => {
      revisionForm.reset();
    },
  });
};
</script>
