<template>
  <AdminLayout title="Notifikasi">
    <Head title="Notifikasi" />

    <div class="report-toolbar mb-5">
      <div
        class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/5 border border-white/10 text-sm font-medium text-gray-300"
      >
        <BellAlertIcon aria-hidden="true" class="w-4 h-4 adm-num shrink-0" />
        <span><span class="font-mono font-bold adm-num">{{ unreadCount }}</span> belum dibaca</span>
      </div>
      <button type="button" class="btn-g" :disabled="!unreadCount" @click="markAllRead">
        <CheckCircleIcon aria-hidden="true" class="w-4 h-4" />
        <span>Tandai Semua Dibaca</span>
      </button>
    </div>

    <div class="space-y-3">
      <div
        v-for="n in notifications"
        :key="n.id"
        class="card flex gap-4 items-start"
        :class="{ 'opacity-55': n.read }"
      >
        <div
          class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0"
          :class="notificationToneClass(n.type)"
        >
          <ShoppingBagIcon v-if="n.type === 'order'" aria-hidden="true" class="w-5 h-5" />
          <CreditCardIcon v-else-if="n.type === 'payment'" aria-hidden="true" class="w-5 h-5" />
          <ArchiveBoxIcon v-else-if="n.type === 'stock'" aria-hidden="true" class="w-5 h-5" />
          <TruckIcon v-else-if="n.type === 'shipping'" aria-hidden="true" class="w-5 h-5" />
          <PaintBrushIcon v-else-if="n.type === 'commission'" aria-hidden="true" class="w-5 h-5" />
          <ExclamationTriangleIcon v-else-if="n.type === 'alert'" aria-hidden="true" class="w-5 h-5" />
          <BellIcon v-else aria-hidden="true" class="w-5 h-5" />
        </div>
        <div class="flex-1">
          <p class="text-sm sm:text-base font-semibold text-white">{{ n.message }}</p>
          <p class="text-xs sm:text-sm mt-1 text-gray-400">{{ formatDateTime(n.time) }}</p>
        </div>
        <span v-if="!n.read" class="bdg bdg-pk flex-shrink-0">Baru</span>
      </div>

      <div v-if="!notifications.length" class="card">
        <AdminEmptyState :icon="BellIcon" message="Tidak ada notifikasi" />
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { Head, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import AdminEmptyState from '@/Components/AdminEmptyState.vue';
import {
  ArchiveBoxIcon,
  BellAlertIcon,
  BellIcon,
  CheckCircleIcon,
  CreditCardIcon,
  ExclamationTriangleIcon,
  PaintBrushIcon,
  ShoppingBagIcon,
  TruckIcon,
} from '@heroicons/vue/24/outline';

const notificationToneClass = (type) => {
  const map = {
    order: 'bdg-bl',
    payment: 'bdg-ok',
    stock: 'bdg-wa',
    shipping: 'bdg-in',
    commission: 'bdg-pk',
    alert: 'bdg-er',
  };
  return map[type] || 'bdg-bl';
};

const props = defineProps({
  notifications: Array,
  unreadCount: Number,
});

const formatDateTime = (d) => {
  if (!d) return '-';
  const dt = new Date(d);
  return (
    dt.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }) +
    ' ' +
    dt.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })
  );
};

const markAllRead = () => {
  router.patch(route('admin.notifications.read'), {}, { preserveScroll: true });
};
</script>
