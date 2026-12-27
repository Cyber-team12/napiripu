import { ref, watch } from 'vue';
import { useRetryAfter } from './useRetryAfter.js';

// Six automatic checks per minute leave room for manual checks and shipping calls.
const POLL_INTERVAL = 10_000;

export function usePaymentPolling(pending, expiresAt, request) {
  const { retrySeconds, handleRateLimit } = useRetryAfter();
  const remainingSeconds = ref(0);
  const checkingStatus = ref(false);
  const statusNotice = ref('');
  let nextPollAt;
  let checkedExpiry;
  let controller;

  const checkPaymentStatus = async (manual = false) => {
    if (!pending.value || checkingStatus.value || retrySeconds.value) return;
    const { signal } = controller;
    checkingStatus.value = true;
    if (manual) statusNotice.value = '';
    try {
      const changed = await request(signal);
      if (manual && !signal.aborted && !changed) {
        statusNotice.value = 'Pembayaran masih menunggu konfirmasi.';
      }
    } catch (err) {
      if (signal.aborted) return;
      if (handleRateLimit(err.response)) {
        statusNotice.value = '';
      } else if (manual) {
        statusNotice.value = err.response?.data?.message || 'Gagal memeriksa status pembayaran.';
      }
    } finally {
      if (!signal.aborted) {
        checkingStatus.value = false;
        nextPollAt = Date.now() + (retrySeconds.value * 1000 || POLL_INTERVAL);
      }
    }
  };

  const tick = () => {
    const now = Date.now();
    const deadline = Date.parse(expiresAt());
    const expired = Number.isFinite(deadline) && deadline <= now;
    remainingSeconds.value = Number.isFinite(deadline) ? Math.max(0, Math.ceil((deadline - now) / 1000)) : 0;
    if (globalThis.document?.hidden || checkingStatus.value || retrySeconds.value) return;
    if (now >= nextPollAt || (expired && !checkedExpiry)) {
      checkedExpiry = expired;
      checkPaymentStatus();
    }
  };

  watch(
    pending,
    (active, _, onCleanup) => {
      if (!active) return;
      controller = new AbortController();
      nextPollAt = Date.now() + POLL_INTERVAL;
      checkedExpiry = false;
      tick();
      const timer = setInterval(tick, 1000);
      onCleanup(() => {
        clearInterval(timer);
        controller.abort();
        checkingStatus.value = false;
      });
    },
    { immediate: true },
  );

  watch(retrySeconds, (seconds) => {
    if (!seconds && pending.value) tick();
  });

  return { remainingSeconds, checkingStatus, retrySeconds, statusNotice, checkPaymentStatus };
}
