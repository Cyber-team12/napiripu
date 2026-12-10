import { watchEffect, onUnmounted } from 'vue';

/**
 * Bind an Escape-key close handler while a modal or drawer is open.
 */
export function useEscapeKey(isOpenFn, onClose) {
  if (typeof window === 'undefined') return;

  const handleKeyDown = (e) => {
    if (e.key === 'Escape' && isOpenFn()) {
      e.preventDefault();
      onClose();
    }
  };

  watchEffect((onCleanup) => {
    if (!isOpenFn()) return;
    window.addEventListener('keydown', handleKeyDown);
    onCleanup(() => {
      window.removeEventListener('keydown', handleKeyDown);
    });
  });

  onUnmounted(() => {
    window.removeEventListener('keydown', handleKeyDown);
  });
}
