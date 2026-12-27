import { test } from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { createSSRApp } from 'vue';
import { compileScript, parse } from 'vue/compiler-sfc';
import { renderToString } from 'vue/server-renderer';
import { router } from '@inertiajs/vue3';

// Run the page setup with Vue and Inertia, without mounting nested components.
async function setupPage(name, props = {}) {
  const root = new URL('../../resources/js/', import.meta.url);
  const source = readFileSync(new URL('Pages/' + name + '.vue', root), 'utf8');
  const { descriptor } = parse(source);
  const { content } = compileScript(descriptor, { id: name });
  const script = content.replace(/from ['"]([^'"]+)['"]/g, (_, path) => {
    if (path.endsWith('.vue')) return "from 'data:text/javascript,export default {}'";
    const url = path.startsWith('@/') ? new URL(path.slice(2) + '.js', root).href : import.meta.resolve(path);
    return "from '" + url + "'";
  });
  const moduleSource = 'const route = name => name;\n' + script;
  const { default: page } = await import('data:text/javascript,' + encodeURIComponent(moduleSource));
  let bindings;
  const app = createSSRApp({
    props: page.props,
    setup(values, context) {
      bindings = page.setup(values, context);
      return () => null;
    },
  }, props);
  await renderToString(app);
  return bindings;
}

function intercept(t, method) {
  const request = t.mock.method(router, method, () => {});
  return () => request.mock.calls.at(-1).arguments[2];
}

test('adding a product after editing starts with the original empty form', async (t) => {
  const lastVisit = intercept(t, 'post');
  const page = await setupPage('Admin/Products', { categories: [{ id: 1 }] });
  const initial = page.form.data();
  page.openEditModal({ id: 3, name: 'Pin', stock: 8, price: 20000, category_id: 1 });
  page.saveProduct();
  await lastVisit().onSuccess({ props: { flash: { success: 'OK' } } });
  page.openAddModal();
  assert.deepEqual(page.form.data(), initial);
});

test('editing the price leaves existing variant data out of the request', async (t) => {
  const request = t.mock.method(router, 'post', () => {});
  const page = await setupPage('Admin/Products', { categories: [{ id: 1 }] });
  const product = { id: 3, name: 'Pin', stock: 8, price: 20000, category_id: 1 };
  for (const variants of [
    ['Biru'], ['Biru', 'Hijau'], [{ name: 'Biru', stock: 2 }],
    { warna: ['Biru', 'Hijau'] }, '["Biru","Hijau"]', 'Biru / Hijau',
  ]) {
    page.openEditModal({ ...product, variants });
    page.form.price = 23000;
    page.saveProduct();
    const payload = request.mock.calls.at(-1).arguments[1];
    assert.equal(payload.price, 23000);
    assert.equal('variant' in payload, false);
    assert.equal('variants' in payload, false);
  }
});

test('a single variant can still be changed or cleared after opening a multi-variant product', async (t) => {
  const request = t.mock.method(router, 'post', () => {});
  const page = await setupPage('Admin/Products', { categories: [{ id: 1 }] });
  const product = { id: 3, name: 'Pin', stock: 8, price: 20000, category_id: 1 };
  page.openEditModal({ ...product, variants: ['Biru', 'Hijau'] });
  page.openEditModal({ ...product, variants: ['Biru'] });
  assert.equal(page.form.variant, 'Biru');
  for (const variant of ['Hijau', '']) {
    page.form.variant = variant;
    page.saveProduct();
    assert.equal(request.mock.calls.at(-1).arguments[1].variant, variant);
  }
});

test('the next stock adjustment starts clean after a successful withdrawal', async (t) => {
  const lastVisit = intercept(t, 'patch');
  const page = await setupPage('Admin/Inventory');
  page.openAdjust({ id: 3, stock: 8 });
  Object.assign(page.adjustForm, { type: 'out', quantity: 2, note: 'Sampel' });
  page.saveAdjust();
  await lastVisit().onSuccess({ props: { flash: { success: 'OK' } } });
  assert.equal(page.adjustProduct.value, null);
  page.openAdjust({ id: 4, stock: 3 });
  assert.deepEqual(page.adjustForm.data(), { type: 'in', quantity: 1, note: '' });
});

test('stock errors stay with the selected product and clear on the next adjustment', async (t) => {
  const lastVisit = intercept(t, 'patch');
  const page = await setupPage('Admin/Inventory');
  page.openAdjust({ id: 3, stock: 1 });
  Object.assign(page.adjustForm, { type: 'out', quantity: 2, note: 'Sampel' });
  page.saveAdjust();
  lastVisit().onError({ quantity: 'Stok tidak cukup.' });
  assert.equal(page.adjustProduct.value.id, 3);
  assert.equal(page.adjustForm.quantity, 2);
  assert.ok(page.adjustForm.errors.quantity);
  page.openAdjust({ id: 4, stock: 3 });
  assert.deepEqual(page.adjustForm.errors, {});
});

test('profile errors open the tab containing the invalid field', async (t) => {
  const lastVisit = intercept(t, 'put');
  const page = await setupPage('Customer/Profile', { user: {}, orderStats: { total: 0, in_transit: 0 } });
  page.submitProfile();
  lastVisit().onError({ city: 'Periksa kota.' });
  assert.equal(page.activeTab.value, 'alamat');
  page.submitProfile();
  lastVisit().onError({ email: 'Periksa email.' });
  assert.equal(page.activeTab.value, 'biodata');
});

