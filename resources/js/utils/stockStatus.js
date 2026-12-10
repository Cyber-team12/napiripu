/** Map product stock count to its semantic Admin badge class. */
export function stockBadgeClass(product) {
  const threshold = product.low_stock_threshold || 15;
  if (product.stock === 0) return 'bdg-er';
  if (product.stock <= threshold) return 'bdg-wa';
  return 'bdg-ok';
}

/** Map product stock count to its Admin status label. */
export function stockStatusLabel(product) {
  const threshold = product.low_stock_threshold || 15;
  if (product.stock === 0) return 'Habis';
  if (product.stock <= threshold) return 'Menipis';
  return 'Aman';
}
