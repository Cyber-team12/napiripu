import { test } from 'node:test';
import assert from 'node:assert/strict';
import { effectScope, ref, nextTick } from 'vue';
import { usePaymentPolling } from '../../resources/js/composables/usePaymentPolling.js';

function setup(t, request, expiresIn = 1200) {
  t.mock.timers.enable({ apis: ['Date', 'setInterval'], now: 1_800_000_000_000 });
  const expiresAt = new Date(Date.now() + expiresIn * 1000).toISOString();
  const pending = ref(true);
  const scope = effectScope();
  t.after(() => scope.stop());
  const poll = scope.run(() => usePaymentPolling(pending, () => expiresAt, request));
  const advance = async (seconds) => {
    for (let i = 0; i < seconds; i++) {
      t.mock.timers.tick(1000);
      await nextTick();
    }
  };
  return { ...poll, pending, advance, scope };
}

test('automatic checks leave room for manual requests and stop after payment', async (t) => {
  const request = t.mock.fn(async () => {});
  const { advance, pending } = setup(t, request);
  await advance(60);
  assert.equal(request.mock.callCount(), 6);
  pending.value = false;
  await nextTick();
  await advance(20);
  assert.equal(request.mock.callCount(), 6);
});

test('a hidden tab waits until it is visible to check an expired payment', async (t) => {
  globalThis.document = { hidden: true };
  t.after(() => {
    delete globalThis.document;
  });
  const request = t.mock.fn(async () => {});
  const { advance, remainingSeconds } = setup(t, request, 5);
  await advance(22);
  assert.equal(remainingSeconds.value, 0);
  assert.equal(request.mock.callCount(), 0);
  globalThis.document.hidden = false;
  await advance(2);
  assert.equal(request.mock.callCount(), 1);
});

test('a manual check postpones the next poll and cannot overlap an in-flight check', async (t) => {
  let resolve;
  const promise = new Promise((done) => {
    resolve = done;
  });
  const request = t.mock.fn(() => promise);
  const { advance, checkPaymentStatus } = setup(t, request);
  await advance(9);
  const check = checkPaymentStatus(true);
  await advance(12);
  assert.equal(request.mock.callCount(), 1);
  resolve();
  await check;
  await advance(9);
  assert.equal(request.mock.callCount(), 1);
  await advance(1);
  assert.equal(request.mock.callCount(), 2);
});

test('a 429 pauses both kinds of check through expiry, then resumes once', async (t) => {
  const request = t.mock.fn(async () => {});
  request.mock.mockImplementationOnce(async () => {
    throw { response: { status: 429, headers: { 'retry-after': '17' } } };
  });
  const { advance, checkPaymentStatus, retrySeconds, remainingSeconds } = setup(t, request, 12);
  await advance(10);
  assert.equal(retrySeconds.value, 17);
  await advance(16);
  await checkPaymentStatus(true);
  assert.equal(remainingSeconds.value, 0);
  assert.equal(request.mock.callCount(), 1);
  await advance(1);
  assert.equal(retrySeconds.value, 0);
  assert.equal(request.mock.callCount(), 2);
});

test('a 429 without a delay waits for a full window before checking again', async (t) => {
  const request = t.mock.fn(async () => {});
  request.mock.mockImplementationOnce(async () => {
    throw { response: { status: 429 } };
  });
  const { advance, checkPaymentStatus, retrySeconds } = setup(t, request);
  await checkPaymentStatus(true);
  assert.equal(retrySeconds.value, 60);
  await advance(59);
  assert.equal(request.mock.callCount(), 1);
  await advance(1);
  assert.equal(request.mock.callCount(), 2);
});

test('unmount cancels a pending request and stops the timer', async (t) => {
  const request = t.mock.fn(async (signal) => {
    await new Promise((resolve) => signal.addEventListener('abort', resolve));
  });
  const { advance, scope, checkPaymentStatus } = setup(t, request);
  const check = checkPaymentStatus();
  scope.stop();
  assert.equal(request.mock.calls[0].arguments[0].aborted, true);
  await check;
  await advance(20);
  assert.equal(request.mock.callCount(), 1);
});
