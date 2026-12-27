<template>
  <AdminLayout title="Custom Commission">
    <Head title="Admin - Custom Commission" />

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
      <AdminStatCard
        label="Menunggu Review"
        :value="stats.pending"
        :icon="ClockIcon"
        tone="wa"
      />
      <AdminStatCard
        label="Aktif Dikerjakan"
        :value="stats.active"
        :icon="PaintBrushIcon"
        tone="bl"
      />
      <AdminStatCard
        label="Commission Selesai"
        :value="stats.completed"
        :icon="CheckBadgeIcon"
        tone="ok"
      />
      <AdminStatCard
        label="Total Pengajuan"
        :value="stats.total"
        :icon="SparklesIcon"
        tone="pk"
      />
    </div>

    <div class="report-toolbar mb-4">
      <div class="flex items-center gap-2.5 flex-wrap w-full lg:w-auto">
        <div class="inp-icon-wrap w-full sm:w-64">
          <span class="inp-icon-left">
            <MagnifyingGlassIcon aria-hidden="true" class="w-4 h-4" />
          </span>
          <label for="adm-comm-search" class="sr-only">Cari nomor commission atau customer</label>
          <input
            id="adm-comm-search"
            v-model="search"
            @input="debounceFilter"
            type="text"
            class="inp inp-icon !w-full h-[42px]"
            placeholder="Cari COM- / customer / deskripsi..."
          />
        </div>

        <div class="inp-icon-wrap w-full sm:w-52">
          <span class="inp-icon-left">
            <FunnelIcon aria-hidden="true" class="w-4 h-4" />
          </span>
          <label for="adm-comm-status" class="sr-only">Filter status commission</label>
          <select
            id="adm-comm-status"
            v-model="filterStatus"
            @change="applyFilter"
            class="inp inp-icon !w-full h-[42px] whitespace-nowrap"
          >
            <option value="">Semua Status</option>
            <option v-for="st in statusOptions" :key="st" :value="st">{{ commissionStatusLabel(st) }}</option>
          </select>
        </div>

        <div class="w-full sm:w-40">
          <label for="adm-comm-type" class="sr-only">Filter gaya ilustrasi</label>
          <select
            id="adm-comm-type"
            v-model="filterType"
            @change="applyFilter"
            class="inp !w-full h-[42px] whitespace-nowrap"
          >
            <option value="">Semua Gaya</option>
            <option value="chibi">Chibi</option>
            <option value="normal">Normal</option>
          </select>
        </div>

        <div class="w-full sm:w-44">
          <label for="adm-comm-usage" class="sr-only">Filter lisensi penggunaan</label>
          <select
            id="adm-comm-usage"
            v-model="filterUsage"
            @change="applyFilter"
            class="inp !w-full h-[42px] whitespace-nowrap"
          >
            <option value="">Semua Lisensi</option>
            <option value="personal">Personal Use</option>
            <option value="commercial">Commercial Use</option>
          </select>
        </div>

        <label
          class="inline-flex items-center gap-2 px-3 h-[42px] rounded-lg border border-white/10 bg-white/5 text-xs font-semibold text-gray-300 cursor-pointer"
        >
          <input type="checkbox" v-model="rushOnly" @change="applyFilter" class="accent-[#FF85A1]" />
          <span>In Rush ({{ stats.rush_pending }} pending)</span>
        </label>
      </div>

      <div
        class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-white/5 border border-white/10 text-xs sm:text-sm text-gray-300"
      >
        <PaintBrushIcon aria-hidden="true" class="w-4 h-4 adm-num shrink-0" />
        <span>Total: <strong class="font-mono adm-num">{{ commissions.total ?? (commissions.data?.length || 0) }}</strong> pengajuan</span>
      </div>
    </div>

    <div class="card overflow-x-auto mb-6">
      <AdminSectionHeading
        title="Daftar Pengajuan Commission"
        :icon="PaintBrushIcon"
        tone="bl"
        class="mb-4"
      />
      <table class="tbl">
        <thead>
          <tr>
            <th>Kode &amp; Tanggal</th>
            <th>Pelanggan</th>
            <th>Spesifikasi</th>
            <th>Harga Total</th>
            <th>Revisi &amp; Deadline</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="item in commissions.data" :key="item.id">
            <td>
              <span class="font-mono font-bold text-white block">{{ item.commission_number }}</span>
              <span class="text-xs text-gray-400">{{ formatDate(item.created_at) }}</span>
              <div class="flex flex-wrap gap-1 mt-1">
                <span v-if="item.is_rush" class="bdg bdg-pk">IN RUSH</span>
                <span v-if="item.usage_type === 'commercial'" class="bdg bdg-wa">COMMERCIAL</span>
              </div>
            </td>
            <td>
              <span class="font-semibold text-white block">{{ item.user?.name || '-' }}</span>
              <span class="text-xs text-gray-400 block">{{ item.delivery_contact || item.user?.email || '-' }}</span>
            </td>
            <td>
              <span class="font-semibold text-white block">
                {{ commissionTypeLabel(item.type) }} · {{ commissionStyleLabel(item.style) }}
              </span>
              <span class="text-xs text-gray-400 block">
                {{ commissionServiceLabel(item.service_type) }} · {{ item.person_count }} org · {{ commissionBackgroundLabel(item.background) }}
              </span>
              <span v-if="(item.reference_images || []).length > 0" class="text-[11px] font-mono adm-num">
                {{ item.reference_images.length }} foto referensi
              </span>
            </td>
            <td class="font-mono font-bold adm-num whitespace-nowrap">
              Rp {{ formatPrice(item.total_price) }}
            </td>
            <td class="whitespace-nowrap">
              <span class="font-mono text-xs text-white block">{{ item.revision_count }} / {{ item.max_revisions }} revisi</span>
              <span class="text-xs text-gray-400 block">
                {{ item.deadline_at ? 'Target: ' + formatDate(item.deadline_at) : (item.preferred_deadline ? 'Req: ' + formatDate(item.preferred_deadline) : 'Standar 7–10 hari') }}
              </span>
            </td>
            <td>
              <span class="bdg" :class="adminCommissionStatusBadgeClass(item.status)">
                {{ commissionStatusLabel(item.status) }}
              </span>
            </td>
            <td>
              <div class="flex items-center gap-1.5">
                <button
                  type="button"
                  class="btn-r !py-1.5 !px-3 !text-xs whitespace-nowrap"
                  @click="openReviewModal(item)"
                >
                  <PencilSquareIcon aria-hidden="true" class="w-4 h-4" />
                  <span>Tinjau</span>
                </button>
                <button
                  type="button"
                  class="btn-i"
                  @click="deleteTarget = item"
                  title="Hapus pengajuan"
                  :aria-label="'Hapus commission ' + item.commission_number"
                >
                  <TrashIcon aria-hidden="true" class="w-4 h-4 text-red-400" />
                </button>
              </div>
            </td>
          </tr>
          <tr v-if="!commissions.data || commissions.data.length === 0">
            <td colspan="7">
              <AdminEmptyState
                :icon="PaintBrushIcon"
                message="Belum ada pengajuan commission ditemukan"
                hint="Pengajuan custom commission dari pelanggan akan muncul di sini."
              />
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <AdminPagination v-if="commissions.links?.length > 3" :paginator="commissions" />

    <div v-if="activeItem" class="modal-overlay" @click.self="closeReviewModal">
      <div role="dialog" aria-modal="true" aria-labelledby="admCommModalTitle" class="modal-box !max-w-3xl">
        <div class="p-6 space-y-5">
          <div class="flex items-start justify-between gap-3 pb-3 border-b border-white/10">
            <div>
              <div class="flex items-center gap-2.5 flex-wrap">
                <h3 id="admCommModalTitle" class="font-display text-xl font-bold text-white uppercase">
                  Tinjau {{ activeItem.commission_number }}
                </h3>
                <span class="bdg" :class="adminCommissionStatusBadgeClass(activeItem.status)">
                  {{ commissionStatusLabel(activeItem.status) }}
                </span>
                <span v-if="activeItem.is_rush" class="bdg bdg-pk">IN RUSH +50%</span>
              </div>
              <p class="text-xs text-gray-400 mt-1">
                Pemohon: <strong class="text-white">{{ activeItem.user?.name }}</strong> ({{ activeItem.user?.email }}) · Diajukan {{ formatDate(activeItem.created_at) }}
              </p>
            </div>
            <button
              type="button"
              @click="closeReviewModal"
              aria-label="Tutup modal tinjau commission"
              class="text-gray-400 hover:text-white p-1.5 rounded-lg"
            >
              <XMarkIcon aria-hidden="true" class="w-5 h-5" />
            </button>
          </div>

          <div class="adm-subcard space-y-3">
            <div class="grid sm:grid-cols-3 gap-3 text-xs">
              <div><span class="text-gray-400 block">Gaya &amp; Paket</span><strong class="text-white">{{ commissionTypeLabel(activeItem.type) }} · {{ commissionStyleLabel(activeItem.style) }}</strong></div>
              <div><span class="text-gray-400 block">Kebutuhan Merch</span><strong class="text-white">{{ commissionServiceLabel(activeItem.service_type) }}</strong></div>
              <div><span class="text-gray-400 block">Lisensi Penggunaan</span><strong class="text-white">{{ commissionUsageLabel(activeItem.usage_type) }}</strong></div>
              <div><span class="text-gray-400 block">Karakter &amp; Latar</span><strong class="text-white">{{ activeItem.person_count }} org · {{ commissionBackgroundLabel(activeItem.background) }}</strong></div>
              <div><span class="text-gray-400 block">Kontak Delivery File</span><strong class="text-white">{{ activeItem.delivery_contact || '-' }}</strong></div>
              <div><span class="text-gray-400 block">Request Deadline</span><strong class="text-white">{{ activeItem.preferred_deadline ? formatDate(activeItem.preferred_deadline) : 'Standar 7–10 hari' }}</strong></div>
            </div>

            <div class="pt-2 border-t border-white/10">
              <span class="lbl">Deskripsi Request Pelanggan</span>
              <p class="text-sm text-gray-300 whitespace-pre-line">{{ activeItem.description }}</p>
            </div>

            <div v-if="activeItem.revision_notes" class="pt-2 border-t border-white/10">
              <span class="lbl adm-num">Permintaan Revisi Pelanggan</span>
              <p class="text-xs text-gray-300 whitespace-pre-line">{{ activeItem.revision_notes }}</p>
            </div>

            <div class="pt-2 border-t border-white/10">
              <div class="flex items-center justify-between gap-2 mb-2">
                <span class="lbl mb-0">Referensi Gambar ({{ (activeItem.reference_images || []).length }})</span>
                <span class="text-[11px] font-mono adm-num">Penyimpanan Lokal · Dilindungi Non-AI</span>
              </div>
              <div
                v-if="(activeItem.reference_images || []).length > 0"
                class="grid grid-cols-3 sm:grid-cols-5 gap-2.5"
              >
                <a
                  v-for="(img, idx) in activeItem.reference_images"
                  :key="'adm-ref-' + idx"
                  :href="resolveCommissionAssetUrl(img, activeItem.id, 'reference', idx)"
                  target="_blank"
                  rel="noopener"
                  class="aspect-square rounded-lg overflow-hidden border border-white/10 hover:border-[#89CFF0] block"
                >
                  <img
                    :src="resolveCommissionAssetUrl(img, activeItem.id, 'reference', idx)"
                    :alt="'Referensi ' + (idx + 1)"
                    class="w-full h-full object-cover"
                  />
                </a>
              </div>
              <p v-else class="text-xs text-gray-400">Tidak ada gambar referensi yang diunggah.</p>
            </div>
          </div>

          <form @submit.prevent="submitReview" class="space-y-4">
            <div>
              <span class="lbl">Aksi Cepat Status</span>
              <div class="flex flex-wrap gap-2">
                <button
                  type="button"
                  @click="reviewForm.status = 'accepted'"
                  class="btn-g !py-1.5 !px-3 !text-xs">Setujui (ACC)</button>
                <button
                  type="button"
                  @click="reviewForm.status = 'in_progress'"
                  class="btn-g !py-1.5 !px-3 !text-xs">Mulai Dikerjakan</button>
                <button
                  type="button"
                  @click="reviewForm.status = 'revision'"
                  class="btn-g !py-1.5 !px-3 !text-xs">Minta Revisi</button>
                <button
                  type="button"
                  @click="reviewForm.status = 'completed'"
                  class="btn-g !py-1.5 !px-3 !text-xs">Tandai Selesai</button>
                <button
                  type="button"
                  @click="reviewForm.status = 'cancelled'"
                  class="btn-g !py-1.5 !px-3 !text-xs text-red-400">Tolak / Batalkan</button>
              </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-3.5">
              <div>
                <label for="adm-rev-status" class="lbl">Status Commission *</label>
                <select id="adm-rev-status" v-model="reviewForm.status" class="inp" required>
                  <option v-for="st in statusOptions" :key="st" :value="st">{{ commissionStatusLabel(st) }}</option>
                </select>
                <p v-if="reviewForm.errors.status" class="text-xs text-red-400 mt-1">{{ reviewForm.errors.status }}</p>
              </div>

              <div>
                <label for="adm-rev-price" class="lbl">Harga Final (Rp) *</label>
                <input
                  id="adm-rev-price"
                  v-model.number="reviewForm.total_price"
                  type="number"
                  min="0"
                  class="inp font-mono"
                  :class="{ '!border-red-500': reviewForm.errors.total_price }"
                  required
                />
                <p v-if="activeItem.usage_type === 'commercial'" class="text-[11px] text-gray-400 mt-1">
                  Pengajuan Commercial Use — sesuaikan tarif final sesuai kesepakatan.
                </p>
                <p
                  v-if="reviewForm.errors.total_price"
                  class="text-xs text-red-400 mt-1"
                >
                  {{ reviewForm.errors.total_price }}
                </p>
              </div>

              <div>
                <label for="adm-rev-deadline" class="lbl">Target Deadline Pengerjaan</label>
                <input id="adm-rev-deadline" v-model="reviewForm.deadline_at" type="date" class="inp" />
                <p
                  v-if="reviewForm.errors.deadline_at"
                  class="text-xs text-red-400 mt-1"
                >
                  {{ reviewForm.errors.deadline_at }}
                </p>
              </div>

              <div class="grid grid-cols-2 gap-2.5">
                <div>
                  <label for="adm-rev-count" class="lbl">Revisi Terpakai</label>
                  <input
                    id="adm-rev-count"
                    v-model.number="reviewForm.revision_count"
                    type="number"
                    min="0"
                    max="20"
                    class="inp font-mono"
                  />
                </div>
                <div>
                  <label for="adm-rev-max" class="lbl">Maks. Revisi</label>
                  <input
                    id="adm-rev-max"
                    v-model.number="reviewForm.max_revisions"
                    type="number"
                    min="1"
                    max="20"
                    class="inp font-mono"
                  />
                </div>
              </div>
            </div>

            <div>
              <label for="adm-rev-notes" class="lbl">Catatan untuk Pelanggan (Invoice / DP / Revisi / Link Drive)</label>
              <textarea
                id="adm-rev-notes"
                v-model="reviewForm.admin_notes"
                rows="3"
                class="inp"
                placeholder="Contoh: Disetujui! Silakan lakukan DP 50% (Rp ...) via QRIS/BCA dan cek preview sketsa awal..."
              ></textarea>
              <p v-if="reviewForm.errors.admin_notes" class="text-xs text-red-400 mt-1">
                {{ reviewForm.errors.admin_notes }}
              </p>
            </div>

            <div>
              <label for="adm-res-files" class="lbl">Unggah Preview / Hasil Karya (maks. 5 file)</label>
              <input
                id="adm-res-files"
                type="file"
                multiple
                accept="image/jpeg,image/png,image/webp,image/gif"
                @change="handleResultFiles"
                class="inp"
              />
              <p
                v-if="reviewForm.errors.result_images"
                class="text-xs text-red-400 mt-1"
              >
                {{ reviewForm.errors.result_images }}
              </p>

              <div v-if="(activeItem.result_images || []).length > 0" class="mt-3">
                <span class="text-xs text-gray-400 block mb-2">File Hasil Tersimpan (klik Hapus jika ingin mengganti):</span>
                <div class="grid grid-cols-3 sm:grid-cols-5 gap-2.5">
                  <div
                    v-for="(img, idx) in activeItem.result_images"
                    :key="'existing-res-' + idx"
                    class="relative aspect-square rounded-lg overflow-hidden border"
                    :class="reviewForm.remove_result_images.includes(img) ? 'border-red-500 opacity-45' : 'border-emerald-500/40'"
                  >
                    <img
                      :src="resolveCommissionAssetUrl(img, activeItem.id, 'result', idx)"
                      :alt="'Hasil tersimpan ' + (idx + 1)"
                      class="w-full h-full object-cover"
                    />
                    <button
                      type="button"
                      @click="toggleRemoveExistingResult(img)"
                      class="absolute bottom-1 right-1 px-2 py-0.5 rounded bg-black/75 text-white keep-white text-[10px] font-bold"
                    >
                      {{ reviewForm.remove_result_images.includes(img) ? 'Batal' : 'Hapus' }}
                    </button>
                  </div>
                </div>
              </div>
            </div>

            <div class="flex justify-end gap-2.5 pt-3 border-t border-white/10">
              <button type="button" class="btn-g" @click="closeReviewModal">Batal</button>
              <button type="submit" class="btn-r" :disabled="reviewForm.processing">
                {{ reviewForm.processing ? 'Menyimpan...' : 'Simpan Tinjauan Commission' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div v-if="deleteTarget" class="modal-overlay" @click.self="deleteTarget = null">
      <div role="dialog" aria-modal="true" aria-labelledby="admDeleteCommTitle" class="modal-box max-w-md">
        <div class="p-6 space-y-4">
          <h3 id="admDeleteCommTitle" class="font-display text-lg font-bold text-white uppercase">Hapus Commission?</h3>
          <p class="text-sm text-gray-300">
            Data pengajuan <strong class="font-mono text-white">{{ deleteTarget.commission_number }}</strong> beserta gambar referensi dan hasilnya akan dihapus permanen.
          </p>
          <div class="flex justify-end gap-2.5 pt-2">
            <button type="button" class="btn-g" @click="deleteTarget = null">Batal</button>
            <button type="button" class="btn-r" @click="executeDelete">Hapus Permanen</button>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import AdminStatCard from '@/Components/AdminStatCard.vue';
import AdminSectionHeading from '@/Components/AdminSectionHeading.vue';
import AdminEmptyState from '@/Components/AdminEmptyState.vue';
import AdminPagination from '@/Components/AdminPagination.vue';
import { useEscapeKey } from '@/composables/useEscapeKey';
import {
  adminCommissionStatusBadgeClass,
  commissionStatusLabel,
  commissionTypeLabel,
  commissionStyleLabel,
  commissionUsageLabel,
  commissionBackgroundLabel,
  commissionServiceLabel,
  resolveCommissionAssetUrl,
} from '@/utils/commissionStatus';
import {
  CheckBadgeIcon,
  ClockIcon,
  FunnelIcon,
  MagnifyingGlassIcon,
  PaintBrushIcon,
  PencilSquareIcon,
  SparklesIcon,
  TrashIcon,
  XMarkIcon,
} from '@heroicons/vue/24/outline';
import { debounce } from '@/utils/debounce';
import { formatPrice as formatNumber, formatOptionalDate as formatDate } from '@/utils/format';

const props = defineProps({
  commissions: Object,
  stats: Object,
  filters: Object,
  statusOptions: Array,
  services: Array,
  backgrounds: Array,
});

const search = ref(props.filters?.search || '');
const filterStatus = ref(props.filters?.status || '');
const filterType = ref(props.filters?.type || '');
const filterUsage = ref(props.filters?.usage_type || '');
const rushOnly = ref(Boolean(props.filters?.rush_only));

const activeItem = ref(null);
const deleteTarget = ref(null);

const closeReviewModal = () => {
  activeItem.value = null;
};

useEscapeKey(() => !!activeItem.value, closeReviewModal);
useEscapeKey(
  () => !!deleteTarget.value,
  () => {
    deleteTarget.value = null;
  },
);

const reviewForm = useForm({
  status: 'pending',
  total_price: 0,
  revision_count: 0,
  max_revisions: 3,
  deadline_at: '',
  admin_notes: '',
  remove_result_images: [],
  result_images: [],
});

const applyFilter = () => {
  router.get(
    route('admin.commissions.index'),
    {
      search: search.value || undefined,
      status: filterStatus.value || undefined,
      type: filterType.value || undefined,
      usage_type: filterUsage.value || undefined,
      rush_only: rushOnly.value ? 1 : undefined,
    },
    { preserveState: true, replace: true },
  );
};

const debounceFilter = debounce(applyFilter, 300);

const openReviewModal = (item) => {
  activeItem.value = item;
  reviewForm.status = item.status;
  reviewForm.total_price = Number(item.total_price || 0);
  reviewForm.revision_count = Number(item.revision_count || 0);
  reviewForm.max_revisions = Number(item.max_revisions || 3);
  reviewForm.deadline_at = item.deadline_at
    ? String(item.deadline_at).slice(0, 10)
    : item.preferred_deadline
      ? String(item.preferred_deadline).slice(0, 10)
      : '';
  reviewForm.admin_notes = item.admin_notes || '';
  reviewForm.remove_result_images = [];
  reviewForm.result_images = [];
  reviewForm.clearErrors();
};

const handleResultFiles = (e) => {
  reviewForm.result_images = Array.from(e.target.files || []).slice(0, 5);
};

const toggleRemoveExistingResult = (path) => {
  const idx = reviewForm.remove_result_images.indexOf(path);
  if (idx >= 0) {
    reviewForm.remove_result_images.splice(idx, 1);
  } else {
    reviewForm.remove_result_images.push(path);
  }
};

const submitReview = () => {
  if (!activeItem.value) return;
  reviewForm
    .transform((data) => ({
      ...data,
      _method: 'put',
    }))
    .post(route('admin.commissions.update', activeItem.value.id), {
      forceFormData: true,
      preserveScroll: true,
      onSuccess: () => {
        closeReviewModal();
      },
    });
};

const executeDelete = () => {
  if (!deleteTarget.value) return;
  const id = deleteTarget.value.id;
  deleteTarget.value = null;
  router.delete(route('admin.commissions.destroy', id), { preserveScroll: true });
};

const formatPrice = (value) => formatNumber(Number(value || 0));
</script>
