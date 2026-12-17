<template>
  <div class="flex items-center gap-2.5 min-w-0">
    <span
      v-if="icon"
      class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0"
      :class="toneClass"
    >
      <component :is="icon" class="w-4 h-4" aria-hidden="true" />
    </span>
    <div class="min-w-0">
      <p class="section-kicker !mb-0 truncate">{{ title }}</p>
      <p v-if="subtitle" class="text-xs text-gray-400 mt-0.5 truncate">{{ subtitle }}</p>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  title: { type: String, required: true },
  subtitle: { type: String, default: '' },
  icon: { type: [Object, Function], default: null },
  tone: { type: String, default: 'bl' },
});

const toneMap = {
  bl: 'bdg-bl',
  ok: 'bdg-ok',
  wa: 'bdg-wa',
  er: 'bdg-er',
  pk: 'bdg-pk',
  in: 'bdg-in',
  pu: 'bdg-pu',
};

const toneClass = computed(() => toneMap[props.tone] || 'bdg-bl');
</script>
