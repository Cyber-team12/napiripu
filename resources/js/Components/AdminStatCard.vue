<template>
  <div class="card relative">
    <div class="gl absolute top-0 left-[14px] right-[14px]"></div>
    <div class="flex items-start justify-between gap-3">
      <div class="min-w-0 flex-1">
        <p class="stat-label leading-snug break-words">{{ label }}</p>
        <p class="font-display font-bold mt-1.5 leading-tight" :class="valueClass" :title="title || undefined">
          <slot>{{ value }}</slot>
        </p>
        <div v-if="$slots.hint || hint" class="text-xs text-gray-400 mt-1.5">
          <slot name="hint">{{ hint }}</slot>
        </div>
      </div>
      <span
        v-if="icon"
        class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 border border-white/10"
        :class="toneClass"
      >
        <component :is="icon" class="w-5 h-5" aria-hidden="true" />
      </span>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  label: { type: String, required: true },
  value: { type: [String, Number], default: '' },
  hint: { type: String, default: '' },
  icon: { type: [Object, Function], default: null },
  tone: { type: String, default: 'bl' },
  valueClass: { type: String, default: 'text-xl sm:text-2xl adm-num' },
  title: { type: String, default: '' },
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
