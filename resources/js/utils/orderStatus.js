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
