import '@/../css/app.css';
import { DefaultLayout } from '@/Layouts';
import embed from '@/Plugins/embed';
import http from '@/Plugins/http';
import routes from '@/routes.json';
import { createInertiaApp } from '@inertiajs/vue3';
import { trail } from 'momentum-trail';
import PrimeVue from 'primevue/config';
import ConfirmationService from 'primevue/confirmationservice';
import DialogService from 'primevue/dialogservice';
import 'primevue/resources/primevue.min.css';
import ToastService from 'primevue/toastservice';
import Tooltip from 'primevue/tooltip';
import { createApp, h, type DefineComponent } from 'vue';
import '../../public/css/themes/lara-light/theme.css';
import { datadog } from './Plugins/datadog';
import eventCounter from './Plugins/eventCounter';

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
    const app = createApp({ render: () => h(App, props) })
      .use(plugin)
      .use(http)
      .use(datadog)
      .use(eventCounter)
      .use(embed)
      .use(ToastService)
      .use(ConfirmationService)
      .directive('tooltip', Tooltip)
      .use(DialogService)
      .component('router-link', {
        // We pipe the props of router-link to inertia-link as we use Inertia
        // instead of vue-router.
        props: ['to', 'custom'],
        template: `<inertia-link :href="to"><slot/></inertia-link>`,
      })
      .use(PrimeVue, { ripple: true })
      .use(trail, { routes });
    app.config.globalProperties.window = window;
    app.mount(el);
  },
});
