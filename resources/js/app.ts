import '@/../css/app.css';
import { createInertiaApp } from '@inertiajs/vue3';
import '@positivegroup/nodifi-component-library/dist/style.css';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { DefineComponent, createApp, h } from 'vue';

createInertiaApp({
  title: (title: string) => (title ? `${title} - Nodifi` : `Nodifi`),
  resolve: (name: string) =>
    resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob<DefineComponent>('./Pages/**/*.vue')),
  setup({ el, App, props, plugin }) {
    createApp({ render: () => h(App, props) })
      .use(plugin)
      .mount(el);
  },
});
