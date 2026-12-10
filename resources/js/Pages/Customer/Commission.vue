<template>
  <CustomerLayout>
    <Head title="Custom Commission" />

    <!-- Price Guide Section -->
    <section class="py-12 px-4">
      <div class="max-w-6xl mx-auto">
        <div class="text-center mb-10">
          <h1 class="text-3xl md:text-4xl font-bold font-display text-white mb-3">Custom Commission</h1>
          <p class="text-gray-400 max-w-xl mx-auto">Pesan ilustrasi K-Pop custom favoritmu! Tersedia gaya Chibi &amp; Normal untuk berbagai jenis merchandise.</p>
        </div>

        <!-- Price Table -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-14">
          <div class="glass rounded-2xl p-6 border-l-4 border-[#89CFF0]">
            <h2 class="text-lg font-bold text-white mb-4 flex items-center gap-2.5">
              <span class="w-8 h-8 rounded-lg flex items-center justify-center" style="background:rgba(137,207,240,.14);color:var(--accent-bl);">
                <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 20h9M16.5 3.5a2.121 2.121 0 1 1 3 3L7 19l-4 1 1-4Z"/>
                </svg>
              </span>
              Chibi Style
            </h2>
            <div class="space-y-2">
              <div v-for="item in pricelist.chibi" :key="item.merch" class="flex justify-between items-center text-sm py-1.5 border-b border-white/10 last:border-0">
                <span class="text-gray-300">{{ item.merch }}</span>
                <span class="font-mono tabular-nums font-semibold" style="color:var(--accent-bl);">Rp {{ formatPrice(item.price) }}</span>
              </div>
              <div class="flex justify-between items-center text-sm py-1.5 border-b border-white/10">
                <span class="text-gray-300">Background Custom</span>
                <span class="font-mono tabular-nums font-semibold" style="color:var(--accent-bl);">+Rp 20.000</span>
              </div>
              <div class="flex justify-between items-center text-sm py-1.5">
                <span class="text-gray-300">Per Tambahan Karakter</span>
                <span class="font-mono tabular-nums font-semibold" style="color:var(--accent-bl);">×Jumlah</span>
              </div>
            </div>
          </div>
          <div class="glass rounded-2xl p-6 border-l-4 border-[#FF85A1]">
            <h2 class="text-lg font-bold text-white mb-4 flex items-center gap-2.5">
              <span class="w-8 h-8 rounded-lg flex items-center justify-center" style="background:rgba(255,133,161,.14);color:var(--accent-pk);">
                <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="m9.06 11.9 8.07-8.06a2.85 2.85 0 1 1 4.03 4.03l-8.06 8.08"/><path stroke-linecap="round" stroke-linejoin="round" d="M7.07 14.94c-1.66 0-3 1.35-3 3.02 0 1.33-2.5 1.52-2 2.02 1.08 1.1 2.49 2.02 4 2.02 2.2 0 4-1.8 4-4.04a3.01 3.01 0 0 0-3-3.02Z"/>
                </svg>
              </span>
              Normal Style
            </h2>
            <div class="space-y-2">
              <div v-for="item in pricelist.normal" :key="item.merch" class="flex justify-between items-center text-sm py-1.5 border-b border-white/10 last:border-0">
                <span class="text-gray-300">{{ item.merch }}</span>
                <span class="font-mono tabular-nums font-semibold" style="color:var(--accent-pk);">Rp {{ formatPrice(item.price) }}</span>
              </div>
              <div class="flex justify-between items-center text-sm py-1.5 border-b border-white/10">
                <span class="text-gray-300">Background Custom</span>
                <span class="font-mono tabular-nums font-semibold" style="color:var(--accent-pk);">+Rp 20.000</span>
              </div>
              <div class="flex justify-between items-center text-sm py-1.5">
                <span class="text-gray-300">Per Tambahan Karakter</span>
                <span class="font-mono tabular-nums font-semibold" style="color:var(--accent-pk);">×Jumlah</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Portfolio Section -->
        <div class="mb-14">
          <div class="text-center mb-6">
            <h2 class="text-xl font-bold font-display text-white mb-2">Portfolio</h2>
            <p class="text-gray-400 text-sm">Lihat contoh hasil karya commission kami</p>
          </div>

          <!-- Tabs CHIBI / NORMAL -->
          <div class="flex justify-center gap-2 mb-6">
            <button v-for="j in portoJenis" :key="j" type="button" @click="activePorto = j"
              class="px-5 py-2 rounded-full text-xs font-bold tracking-wider uppercase transition-all duration-200 cat-pill"
              :class="{ 'is-active': j === activePorto }"
            >{{ j }}</button>
          </div>

          <!-- Porto Grid -->
          <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3">
            <button v-for="(item, idx) in filteredPorto" :key="idx"
              type="button"
              :aria-label="'Lihat detail karya ' + item.name"
              class="group relative aspect-square w-full text-left rounded-2xl overflow-hidden border border-white/10 hover:border-[#FF85A1]/50 transition-all duration-300 cursor-pointer"
              @click="openLightbox(item)">
              <img :src="'/' + item.img" :alt="item.name"
                class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110"
                loading="lazy" />
              <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                <div class="absolute bottom-0 left-0 right-0 p-3">
                  <p class="text-white keep-white text-xs font-semibold truncate">{{ item.name }}</p>
                  <p class="text-[10px]" style="color:#FF85A1;">{{ item.group }} · {{ item.subcat }}</p>
                </div>
              </div>
            </button>
          </div>
        </div>

        <!-- Order Form -->
        <div v-if="$page.props.auth.user" class="glass rounded-2xl p-6 sm:p-8">
          <h2 class="text-xl font-bold font-display text-white mb-6">Form Pemesanan Commission</h2>
          <form @submit.prevent="submitCommission" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label for="comm-type" class="text-sm text-gray-400 mb-1 block">Tipe Ilustrasi</label>
                <select id="comm-type" v-model="form.type" class="form-input">
                  <option value="chibi">Chibi</option>
                  <option value="normal">Normal</option>
                </select>
              </div>
              <div>
                <label for="comm-style" class="text-sm text-gray-400 mb-1 block">Style</label>
                <select id="comm-style" v-model="form.style" class="form-input">
                  <option value="half_body">Half Body</option>
                  <option value="full_body">Full Body</option>
                </select>
              </div>
              <div>
                <label for="comm-count" class="text-sm text-gray-400 mb-1 block">Jumlah Karakter</label>
                <input id="comm-count" v-model.number="form.person_count" type="number" min="1" max="5" class="form-input" :class="{ '!border-red-500': form.errors.person_count }" />
                <p v-if="form.errors.person_count" class="text-xs text-red-400 mt-1">{{ form.errors.person_count }}</p>
              </div>
              <div>
                <label for="comm-bg" class="text-sm text-gray-400 mb-1 block">Background</label>
                <select id="comm-bg" v-model="form.background" class="form-input">
                  <option value="plain">Plain / Polos</option>
                  <option value="custom">Custom Background (+Rp 20.000)</option>
                </select>
              </div>
            </div>
            <div>
              <label for="comm-desc" class="text-sm text-gray-400 mb-1 block">Deskripsi Request</label>
              <textarea id="comm-desc" v-model="form.description" class="form-input" :class="{ '!border-red-500': form.errors.description }" rows="4" placeholder="Jelaskan detail yang kamu mau: karakter, pose, warna, outfit, dll." required></textarea>
              <p v-if="form.errors.description" class="text-xs text-red-400 mt-1">{{ form.errors.description }}</p>
            </div>
            <div>
              <label for="comm-refs" class="text-sm text-gray-400 mb-1 block">Reference Images (opsional, maks 5)</label>
              <input id="comm-refs" type="file" @change="handleFiles" multiple accept="image/*" class="form-input" />
              <p v-if="form.errors.reference_images" class="text-xs text-red-400 mt-1">{{ form.errors.reference_images }}</p>
            </div>

            <!-- Price Preview -->
            <div class="glass-dark rounded-xl p-4">
              <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                  <span class="text-gray-400">Tipe</span>
                  <span class="text-white capitalize">{{ form.type }} — {{ form.style.replace('_',' ') }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-400">Jumlah Karakter</span>
                  <span class="text-white tabular-nums">{{ form.person_count }} orang</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-400">Background</span>
                  <span class="text-white capitalize">{{ form.background }}</span>
                </div>
                <div class="flex justify-between items-center text-lg pt-2 border-t border-white/10">
                  <span class="text-gray-400 text-sm">Estimasi Total:</span>
                  <span class="font-bold font-mono tabular-nums text-xl" style="color:var(--accent-pk);">Rp {{ formatPrice(estimatedPrice) }}</span>
                </div>
              </div>
            </div>

            <button type="submit" :disabled="form.processing" class="btn-kpop w-full py-3 disabled:opacity-50">
              {{ form.processing ? 'Mengirim...' : 'Kirim Pesanan Commission' }}
            </button>
          </form>
        </div>
        <div v-else class="glass rounded-2xl p-8 text-center">
          <div class="w-14 h-14 mx-auto mb-4 rounded-xl flex items-center justify-center" style="background:rgba(137,207,240,.14);color:var(--accent-bl);">
            <svg aria-hidden="true" class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
              <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
            </svg>
          </div>
          <p class="text-gray-400 mb-4">Masuk untuk memesan custom commission.</p>
          <Link :href="route('login')" class="btn-kpop inline-block !w-auto px-6">Masuk / Daftar</Link>
        </div>
      </div>
    </section>

    <!-- Lightbox -->
    <Teleport to="body">
      <div v-if="lightboxItem" class="fixed inset-0 z-[100] bg-black/85 backdrop-blur-md flex items-center justify-center p-4" @click.self="lightboxItem = null">
        <div role="dialog" aria-modal="true" aria-labelledby="commissionLightboxTitle" class="relative max-w-2xl w-full glass-dark border border-white/15 rounded-3xl p-4 sm:p-5">
          <button type="button" @click="lightboxItem = null" aria-label="Tutup pratinjau karya" class="absolute top-3 right-3 text-white/70 hover:text-white p-1.5 rounded-lg bg-black/50 transition">
            <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
          </button>
          <img :src="'/' + lightboxItem.img" :alt="lightboxItem.name" class="w-full rounded-2xl max-h-[75vh] object-contain bg-black" />
          <div class="mt-3 text-center">
            <p id="commissionLightboxTitle" class="text-white keep-white font-semibold">{{ lightboxItem.name }}</p>
            <p class="text-sm" style="color:#FF85A1;">{{ lightboxItem.group }} · {{ lightboxItem.subcat }} · {{ lightboxItem.jenis }}</p>
          </div>
        </div>
      </div>
    </Teleport>
  </CustomerLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import CustomerLayout from '@/Layouts/CustomerLayout.vue';
import { useEscapeKey } from '@/composables/useEscapeKey';

const props = defineProps({
  porto: Object,
  portoJenis: Array,
  pricelist: Object,
});

const activePorto = ref('CHIBI');
const lightboxItem = ref(null);
useEscapeKey(() => !!lightboxItem.value, () => { lightboxItem.value = null; });

const filteredPorto = computed(() => {
  return props.porto?.[activePorto.value] || [];
});

const openLightbox = (item) => {
  lightboxItem.value = item;
};

const form = useForm({
  type: 'chibi',
  style: 'half_body',
  person_count: 1,
  background: 'plain',
  description: '',
  reference_images: [],
});

const estimatedPrice = computed(() => {
  let base = form.type === 'chibi' ? 35000 : 55000;
  if (form.style === 'full_body') base += 15000;
  let total = base * form.person_count;
  if (form.background === 'custom') total += 20000;
  return total;
});

const formatPrice = (p) => new Intl.NumberFormat('id-ID').format(p);

const handleFiles = (e) => {
  form.reference_images = Array.from(e.target.files);
};

const submitCommission = () => {
  form.post(route('commission.store'), { forceFormData: true });
};
</script>

<style scoped>
.form-input {
  width: 100%;
  border-radius: 0.5rem;
  padding: 0.625rem 1rem;
  font-size: 0.875rem;
}
</style>
