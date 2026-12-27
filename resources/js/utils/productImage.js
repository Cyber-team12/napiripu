const defaultProductImage =
  '/images/Shopee (Dijual)/SEVENTEEN (PLEDIS ENTERTAIMENT)/Wonwoo Edition/Wonwoo Birthday Edition/id-11134207-81ztg-mfc49bp9soi171@resize_w900_nl.webp';

function productImages(product) {
  const images = product?.images;
  return images && typeof images === 'string' ? JSON.parse(images) : images;
}

export function getProductImage(product) {
  const images = productImages(product);
  return images?.length > 0 ? '/' + images[0] : defaultProductImage;
}

export function itemImage(item, size = 60) {
  const images = productImages(item.product);
  if (Array.isArray(images) && images.length > 0) return '/' + images[0];

  const thumbnail = item.product?.thumbnail;
  if (!thumbnail) return `https://placehold.co/${size}x${size}/13243f/89CFF0?text=Item`;
  if (thumbnail.startsWith('http')) return thumbnail;
  if (thumbnail.startsWith('images/')) return '/' + thumbnail;
  return '/storage/' + thumbnail;
}
