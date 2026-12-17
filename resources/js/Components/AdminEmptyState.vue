<template>
  <div class="flex flex-col items-center justify-center text-center py-6 px-3">
    <div
      v-if="icon"
      class="w-11 h-11 rounded-2xl flex items-center justify-center mb-2.5 bg-white/5 border border-white/10 text-gray-400"
    >
      <component :is="icon" class="w-5 h-5" aria-hidden="true" />
    </div>
    <p class="text-sm font-medium text-gray-300">{{ message }}</p>
    <p v-if="hint" class="text-xs text-gray-400 mt-1 max-w-sm">{{ hint }}</p>
  </div>
</template>

<script setup>
defineProps({
  message: { type: String, required: true },
  hint: { type: String, default: '' },
  icon: { type: [Object, Function], default: null },
});
</script>
