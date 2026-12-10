<template>
  <AdminLayout title="Notifikasi">
    <Head title="Notifikasi" />

    <!-- Toolbar -->
    <div class="report-toolbar mb-5">
      <p class="text-sm font-medium text-gray-300">
        <span class="font-mono font-bold adm-num">{{ unreadCount }}</span> belum dibaca
      </p>
      <button class="btn-g" @click="markAllRead">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        Tandai Semua Dibaca
      </button>
    </div>

    <!-- Notification List -->
    <div class="space-y-3">
      <div v-for="n in notifications" :key="n.id"
        class="card flex gap-4 items-start"
        :class="{ 'opacity-55': n.read }">
        <div class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0 bg-white/10 adm-num">
          <svg v-if="n.type === 'order'" aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
          <svg v-else-if="n.type === 'payment'" aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
          <svg v-else-if="n.type === 'stock'" aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
          <svg v-else-if="n.type === 'shipping'" aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/></svg>
          <svg v-else-if="n.type === 'alert'" aria-hidden="true" class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
          <svg v-else aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
        </div>
        <div class="flex-1">
          <p class="text-sm sm:text-base font-semibold text-white">{{ n.message }}</p>
          <p class="text-xs sm:text-sm mt-1 text-gray-400">{{ formatDateTime(n.time) }}</p>
        </div>
        <span v-if="!n.read" class="bdg bdg-pk flex-shrink-0">Baru</span>
      </div>

      <div v-if="!notifications.length" class="card py-12 text-center">
        <p class="text-base text-gray-400">Tidak ada notifikasi</p>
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
