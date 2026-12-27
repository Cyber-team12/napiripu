<template>
  <nav
    v-if="paginator?.total"
    aria-label="Navigasi halaman"
    class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mt-5 pt-4 border-t border-white/10"
  >
    <p class="text-xs text-gray-400">
      Menampilkan
      <span
        class="font-mono font-semibold tabular-nums"
        :class="variant === 'admin' ? 'adm-num' : 'text-[#89CFF0]'"
      >
        {{ paginator.from || 0 }}–{{ paginator.to || 0 }}
      </span>
      dari
      <span
        class="font-mono font-semibold tabular-nums"
        :class="variant === 'admin' ? 'adm-num' : 'text-[#89CFF0]'"
      >
        {{ paginator.total }}
      </span>
    </p>

    <div v-if="paginator.links?.length > 3" class="flex items-center flex-wrap gap-1.5">
      <template v-for="(link, i) in paginator.links" :key="i">
        <Link
          v-if="link.url"
          :href="link.url"
          preserve-scroll
          :aria-label="ariaLabelFor(link.label)"
          :aria-current="link.active ? 'page' : undefined"
          class="inline-flex items-center justify-center min-w-[34px] h-8 px-2.5 rounded-lg text-xs font-semibold transition-all duration-150 cursor-pointer"
          :class="linkClass(link)"
        >
          <svg
            v-if="isPrev(link.label)"
            aria-hidden="true"
            class="w-4 h-4"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            viewBox="0 0 24 24"
          >
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
          </svg>
          <svg
            v-else-if="isNext(link.label)"
            aria-hidden="true"
            class="w-4 h-4"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            viewBox="0 0 24 24"
          >
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
          </svg>
          <span v-else>{{ cleanLabel(link.label) }}</span>
        </Link>

        <span
          v-else
          aria-disabled="true"
          class="inline-flex items-center justify-center min-w-[34px] h-8 px-2 text-xs text-gray-500 select-none"
        >
          <svg
            v-if="isPrev(link.label)"
            aria-hidden="true"
            class="w-4 h-4"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            viewBox="0 0 24 24"
          >
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
          </svg>
          <svg
            v-else-if="isNext(link.label)"
            aria-hidden="true"
            class="w-4 h-4"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            viewBox="0 0 24 24"
          >
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
          </svg>
          <span v-else>{{ cleanLabel(link.label) }}</span>
        </span>
      </template>
    </div>
  </nav>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';

/** Accessible pagination controls without raw HTML injection. */
const props = defineProps({
  paginator: {
    type: Object,
    required: true,
  },
  variant: {
    type: String,
    default: 'admin',
  },
});

const isPrev = (label) => /Previous|laquo|‹|«/i.test(String(label));
const isNext = (label) => /Next|raquo|›|»/i.test(String(label));
const isNumericLabel = (label) => /^\d+$/.test(String(label).trim());

const cleanLabel = (label) =>
  String(label)
    .replace(/&[a-z]+;/gi, '')
    .trim();

const ariaLabelFor = (label) => {
  if (isPrev(label)) return 'Halaman sebelumnya';
  if (isNext(label)) return 'Halaman berikutnya';
  return `Halaman ${cleanLabel(label)}`;
};

const linkClass = (link) => {
  if (link.active) {
    return 'bg-gradient-to-r from-[#89CFF0] to-[#FF85A1] text-[#060d17] keep-dark-text font-bold shadow';
  }
  const numClass = isNumericLabel(link.label)
    ? props.variant === 'admin'
      ? 'adm-num font-mono tabular-nums'
      : 'font-mono tabular-nums text-gray-300'
    : 'text-gray-300';
  const baseBg = props.variant === 'admin' ? 'bg-white/5 hover:bg-white/10' : 'bg-white/10 hover:bg-white/20';
  return `${baseBg} ${numClass}`;
};
</script>
