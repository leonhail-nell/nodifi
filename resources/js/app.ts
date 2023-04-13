import '@/../css/app.css';
import { createInertiaApp } from '@inertiajs/vue3';
import '@positivegroup/nodifi-component-library/dist/style.css';
import { createApp, h } from 'vue';
import './bootstrap';

createInertiaApp({
    title: (title) => `${title} - Nodifi`,
    resolve: (name) => {
        const pages = import.meta.glob('./Pages/**/*.vue', { eager: true });
        return pages[`./Pages/${name}.vue`];
    },
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .mount(el);
    },
});
