import { router } from '@inertiajs/vue3';

let activeFrameId = null;

const easeInOutQuart = (t) => (t < 0.5 ? 8 * t * t * t * t : 1 - Math.pow(-2 * t + 2, 4) / 2);

const cancelActiveSlide = () => {
  if (activeFrameId !== null) {
    cancelAnimationFrame(activeFrameId);
    activeFrameId = null;
  }
  window.removeEventListener('wheel', cancelActiveSlide, { passive: true });
  window.removeEventListener('touchstart', cancelActiveSlide, { passive: true });
};

/**
 * Measure sticky site header height so slid-to sections land flush beneath it.
 */
export function getStickyHeaderHeight() {
  if (typeof document === 'undefined') return 102;
  const headerEl = document.querySelector('header');
  return headerEl ? headerEl.getBoundingClientRect().height : 102;
}

/**
 * Compute target scroll Y for a Home section without jarring visual jumps.
 */
function resolveSectionTargetY(section) {
  if (section === 'top' || section === 'hero') return 0;

  const headerH = getStickyHeaderHeight();
  if (section === 'catalog') {
    const targetEl =
      document.querySelector('.catalog-sticky-zone') ||
      document.getElementById('catSticky') ||
      document.getElementById('catalog');
    if (targetEl) {
      return Math.max(0, targetEl.getBoundingClientRect().top + window.scrollY - headerH + 1);
    }
  }

  const targetEl = document.getElementById(section);
  if (targetEl) {
    return Math.max(0, targetEl.getBoundingClientRect().top + window.scrollY - headerH - 8);
  }
  return 0;
}

/**
 * Smoothly slide vertically to a section inside Home (Beranda, Katalog, Kontak).
 */
export function slideScrollToSection(section = 'top', { category = null, duration = null } = {}) {
  if (typeof window === 'undefined') return;

  if (category) {
    window.dispatchEvent(new CustomEvent('napiripu-select-category', { detail: category }));
  }

  const targetY = resolveSectionTargetY(section);
  const startY = window.scrollY;
  const deltaY = targetY - startY;
  const slideDuration = duration ?? Math.min(1800, Math.max(1150, Math.round(Math.abs(deltaY) * 0.65)));

  window.dispatchEvent(
    new CustomEvent('napiripu-section-changed', {
      detail: { section, duration: slideDuration },
    }),
  );

  const nextUrl = new URL(window.location.href);
  if (category) {
    nextUrl.searchParams.set('category', category);
  } else if (section === 'top') {
    nextUrl.searchParams.delete('category');
    nextUrl.searchParams.delete('search');
  }
  nextUrl.hash = section === 'top' || section === 'hero' ? '' : `#${section}`;
  window.history.replaceState(window.history.state, '', nextUrl.pathname + nextUrl.search + nextUrl.hash);

  const reducedMotion = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
  if (reducedMotion || Math.abs(deltaY) < 2) {
    window.scrollTo({ top: targetY, behavior: 'instant' });
    return;
  }

  cancelActiveSlide();
  window.addEventListener('wheel', cancelActiveSlide, { passive: true });
  window.addEventListener('touchstart', cancelActiveSlide, { passive: true });

  const startTime = performance.now();
  const step = (now) => {
    const elapsed = now - startTime;
    const progress = Math.min(1, elapsed / slideDuration);
    const eased = easeInOutQuart(progress);
    window.scrollTo({ top: startY + deltaY * eased, behavior: 'instant' });

    if (progress < 1) {
      activeFrameId = requestAnimationFrame(step);
    } else {
      window.scrollTo({ top: targetY, behavior: 'instant' });
      cancelActiveSlide();
    }
  };

  activeFrameId = requestAnimationFrame(step);
}

/**
 * Slide directly if already on Beranda, otherwise visit Beranda with hash/query so mount triggers slide.
 */
export function navigateToHomeSection(section = 'top', category = null) {
  if (typeof window === 'undefined') return;

  if (window.location.pathname === '/') {
    slideScrollToSection(section, { category });
    return;
  }

  const params = new URLSearchParams();
  if (category) params.set('category', category);
  const query = params.toString() ? `?${params.toString()}` : '';
  const hash = section === 'top' || section === 'hero' ? '' : `#${section}`;
  router.visit(`/${query}${hash}`);
}
