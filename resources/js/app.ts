import '@/../css/app.css';
import DefaultLayout from '@/Layouts/DefaultLayout.vue';
import routes from '@/routes.json';
import { createInertiaApp } from '@inertiajs/vue3';
import '@positivegroup/nodifi-component-library/dist/style.css';
import { trail } from 'momentum-trail';
import { DefineComponent, createApp, h } from 'vue';
import Toast from 'vue-toastification';
import http from './Plugins/http';
import { notifications } from './Plugins/notifications';

// Use relative paths due to tenancy.
routes.url = '';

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
      .use(Toast, { hideProgressBar: true })
      .use(notifications)
      .use(http)
      .use(trail, { routes })
      .mount(el);
  },
});
