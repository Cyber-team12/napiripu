import './bootstrap';
import { createApp, h } from 'vue';
import { createInertiaApp, router } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';

const appName = import.meta.env.VITE_APP_NAME || 'NAPIRIPU';

function syncZiggyConfig(page) {
    const config = page?.props?.ziggy;
    const current = globalThis.Ziggy;

    if (!config || !current || typeof current !== 'object') {
        return;
    }

    for (const key of Object.keys(current)) {
        if (!(key in config)) {
            delete current[key];
        }
    }

    Object.assign(current, config);
}

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob('./Pages/**/*.vue'),
        ),
    setup({ el, App, props, plugin }) {
        syncZiggyConfig(props.initialPage);
        router.on('success', (event) => syncZiggyConfig(event.detail?.page));
        router.on('navigate', (event) => syncZiggyConfig(event.detail?.page));

        return createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue)
            .mount(el);
    },
    progress: {
        color: '#89CFF0',
    },
});
