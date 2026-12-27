export function showCartError(errors) {
  const message = errors.quantity || errors.product_id || 'Keranjang gagal diperbarui.';
  window.dispatchEvent(new CustomEvent('napiripu-toast', { detail: { type: 'error', message } }));
}