test('Indonesian phone prefixes are stored once and the optional number can be cleared', async () => {
  const page = await setupPage('Customer/Profile', {
    user: { phone: '08123456789' },
    orderStats: { total: 0, in_transit: 0 },
  });
  for (const input of ['0812-3456-789', '+62 8123456789', '628123456789', '8123456789']) {
    page.formattedPhone.value = input;
    assert.equal(page.form.phone, '08123456789');
    assert.equal(page.formattedPhone.value, '8123456789');
  }
  page.formattedPhone.value = '';
  assert.equal(page.form.phone, '');
});

test('profile points include older orders outside the ten displayed rows', async () => {
  const page = await setupPage('Customer/Profile', {
    user: {}, orders: Array(10).fill({}), orderStats: { total: 11, in_transit: 1 },
  });
  assert.equal(page.userPoints.value, 1700);
});

const checkoutProps = {
  cart: { items: [{ quantity: 2, price: 100000 }] },
  fallbackCouriers: [
    { courier_code: 'jne', courier_service_code: 'reg', price: 15000 },
    { courier_code: 'jnt', courier_service_code: 'ez', price: 12000 },
  ],
  promoDiscounts: [
    { code: 'HEMAT25', discount: 25000, shipping_limit: null },
    { code: 'ONGKIR', discount: 0, shipping_limit: 13000 },
    { code: 'GRATIS', discount: 0, shipping_limit: 0 },
  ],
};

test('checkout submits the same discounted total shown in the summary', async (t) => {
  const post = t.mock.method(router, 'post', () => {});
  const page = await setupPage('Customer/Checkout', checkoutProps);
  page.form.promo_code = ' hemat25 ';
  assert.equal(page.total.value, 190000);
  page.submitOrder();
  const payload = post.mock.calls[0].arguments[1];
  assert.equal(payload.expected_total, page.total.value);
  assert.equal(payload.expected_shipping_cost, 15000);
});

test('shipping discounts follow the courier and reset for an unavailable code', async () => {
  const page = await setupPage('Customer/Checkout', checkoutProps);
  page.form.promo_code = 'GRATIS';
  assert.equal(page.total.value, 200000);
  page.form.promo_code = 'ONGKIR';
  assert.equal(page.total.value, 202000);
  page.selectCourierOption(checkoutProps.fallbackCouriers[1]);
  assert.equal(page.total.value, 200000);
  page.form.promo_code = 'KEDALUWARSA';
  assert.equal(page.total.value, 212000);
  assert.equal(page.discount.value, 0);
});

test('changing the chosen destination drops the previous area and courier quote', async () => {
  const page = await setupPage('Customer/Checkout', checkoutProps);
  const area = { id: 'bandung', name: 'Bandung', postal_code: '40115' };
  page.selectAreaSuggestion(area);
  page.applyRates([{ courier_code: 'jne', courier_service_code: 'exp', price: 19000 }]);
  assert.equal(page.shippingCost.value, 19000);
  page.areaQuery.value = '';
  page.onAreaSearchInput();
  assert.equal(page.form.shipping_area_id, '');
  assert.equal(page.form.shipping_postal_code, '');
  assert.equal(page.shippingCost.value, 15000);
  page.selectAreaSuggestion(area);
  page.form.shipping_city = 'Surabaya';
  page.onRegionInput();
  assert.equal(page.form.shipping_area_id, '');
  assert.equal(page.areaQuery.value, '');
  assert.equal(page.form.shipping_city, 'Surabaya');
});

test('promotion editing preserves Jakarta calendar dates and per-account limits outside WIB', async (t) => {
  const originalTimezone = process.env.TZ;
  process.env.TZ = 'UTC';
  t.after(() => {
    if (originalTimezone === undefined) delete process.env.TZ;
    else process.env.TZ = originalTimezone;
  });
  const page = await setupPage('Admin/Promotions');
  page.openEditModal({
    id: 1, type: 'percentage', per_user_limit: 4,
    starts_at: '2026-12-24T17:00:00Z', ends_at: '2026-12-25T16:59:59Z',
  });
  assert.equal(page.form.starts_at, '2026-12-25');
  assert.equal(page.form.ends_at, '2026-12-25');
  assert.equal(page.form.per_user_limit, 4);
  assert.equal(page.formatDate('2026-12-24T17:00:00Z'), '25 Des 2026');
  page.openCreateModal();
  assert.equal(page.form.per_user_limit, 1);
});

test('the flash sale countdown moves to the next deadline and stops after the last sale', async (t) => {
  const start = Date.parse('2026-12-25T12:00:00Z');
  t.mock.method(Date, 'now', () => start);
  const allProducts = [1, 2].map((id) => ({
    id, price: 100000, sale_price: 60000 + id * 10000,
    is_flash_sale: true, flash_sale_ends_at: new Date(start + id * 60000).toISOString(),
  }));
  const page = await setupPage('Customer/Home', { allProducts, dropDate: allProducts[0].flash_sale_ends_at });
  assert.equal(page.saleDeadline.value, start + 60000);
  assert.equal(page.flashTitle.value, 'Diskon hingga 30%');
  assert.equal(page.countdownUnits.value[2].value, '01');
  page.saleClock.value = start + 60000;
  assert.equal(page.saleDeadline.value, start + 120000);
  assert.equal(page.flashTitle.value, 'Diskon hingga 20%');
  assert.equal(page.isFlashSale(allProducts[0]), false);
  page.saleClock.value = start + 120000;
  assert.equal(page.saleDeadline.value, undefined);
  assert.equal(page.flashTitle.value, 'Belum ada flash sale aktif');
  assert.equal(page.isFlashSale(allProducts[1]), false);
});
