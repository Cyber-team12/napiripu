function stockStatus(product) {
  const threshold = product.low_stock_threshold ?? 15;
  if (product.stock === 0) return { badge: 'bdg-er', label: 'Habis' };
  if (product.stock <= threshold) return { badge: 'bdg-wa', label: 'Menipis' };
  return { badge: 'bdg-ok', label: 'Aman' };
}

export function stockBadgeClass(product) {
  return stockStatus(product).badge;
}

export function stockStatusLabel(product) {
  return stockStatus(product).label;
}
