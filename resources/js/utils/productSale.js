export function isActiveFlashSale(product, now = Date.now()) {
  return Boolean(product.is_flash_sale) &&
    (!product.flash_sale_ends_at || Date.parse(product.flash_sale_ends_at) > now);
}

export function discountPercentage({ price, sale_price }) {
  return sale_price && price > sale_price ? Math.round((1 - sale_price / price) * 100) : 0;
}
