import './bootstrap';
import { createApp, h, watch } from 'vue';
import { createInertiaApp, usePage } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { route, ZiggyVue } from '../../vendor/tightenco/ziggy';

const appName = import.meta.env.VITE_APP_NAME || 'NAPIRIPU';

// Vue templates use ZiggyVue. Script handlers also call route() directly.
globalThis.route = route;

createInertiaApp({
  title: (title) => `${title} - ${appName}`,
  resolve: (name) => resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
  setup({ el, App, props, plugin }) {
    return createApp({
      setup() {
        // Inertia's navigation events fire after the new menu starts rendering.
        const page = usePage();
        watch(
          () => page.props?.ziggy,
          (config) => {
            if (config) globalThis.Ziggy = config;
          },
          { immediate: true, flush: 'sync' },
        );

        return () => h(App, props);
      },
    })
      .use(plugin)
      .use(ZiggyVue)
      .mount(el);
  },
  progress: {
    color: '#89CFF0',
  },
});
