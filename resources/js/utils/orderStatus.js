/** Valid order statuses matching Admin OrderController validation. */
export const ORDER_STATUSES = [
  'pending',
  'confirmed',
  'processing',
  'shipped',
  'delivered',
  'completed',
  'cancelled',
  'refunded',
];

/** Map order status to its semantic Admin badge class. */
export function orderStatusBadgeClass(status) {
  const map = {
    pending: 'bdg-wa',
    confirmed: 'bdg-in',
    processing: 'bdg-in',
    shipped: 'bdg-pu',
    delivered: 'bdg-ok',
    completed: 'bdg-ok',
    cancelled: 'bdg-er',
    refunded: 'bdg-pk',
  };
  return map[status] || 'bdg-wa';
}

export function customerOrderStatusBadgeClass(status) {
  const map = {
    pending: 'bg-amber-500/15 text-amber-400 border border-amber-500/35',
    confirmed: 'bg-sky-500/15 text-sky-400 border border-sky-500/35',
    paid: 'bg-sky-500/15 text-sky-400 border border-sky-500/35',
    processing: 'bg-indigo-500/15 text-indigo-400 border border-indigo-500/35',
    shipped: 'bg-cyan-500/15 text-cyan-400 border border-cyan-500/35',
    delivered: 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/35',
    completed: 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/35',
    cancelled: 'bg-red-500/15 text-red-400 border border-red-500/35',
    refunded: 'bg-rose-500/15 text-rose-400 border border-rose-500/35',
  };
  return map[status] || 'bg-amber-500/15 text-amber-400 border border-amber-500/35';
}

export function customerOrderStatusLabel(status) {
  const map = {
    pending: 'Menunggu',
    confirmed: 'Dikonfirmasi',
    paid: 'Dibayar',
    processing: 'Diproses',
    shipped: 'Dikirim',
    delivered: 'Diterima',
    completed: 'Selesai',
    cancelled: 'Dibatalkan',
    refunded: 'Refund',
  };
  return map[status] || status;
}
