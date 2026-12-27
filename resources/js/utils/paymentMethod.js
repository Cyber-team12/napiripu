export function paymentMethodLabel(method) {
  if (!method) return '-';
  const normalized = String(method).trim().toLowerCase();
  const map = {
    qris: 'QRIS',
    bca_va: 'BCA Virtual Account',
    bank_bca: 'BCA Virtual Account',
  };
  return map[normalized] || String(method);
}
