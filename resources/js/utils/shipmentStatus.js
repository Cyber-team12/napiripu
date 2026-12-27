export const SHIPMENT_STATUSES = [
  { value: 'pending', label: 'Pending (Menunggu Pickup)' },
  { value: 'picked_up', label: 'Picked Up (Dijemput Kurir)' },
  { value: 'in_transit', label: 'In Transit (Dalam Pengiriman)' },
  { value: 'delivered', label: 'Delivered (Terkirim)' },
  { value: 'returned', label: 'Returned (Dikembalikan)' },
];

export function shipmentStatusBadgeClass(status) {
  if (status === 'delivered') return 'bdg-ok';
  if (status === 'picked_up') return 'bdg-bl';
  if (status === 'in_transit') return 'bdg-pu';
  if (status === 'returned') return 'bdg-er';
  return 'bdg-wa';
}

export function shipmentStatusLabel(status) {
  const map = {
    pending: 'Menunggu Pickup',
    picked_up: 'Dijemput Kurir',
    in_transit: 'Dalam Pengiriman',
    delivered: 'Terkirim',
    returned: 'Dikembalikan',
  };
  return map[status] || status || 'pending';
}

export function formatShipmentTimestamp(value) {
  if (!value) return '-';
  const dt = new Date(value);
  if (Number.isNaN(dt.getTime())) return String(value);
  return dt.toLocaleString('id-ID', {
    day: 'numeric',
    month: 'short',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  });
}

export function isOrderPaymentFailed(order) {
  if (!order) return false;
  const st = order.status;
  const paySt = order.payment?.status;
  return ['cancelled', 'refunded'].includes(st) || ['expired', 'failed'].includes(paySt);
}

export function isOrderAwaitingPayment(order) {
  if (!order) return false;
  return order.status === 'pending' && order.payment?.status !== 'paid';
}

export function canTrackOrderShipment(order) {
  if (!order) return false;
  if (isOrderPaymentFailed(order)) return false;
  if (isOrderAwaitingPayment(order)) return false;
  return (
    Boolean(order.shipment) ||
    ['confirmed', 'processing', 'shipped', 'delivered', 'completed'].includes(order.status)
  );
}
