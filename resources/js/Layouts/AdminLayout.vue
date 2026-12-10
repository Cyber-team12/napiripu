<template>
  <div class="min-h-screen flex admin-shell" :class="{ 'admin-light': theme === 'light' }">
    <!-- Mobile Sidebar Backdrop -->
    <button
      v-if="sidebarOpen"
      type="button"
      aria-label="Tutup menu navigasi"
      @click="sidebarOpen = false"
      class="fixed inset-0 z-40 bg-black/50 md:hidden cursor-default"
    ></button>

    <!-- Sidebar -->
    <aside
      aria-label="Navigasi Panel Admin"
      class="admin-sidebar flex flex-col md:translate-x-0"
      :class="{ '-translate-x-full': !sidebarOpen, 'translate-x-0': sidebarOpen }"
      ref="sidebar"
    >
      <!-- Logo -->
      <div class="px-5 py-5 border-b border-white/10">
        <Link :href="route('admin.dashboard')" class="flex items-center gap-2.5">
          <span class="text-xl font-bold font-display gradient-text tracking-tight">NAPIRIPU</span>
          <span class="text-xs px-2.5 py-0.5 rounded-full font-mono font-bold tracking-wider"
                :class="theme === 'light' ? 'bg-sky-100 text-sky-700' : 'bg-[#89CFF0]/20 text-[#89CFF0]'">
            ADMIN
          </span>
        </Link>
      </div>

      <!-- Menu -->
      <nav class="flex-1 px-3 py-4 space-y-1.5 overflow-y-auto" aria-label="Menu Admin">
        <Link v-for="item in menuItems" :key="item.route" :href="route(item.route)"
          class="sidebar-item"
          :class="{ active: isActive(item.route) }"
          :aria-current="isActive(item.route) ? 'page' : undefined">
          <svg aria-hidden="true" class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
            <path v-for="(d, idx) in item.paths" :key="idx" stroke-linecap="round" stroke-linejoin="round" :d="d" />
          </svg>
          <span class="text-[15px] font-medium">{{ item.label }}</span>
          <span v-if="item.badge" class="ml-auto text-xs bg-red-500 text-white keep-white px-2 py-0.5 rounded-full font-mono tabular-nums">{{ item.badge }}</span>
        </Link>
      </nav>

      <!-- User Info -->
      <div class="p-4 border-t border-white/10">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-full bg-gradient-to-r from-[#89CFF0] to-[#FF85A1] text-[#060d17] keep-dark-text flex items-center justify-center text-base font-bold flex-shrink-0 shadow">
            {{ $page.props.auth.user?.name?.charAt(0)?.toUpperCase() || 'A' }}
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-sm font-semibold text-white truncate">{{ $page.props.auth.user?.name || 'Admin' }}</p>
            <p class="text-xs text-gray-400">Administrator</p>
          </div>
          <button
            type="button"
            @click="logout"
            aria-label="Keluar dari akun admin"
            title="Logout"
            class="p-2 rounded-lg hover:bg-white/10 text-gray-400 hover:text-red-500 transition"
          >
            <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
          </button>
        </div>
      </div>
    </aside>

    <!-- Main Area -->
    <div class="admin-main flex flex-col">
      <!-- Header -->
      <header class="glass admin-header sticky top-0 z-30 px-6 py-3.5 flex items-center justify-between gap-4">
        <div class="flex items-center gap-4">
          <button
            type="button"
            @click="sidebarOpen = !sidebarOpen"
            aria-label="Buka atau tutup menu navigasi"
            :aria-expanded="sidebarOpen"
            class="md:hidden p-2 rounded-md hover:bg-white/10 transition-colors duration-150"
          >
            <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
          </button>
          <h1 class="text-xl sm:text-2xl font-bold font-display text-white tracking-tight">{{ title }}</h1>
        </div>

        <div class="flex items-center gap-3">
          <!-- Light / Dark Theme Toggle (Default: Dark) -->
          <button @click="toggleTheme"
                  type="button"
                  id="adminThemeToggle"
                  class="btn-g !py-1.5 !px-3.5 text-sm font-semibold rounded-xl flex items-center gap-2 transition"
                  :title="theme === 'dark' ? 'Ubah ke Mode Terang' : 'Ubah ke Mode Gelap'">
            <svg v-if="theme === 'dark'" aria-hidden="true" class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <circle cx="12" cy="12" r="4"/>
              <path d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32 1.41 1.41M2 12h2m16 0h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>
            </svg>
            <svg v-else aria-hidden="true" class="w-4 h-4 text-sky-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>
            </svg>
            <span>{{ theme === 'dark' ? 'Mode Terang' : 'Mode Gelap' }}</span>
          </button>

          <Link :href="route('home')" class="text-sm font-medium text-gray-300 hover:text-[#89CFF0] transition flex items-center gap-1.5 px-2.5 py-1 rounded-lg hover:bg-white/5" target="_blank">
            <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            <span>Lihat Toko</span>
          </Link>
        </div>
      </header>

      <!-- Content -->
      <main class="flex-1 p-6">
        <slot />
      </main>
    </div>

    <!-- Flash Messages -->
    <Transition name="slide-up">
      <div v-if="$page.props.flash.success" role="status" class="fixed bottom-6 right-6 z-50 glass rounded-xl px-6 py-3.5 border-l-4 border-green-500 text-sm font-medium max-w-sm shadow-xl flex items-center gap-2.5">
        <svg aria-hidden="true" class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
        </svg>
        <span>{{ $page.props.flash.success }}</span>
      </div>
    </Transition>
    <Transition name="slide-up">
      <div v-if="$page.props.flash.error" role="alert" class="fixed bottom-6 right-6 z-50 glass rounded-xl px-6 py-3.5 border-l-4 border-red-500 text-sm font-medium text-red-300 max-w-sm shadow-xl flex items-center gap-2.5">
        <svg aria-hidden="true" class="w-4 h-4 text-red-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" />
        </svg>
        <span>{{ $page.props.flash.error }}</span>
      </div>
    </Transition>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { useEscapeKey } from '@/composables/useEscapeKey';

const props = defineProps({
  title: { type: String, default: 'Dashboard' },
});

const page = usePage();
const sidebarOpen = ref(false);
const theme = ref('dark');

useEscapeKey(() => sidebarOpen.value, () => {
  sidebarOpen.value = false;
});

const applyRootThemeClass = (val) => {
  document.documentElement.classList.toggle('admin-light-root', val === 'light');
};

const toggleTheme = () => {
  theme.value = theme.value === 'dark' ? 'light' : 'dark';
  try {
    localStorage.setItem('napiripu_admin_theme', theme.value);
  } catch (e) {}
  applyRootThemeClass(theme.value);
};

onMounted(() => {
  try {
    const saved = localStorage.getItem('napiripu_admin_theme');
    if (saved === 'light' || saved === 'dark') {
      theme.value = saved;
    }
  } catch (e) {}
  applyRootThemeClass(theme.value);
});

onUnmounted(() => {
  document.documentElement.classList.remove('admin-light-root');
});

const menuItems = [
  { route: 'admin.dashboard', label: 'Dashboard', paths: ['M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z'] },
  { route: 'admin.products.index', label: 'Produk', paths: ['M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'] },
  { route: 'admin.inventory.index', label: 'Inventory', paths: ['M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'] },
  { route: 'admin.orders.index', label: 'Pesanan', paths: ['M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'] },
  { route: 'admin.payments.index', label: 'Verifikasi Bayar', paths: ['M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z'] },
  { route: 'admin.shipping.index', label: 'Pengiriman', paths: ['M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0'] },
  { route: 'admin.customers.index', label: 'Customer', paths: ['M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'] },
  { route: 'admin.promotions.index', label: 'Promosi', paths: ['M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z'] },
  { route: 'admin.notifications.index', label: 'Notifikasi', paths: ['M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9'] },
  { route: 'admin.analytics.index', label: 'Analisis Penjualan', paths: ['M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'] },
  { route: 'admin.settings.index', label: 'Pengaturan', paths: ['M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-.426-1.756-.426-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z', 'M15 12a3 3 0 11-6 0 3 3 0 016 0z'] },
];

const isActive = (routeName) => {
  return route().current(routeName) || route().current(routeName + '.*');
};

const logout = () => {
  router.post(route('logout'));
};
</script>

<style scoped>
.sidebar-item {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.72rem 0.85rem;
  border-radius: 0.6rem;
  color: #cbd5e1;
  transition: all 0.2s;
}
.sidebar-item:hover {
  color: #fff;
  background: rgba(255, 255, 255, 0.09);
}
.sidebar-item.active {
  color: #fff;
  background: rgba(137, 207, 240, 0.14);
  border-left: 3px solid #89CFF0;
  font-weight: 600;
}
.sidebar-item.active svg {
  color: #89CFF0;
}

.admin-light .sidebar-item {
  color: #475569;
}
.admin-light .sidebar-item:hover {
  color: #0f172a;
  background: #f1f5f9;
}
.admin-light .sidebar-item.active {
  color: #0369a1;
  background: #e0f2fe;
  border-left: 3px solid #0284c7;
  font-weight: 600;
}
.admin-light .sidebar-item.active svg {
  color: #0284c7;
}

.slide-up-enter-active, .slide-up-leave-active {
  transition: all 0.3s ease;
}
.slide-up-enter-from, .slide-up-leave-to {
  opacity: 0;
  transform: translateY(20px);
}
</style>
