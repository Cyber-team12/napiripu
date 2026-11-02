<template>
  <CustomerLayout>
    <Head title="Lacak Pesanan" />
    <section class="py-8 px-4">
      <div class="max-w-2xl mx-auto">
        <Link :href="route('orders.show', order.id)" class="text-sm text-[#89CFF0] hover:underline mb-4 inline-block">← Kembali ke Detail</Link>
        <div class="glass rounded-xl p-6 mb-6">
          <h1 class="text-xl font-bold font-display text-white mb-2">📍 Lacak Pesanan</h1>
          <p class="text-sm text-gray-400">{{ order.order_number }}</p>
        </div>

        <div class="glass rounded-xl p-6">
          <div v-if="order.shipment" class="space-y-2 mb-6">
            <p class="text-sm text-gray-400">Kurir: <span class="text-white font-semibold">{{ order.shipment.courier_code?.toUpperCase() }}</span></p>
            <p class="text-sm text-gray-400">Resi: <span class="text-[#89CFF0] font-mono">{{ order.shipment.tracking_number || 'Belum tersedia' }}</span></p>
          </div>

          <!-- Timeline -->
          <div class="relative pl-8 space-y-6">
            <div v-for="(step, i) in trackingSteps" :key="i" class="relative">
              <div class="absolute -left-8 top-0.5 w-5 h-5 rounded-full border-2 flex items-center justify-center"
                :class="i <= currentStep ? 'border-[#89CFF0] bg-[#89CFF0]/20' : 'border-gray-600 bg-transparent'">
                <div v-if="i <= currentStep" class="w-2 h-2 rounded-full bg-[#89CFF0]"></div>
              </div>
              <div v-if="i < trackingSteps.length - 1" class="absolute -left-[18px] top-6 w-0.5 h-full" :class="i < currentStep ? 'bg-[#89CFF0]' : 'bg-gray-700'"></div>
              <div>
                <p class="text-sm font-semibold" :class="i <= currentStep ? 'text-white' : 'text-gray-500'">{{ step.label }}</p>
                <p class="text-xs text-gray-400">{{ step.desc }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </CustomerLayout>
</template>

<script setup>
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import CustomerLayout from '@/Layouts/CustomerLayout.vue';
const props = defineProps({ order: Object });

const trackingSteps = [
  { label: 'Pesanan Dibuat', desc: 'Pesanan sedang menunggu konfirmasi' },
  { label: 'Dikonfirmasi', desc: 'Pembayaran telah diverifikasi' },
  { label: 'Diproses', desc: 'Pesanan sedang dikemas' },
  { label: 'Dikirim', desc: 'Paket dalam perjalanan' },
  { label: 'Diterima', desc: 'Paket telah sampai tujuan' },
];

const statusMap = { pending: 0, confirmed: 1, processing: 2, shipped: 3, delivered: 4, completed: 4 };
const currentStep = computed(() => statusMap[props.order.status] ?? 0);
</script>
