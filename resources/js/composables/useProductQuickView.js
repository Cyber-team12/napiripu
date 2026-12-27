import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { useEscapeKey } from './useEscapeKey.js';
import { showCartError } from '../utils/cart.js';

export function useProductQuickView(page) {
  const quickViewProduct = ref(null);
  const modalQty = ref(1);

  function openQuickView(product) {
    quickViewProduct.value = product;
    modalQty.value = 1;
  }

  function closeQuickView() {
    quickViewProduct.value = null;
  }

  useEscapeKey(() => !!quickViewProduct.value, closeQuickView);

  function modalAddToCart() {
    if (!page.props.auth.user) {
      router.visit(route('login'));
      return;
    }

    const product = quickViewProduct.value;
    const name = product?.name || 'Produk';
    const quantity = modalQty.value;

    router.post(
      route('cart.add'),
      { product_id: product.id, quantity },
      {
        preserveScroll: true,
        onError: showCartError,
        onSuccess: () => {
          closeQuickView();
          window.dispatchEvent(
            new CustomEvent('napiripu-toast', {
              detail: {
                message: `"${name}" (${quantity}x) ditambahkan ke keranjang!`,
                type: 'success',
                actionHref: route('cart.index'),
                actionLabel: 'Lihat Keranjang',
              },
            }),
          );
        },
      },
    );
  }

  return { quickViewProduct, modalQty, openQuickView, modalAddToCart };
}
