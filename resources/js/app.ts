import '@/../css/app.css';
import DefaultLayout from '@/Pages/Shared/DefaultLayout.vue';
import { createInertiaApp } from '@inertiajs/vue3';
import '@positivegroup/nodifi-component-library/dist/style.css';
import { DefineComponent, createApp, h } from 'vue';

createInertiaApp({
  title: (title: string) => (title ? `${title} - Nodifi` : `Nodifi`),
  resolve: (name) => {
    const pages = import.meta.glob('./Pages/**/*.vue', { eager: true });
    const page = pages[`./Pages/${name}.vue`] as DefineComponent;
    page.default.layout = page.default.layout || DefaultLayout;
    return page;
  },
  setup({ el, App, props, plugin }) {
    createApp({ render: () => h(App, props) })
      .use(plugin)
      .mount(el);
  },
});
