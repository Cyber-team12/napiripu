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
          <component :is="item.icon" aria-hidden="true" class="w-5 h-5 shrink-0" />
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
            <ArrowRightOnRectangleIcon aria-hidden="true" class="w-5 h-5" />
          </button>
        </div>
      </div>
    </aside>

    <!-- Main Area -->
    <div class="admin-main flex flex-col">
      <!-- Header -->
      <header class="glass admin-header sticky top-0 z-30 px-6 py-3.5 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3.5 min-w-0">
          <button
            type="button"
            @click="sidebarOpen = !sidebarOpen"
            aria-label="Buka atau tutup menu navigasi"
            :aria-expanded="sidebarOpen"
            class="md:hidden p-2 rounded-md hover:bg-white/10 transition-colors duration-150"
          >
            <Bars3Icon aria-hidden="true" class="w-5 h-5" />
          </button>
          <span class="w-9 h-9 rounded-xl bdg-bl flex items-center justify-center shrink-0">
            <component :is="headerIcon" aria-hidden="true" class="w-5 h-5" />
          </span>
          <h1 class="text-xl sm:text-2xl font-bold font-display text-white tracking-tight truncate">{{ title }}</h1>
        </div>

        <div class="flex items-center gap-3">
          <!-- Light / Dark Theme Toggle (Default: Dark) -->
          <button @click="toggleTheme"
                  type="button"
                  id="adminThemeToggle"
                  class="btn-g !py-1.5 !px-3.5 text-sm font-semibold rounded-xl flex items-center gap-2 transition"
                  :title="theme === 'dark' ? 'Ubah ke Mode Terang' : 'Ubah ke Mode Gelap'">
            <SunIcon v-if="theme === 'dark'" aria-hidden="true" class="w-4 h-4 text-amber-300" />
            <MoonIcon v-else aria-hidden="true" class="w-4 h-4 text-sky-700" />
            <span>{{ theme === 'dark' ? 'Mode Terang' : 'Mode Gelap' }}</span>
          </button>

          <Link :href="route('home')" class="text-sm font-medium text-gray-300 hover:text-[#89CFF0] transition flex items-center gap-1.5 px-2.5 py-1 rounded-lg hover:bg-white/5" target="_blank">
            <ArrowTopRightOnSquareIcon aria-hidden="true" class="w-4 h-4" />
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
      <div v-if="$page.props.flash.success" role="status" class="fixed bottom-6 right-6 z-50 glass rounded-xl px-6 py-3.5 border-l-4 border-green-500 text-sm font-medium text-white max-w-sm shadow-xl flex items-center gap-2.5">
        <CheckCircleIcon aria-hidden="true" class="w-5 h-5 text-emerald-400 shrink-0" />
        <span>{{ $page.props.flash.success }}</span>
      </div>
    </Transition>
    <Transition name="slide-up">
      <div v-if="$page.props.flash.error" role="alert" class="fixed bottom-6 right-6 z-50 glass rounded-xl px-6 py-3.5 border-l-4 border-red-500 text-sm font-medium text-red-300 max-w-sm shadow-xl flex items-center gap-2.5">
        <ExclamationTriangleIcon aria-hidden="true" class="w-5 h-5 text-red-400 shrink-0" />
        <span>{{ $page.props.flash.error }}</span>
      </div>
    </Transition>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { useEscapeKey } from '@/composables/useEscapeKey';
import {
  ArchiveBoxIcon,
  ArrowRightOnRectangleIcon,
  ArrowTopRightOnSquareIcon,
  Bars3Icon,
  BellIcon,
  ChartBarIcon,
  CheckCircleIcon,
  ClipboardDocumentListIcon,
  Cog6ToothIcon,
  CreditCardIcon,
  CubeIcon,
  ExclamationTriangleIcon,
  MoonIcon,
  PaintBrushIcon,
  Squares2X2Icon,
  SunIcon,
  TagIcon,
  TruckIcon,
  UsersIcon,
} from '@heroicons/vue/24/outline';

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
  if (typeof document !== 'undefined') {
    document.documentElement.removeAttribute('data-theme');
  }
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

const menuItems = computed(() => [
  { route: 'admin.dashboard', label: 'Dashboard', icon: Squares2X2Icon },
  { route: 'admin.products.index', label: 'Produk', icon: CubeIcon },
  { route: 'admin.inventory.index', label: 'Inventory', icon: ArchiveBoxIcon },
  { route: 'admin.orders.index', label: 'Pesanan', icon: ClipboardDocumentListIcon },
  {
    route: 'admin.commissions.index',
    label: 'Commission',
    icon: PaintBrushIcon,
    badge: page.props.pendingCommissionsCount > 0 ? page.props.pendingCommissionsCount : null,
  },
  { route: 'admin.payments.index', label: 'Verifikasi Bayar', icon: CreditCardIcon },
  { route: 'admin.shipping.index', label: 'Pengiriman', icon: TruckIcon },
  { route: 'admin.customers.index', label: 'Customer', icon: UsersIcon },
  { route: 'admin.promotions.index', label: 'Promosi', icon: TagIcon },
  { route: 'admin.notifications.index', label: 'Notifikasi', icon: BellIcon },
  { route: 'admin.analytics.index', label: 'Analisis Penjualan', icon: ChartBarIcon },
  { route: 'admin.settings.index', label: 'Pengaturan', icon: Cog6ToothIcon },
]);

const isActive = (routeName) => {
  return route().current(routeName) || route().current(routeName + '.*');
};

const headerIcon = computed(() => {
  const activeItem = menuItems.value.find((item) => isActive(item.route));
  return activeItem?.icon || Squares2X2Icon;
});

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
