<template>
  <AdminLayout title="Notifikasi">
    <Head title="Notifikasi" />

    <!-- Toolbar -->
    <div class="report-toolbar mb-4">
      <p class="text-xs" style="color:var(--ow)">{{ unreadCount }} belum dibaca</p>
      <button class="btn-g" @click="markAllRead">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        Tandai Semua Dibaca
      </button>
    </div>

    <!-- Notification List -->
    <div class="space-y-2">
      <div v-for="n in notifications" :key="n.id"
        class="card flex gap-3 items-start"
        :class="{ 'opacity-50': n.read }">
        <div class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0"
          style="background:linear-gradient(135deg, rgba(137,207,240,.14), rgba(255,133,161,.14))">
          <component :is="'span'" class="text-sm" style="color:var(--pk)">
            {{ notifIcon(n.type) }}
          </component>
        </div>
        <div class="flex-1">
          <p class="text-xs font-semibold" style="color:var(--wh)">{{ n.message }}</p>
          <p class="text-[10px] mt-0.5" style="color:var(--ow)">{{ formatDateTime(n.time) }}</p>
        </div>
        <span v-if="!n.read" class="bdg bdg-pk flex-shrink-0">Baru</span>
      </div>

      <div v-if="!notifications.length" class="card py-12 text-center">
        <p class="text-sm" style="color:var(--ow);opacity:.5">Tidak ada notifikasi</p>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { Head, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
  notifications: Array,
  unreadCount: Number,
});

const notifIcon = (type) => {
  const icons = { order: '🛒', payment: '💳', stock: '📦', shipping: '🚚', alert: '⚠️' };
  return icons[type] || '🔔';
};

const formatDateTime = (d) => {
  if (!d) return '-';
  const dt = new Date(d);
  return dt.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }) + ' ' +
    dt.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
};

const markAllRead = () => {
  // In a real app, this would call the backend
  // For now, reload the page
  router.reload();
};
</script>
