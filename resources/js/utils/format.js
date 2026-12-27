const priceFormatter = new Intl.NumberFormat('id-ID');

export function formatPrice(value) {
  return priceFormatter.format(value);
}

export function formatPriceOrZero(value) {
  return formatPrice(value || 0);
}

export function formatRupiah(value) {
  return 'Rp ' + Number(value).toLocaleString('id-ID');
}

export function formatDate(value) {
  return new Date(value).toLocaleDateString('id-ID', {
    day: 'numeric',
    month: 'short',
    year: 'numeric',
  });
}

export function formatOptionalDate(value, fallback = '-') {
  return value ? formatDate(value) : fallback;
}
