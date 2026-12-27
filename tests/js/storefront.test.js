import { test } from 'node:test';
import assert from 'node:assert/strict';
import { router } from '@inertiajs/vue3';
import { useProductQuickView } from '../../resources/js/composables/useProductQuickView.js';
import { adminBadgeClass } from '../../resources/js/utils/adminBadge.js';
import { showCartError } from '../../resources/js/utils/cart.js';
import { debounce } from '../../resources/js/utils/debounce.js';
import {
  formatDate,
  formatOptionalDate,
  formatPrice,
  formatPriceOrZero,
  formatRupiah,
} from '../../resources/js/utils/format.js';
import { getProductImage, itemImage } from '../../resources/js/utils/productImage.js';
import { stockBadgeClass, stockStatusLabel } from '../../resources/js/utils/stockStatus.js';

test('prices preserve the currency prefix and empty value rules of each page', () => {
  assert.equal(formatRupiah('12345'), 'Rp 12.345');
  assert.equal(formatPrice('12345'), '12.345');
  assert.equal(formatPriceOrZero(undefined), '0');
  assert.equal(formatPrice(undefined), new Intl.NumberFormat('id-ID').format(undefined));
});

test('optional dates use the fallback selected by the page', () => {
  const date = '2026-12-25T14:00:00';
  assert.equal(formatOptionalDate(date), formatDate(date));
  assert.equal(formatOptionalDate(null), '-');
  assert.equal(formatOptionalDate(null, ''), '');
});

test('product and order images preserve gallery priority, paths and fallback sizes', () => {
  for (const images of [['images/a.webp'], '["images/a.webp"]']) {
    const product = { images, thumbnail: 'other.webp' };
    assert.equal(getProductImage(product), '/images/a.webp');
    assert.equal(itemImage({ product }), '/images/a.webp');
  }
  for (const [thumbnail, expected] of [
    ['images/b.webp', '/images/b.webp'],
    ['products/c.webp', '/storage/products/c.webp'],
    ['https://example.com/d.webp', 'https://example.com/d.webp'],
  ]) {
    assert.equal(itemImage({ product: { images: [], thumbnail } }), expected);
  }
  assert.match(itemImage({}), /60x60/);
  assert.match(itemImage({}, 100), /100x100/);
});

test('stock labels and badges use the same thresholds', () => {
  for (const [stock, threshold, label, badge] of [
    [0, 5, 'Habis', 'bdg-er'],
    [1, 0, 'Aman', 'bdg-ok'],
    [5, 5, 'Menipis', 'bdg-wa'],
    [6, 5, 'Aman', 'bdg-ok'],
    [15, undefined, 'Menipis', 'bdg-wa'],
  ]) {
    const product = { stock, low_stock_threshold: threshold };
    assert.equal(stockBadgeClass(product), badge);
    assert.equal(stockStatusLabel(product), label);
  }
  assert.equal(adminBadgeClass('pk'), 'bdg-pk');
  assert.equal(adminBadgeClass('unknown'), 'bdg-bl');
});

test('admin filters only run once after the last input', (t) => {
  t.mock.timers.enable({ apis: ['setTimeout'] });
  const update = t.mock.fn();
  const filter = debounce(update, 300);
  filter();
  t.mock.timers.tick(200);
  filter();
  t.mock.timers.tick(299);
  assert.equal(update.mock.callCount(), 0);
  t.mock.timers.tick(1);
  assert.equal(update.mock.callCount(), 1);
});

test('cart validation shows why the selected product cannot be added', (t) => {
  globalThis.window = new EventTarget();
  t.after(() => {
    delete globalThis.window;
  });
  const messages = [];
  window.addEventListener('napiripu-toast', (event) => messages.push(event.detail));

  showCartError({ product_id: 'Produk ini sedang tidak tersedia.' });
  showCartError({});
  assert.deepEqual(messages, [
    { type: 'error', message: 'Produk ini sedang tidak tersedia.' },
    { type: 'error', message: 'Keranjang gagal diperbarui.' },
  ]);
});

test('quick view resets the quantity and closes only after adding to the cart', (t) => {
  const visit = t.mock.method(router, 'visit', () => {});
  const post = t.mock.method(router, 'post', () => {});
  const page = { props: { auth: { user: null } } };
  const view = useProductQuickView(page);
  globalThis.route = (name) => name;
  globalThis.window = new EventTarget();
  t.after(() => {
    delete globalThis.route;
    delete globalThis.window;
  });
  let toast;
  window.addEventListener('napiripu-toast', (event) => {
    toast = event.detail;
  });

  view.openQuickView({ id: 5, name: 'Album' });
  view.modalAddToCart();
  assert.equal(visit.mock.calls[0].arguments[0], 'login');
  assert.equal(post.mock.callCount(), 0);

  page.props.auth.user = { id: 1 };
  view.modalQty.value = 3;
  view.modalAddToCart();
  const [url, data, options] = post.mock.calls[0].arguments;
  assert.equal(url, 'cart.add');
  assert.deepEqual(data, { product_id: 5, quantity: 3 });
  assert.equal(options.preserveScroll, true);
  assert.equal(view.quickViewProduct.value.id, 5);
  const stockError = 'Stok Album tidak mencukupi.';
  options.onError({ quantity: stockError });
  assert.deepEqual(toast, { type: 'error', message: stockError });
  assert.equal(view.quickViewProduct.value.id, 5);
  assert.equal(view.modalQty.value, 3);
  view.modalAddToCart();
  post.mock.calls[1].arguments[2].onSuccess();
  assert.equal(view.quickViewProduct.value, null);
  assert.equal(toast.message, '"Album" (3x) ditambahkan ke keranjang!');
  assert.equal(toast.actionHref, 'cart.index');
  view.openQuickView({ id: 6, name: 'Poster' });
  assert.equal(view.modalQty.value, 1);
});
