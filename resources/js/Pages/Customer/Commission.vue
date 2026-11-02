<template>
  <CustomerLayout>
    <Head title="Custom Commission" />

    <!-- Price Guide Section -->
    <section class="py-12 px-4">
      <div class="max-w-6xl mx-auto">
        <div class="text-center mb-10">
          <h1 class="text-3xl md:text-4xl font-bold font-display gradient-text mb-3">🎨 Custom Commission</h1>
          <p class="text-gray-400 max-w-xl mx-auto">Pesan ilustrasi K-Pop custom favoritmu! Tersedia gaya Chibi &amp; Normal untuk berbagai jenis merchandise.</p>
        </div>

        <!-- Price Table -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-14">
          <div class="glass rounded-xl p-6 border-l-4 border-[#89CFF0]">
            <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
              <span class="w-8 h-8 rounded-lg flex items-center justify-center" style="background:linear-gradient(135deg,rgba(137,207,240,.2),rgba(137,207,240,.05))">✏️</span>
              Chibi Style
            </h3>
            <div class="space-y-2">
              <div v-for="item in pricelist.chibi" :key="item.merch" class="flex justify-between items-center text-sm py-1.5 border-b border-white/5 last:border-0">
                <span class="text-gray-300">{{ item.merch }}</span>
                <span class="font-mono text-[#89CFF0] font-semibold">Rp {{ formatPrice(item.price) }}</span>
              </div>
              <div class="flex justify-between items-center text-sm py-1.5 border-b border-white/5">
                <span class="text-gray-300">Background Custom</span>
                <span class="font-mono text-[#89CFF0] font-semibold">+Rp 20.000</span>
              </div>
              <div class="flex justify-between items-center text-sm py-1.5">
                <span class="text-gray-300">Per Tambahan Karakter</span>
                <span class="font-mono text-[#89CFF0] font-semibold">×Jumlah</span>
              </div>
            </div>
          </div>
          <div class="glass rounded-xl p-6 border-l-4 border-[#FF85A1]">
            <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
              <span class="w-8 h-8 rounded-lg flex items-center justify-center" style="background:linear-gradient(135deg,rgba(255,133,161,.2),rgba(255,133,161,.05))">🎨</span>
              Normal Style
            </h3>
            <div class="space-y-2">
              <div v-for="item in pricelist.normal" :key="item.merch" class="flex justify-between items-center text-sm py-1.5 border-b border-white/5 last:border-0">
                <span class="text-gray-300">{{ item.merch }}</span>
                <span class="font-mono text-[#FF85A1] font-semibold">Rp {{ formatPrice(item.price) }}</span>
              </div>
              <div class="flex justify-between items-center text-sm py-1.5 border-b border-white/5">
                <span class="text-gray-300">Background Custom</span>
                <span class="font-mono text-[#FF85A1] font-semibold">+Rp 20.000</span>
              </div>
              <div class="flex justify-between items-center text-sm py-1.5">
                <span class="text-gray-300">Per Tambahan Karakter</span>
                <span class="font-mono text-[#FF85A1] font-semibold">×Jumlah</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Portfolio Section -->
        <div class="mb-14">
          <div class="text-center mb-6">
            <h2 class="text-xl font-bold font-display text-white mb-2">📸 Portfolio</h2>
            <p class="text-gray-400 text-sm">Lihat contoh hasil karya commission kami</p>
          </div>

          <!-- Tabs CHIBI / NORMAL -->
          <div class="flex justify-center gap-2 mb-6">
            <button v-for="j in portoJenis" :key="j" @click="activePorto = j"
              class="px-5 py-2 rounded-lg text-xs font-bold tracking-wider uppercase transition-all"
              :style="j === activePorto
                ? 'background:linear-gradient(135deg,var(--bl),var(--pk));color:var(--bk);box-shadow:0 0 20px rgba(137,207,240,.15)'
                : 'background:rgba(255,255,255,.04);color:var(--ow)'"
            >{{ j }}</button>
          </div>

          <!-- Porto Grid -->
          <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3">
            <div v-for="(item, idx) in filteredPorto" :key="idx"
              class="group relative aspect-square rounded-xl overflow-hidden border border-white/10 hover:border-[#89CFF0]/30 transition cursor-pointer"
              @click="openLightbox(item)">
              <img :src="'/' + item.img" :alt="item.name"
                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                loading="lazy" />
              <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                <div class="absolute bottom-0 left-0 right-0 p-3">
                  <p class="text-white text-xs font-semibold truncate">{{ item.name }}</p>
                  <p class="text-[10px]" style="color:var(--pk)">{{ item.group }} · {{ item.subcat }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Order Form -->
        <div v-if="$page.props.auth.user" class="glass rounded-2xl p-8">
          <h2 class="text-xl font-bold font-display text-white mb-6">📝 Form Pemesanan Commission</h2>
          <form @submit.prevent="submitCommission" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="text-sm text-gray-400 mb-1 block">Tipe Ilustrasi</label>
                <select v-model="form.type" class="form-input">
                  <option value="chibi">Chibi</option>
                  <option value="normal">Normal</option>
                </select>
              </div>
              <div>
                <label class="text-sm text-gray-400 mb-1 block">Style</label>
                <select v-model="form.style" class="form-input">
                  <option value="half_body">Half Body</option>
                  <option value="full_body">Full Body</option>
                </select>
              </div>
              <div>
                <label class="text-sm text-gray-400 mb-1 block">Jumlah Karakter</label>
                <input v-model.number="form.person_count" type="number" min="1" max="5" class="form-input" />
              </div>
              <div>
                <label class="text-sm text-gray-400 mb-1 block">Background</label>
                <select v-model="form.background" class="form-input">
                  <option value="plain">Plain / Polos</option>
                  <option value="custom">Custom Background (+Rp 20.000)</option>
                </select>
              </div>
            </div>
            <div>
              <label class="text-sm text-gray-400 mb-1 block">Deskripsi Request</label>
              <textarea v-model="form.description" class="form-input" rows="4" placeholder="Jelaskan detail yang kamu mau: karakter, pose, warna, outfit, dll." required></textarea>
            </div>
            <div>
              <label class="text-sm text-gray-400 mb-1 block">Reference Images (opsional, maks 5)</label>
              <input type="file" @change="handleFiles" multiple accept="image/*" class="form-input" />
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
                  <span class="text-white">{{ form.person_count }} orang</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-400">Background</span>
                  <span class="text-white capitalize">{{ form.background }}</span>
                </div>
                <div class="flex justify-between items-center text-lg pt-2 border-t border-white/10">
                  <span class="text-gray-400 text-sm">Estimasi Total:</span>
                  <span class="font-bold gradient-text font-mono text-xl">Rp {{ formatPrice(estimatedPrice) }}</span>
                </div>
              </div>
            </div>

            <button type="submit" :disabled="form.processing" class="btn-kpop w-full py-3 disabled:opacity-50">
              {{ form.processing ? 'Mengirim...' : '🎨 Kirim Pesanan Commission' }}
            </button>
          </form>
        </div>
        <div v-else class="glass rounded-2xl p-8 text-center">
          <div class="w-16 h-16 mx-auto mb-4 rounded-2xl flex items-center justify-center" style="background:linear-gradient(135deg,rgba(137,207,240,.15),rgba(255,133,161,.15))">
            <span class="text-3xl">🔒</span>
          </div>
          <p class="text-gray-400 mb-4">Login untuk memesan custom commission.</p>
          <Link :href="route('login')" class="btn-kpop inline-block">Masuk / Daftar</Link>
        </div>
      </div>
    </section>

    <!-- Lightbox -->
    <Teleport to="body">
      <div v-if="lightboxItem" class="fixed inset-0 z-[100] bg-black/90 flex items-center justify-center p-4" @click.self="lightboxItem = null">
        <div class="relative max-w-2xl w-full">
          <button @click="lightboxItem = null" class="absolute -top-10 right-0 text-white/60 hover:text-white text-2xl">✕</button>
          <img :src="'/' + lightboxItem.img" :alt="lightboxItem.name" class="w-full rounded-2xl" />
          <div class="mt-3 text-center">
            <p class="text-white font-semibold">{{ lightboxItem.name }}</p>
            <p class="text-sm" style="color:var(--pk)">{{ lightboxItem.group }} · {{ lightboxItem.subcat }} · {{ lightboxItem.jenis }}</p>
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

const props = defineProps({
  porto: Object,
  portoJenis: Array,
  pricelist: Object,
});

const activePorto = ref('CHIBI');
const lightboxItem = ref(null);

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
  background: rgba(255,255,255,0.1);
  border: 1px solid rgba(255,255,255,0.2);
  border-radius: 0.75rem;
  padding: 0.625rem 1rem;
  color: #fff;
  font-size: 0.875rem;
  outline: none;
}
.form-input::placeholder { color: #6b7280; }
.form-input:focus { border-color: #89CFF0; }
</style>
