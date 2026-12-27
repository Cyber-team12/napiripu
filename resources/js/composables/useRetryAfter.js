import { onScopeDispose, ref } from 'vue';

// Laravel sends Retry-After in seconds for the one-minute external-api limit.
export function useRetryAfter() {
  const retrySeconds = ref(0);
  let timer;
  let retryAt = 0;

  const update = () => {
    retrySeconds.value = Math.max(0, Math.ceil((retryAt - Date.now()) / 1000));
    if (!retrySeconds.value) clearInterval(timer);
  };

  const handleRateLimit = (response) => {
    if (response?.status !== 429) return false;

    const seconds = Number(response.headers?.['retry-after']);
    const delay = Number.isFinite(seconds) && seconds > 0 ? seconds : 60;
    retryAt = Math.max(retryAt, Date.now() + delay * 1000);
    clearInterval(timer);
    update();
    timer = setInterval(update, 1000);
    return true;
  };

  onScopeDispose(() => clearInterval(timer));
  return { retrySeconds, handleRateLimit };
}
