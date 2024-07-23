import { DefaultLayout } from '@/Layouts';
import { datadog } from '@/Plugins/datadog';
import embed from '@/Plugins/embed';
import eventCounter from '@/Plugins/eventCounter';
import http from '@/Plugins/http';
import '@/css/app.css';
import '@/css/themes/lara-light/theme.css';
import '@fontsource/inter/100.css';
import '@fontsource/inter/200.css';
import '@fontsource/inter/300.css';
import '@fontsource/inter/400.css';
import '@fontsource/inter/500.css';
import '@fontsource/inter/600.css';
import '@fontsource/inter/700.css';
import '@fontsource/inter/800.css';
import '@fontsource/inter/900.css';
import { createInertiaApp } from '@inertiajs/vue3';
import { trail } from 'momentum-trail';
import PrimeVue from 'primevue/config';
import ConfirmationService from 'primevue/confirmationservice';
import DialogService from 'primevue/dialogservice';
import 'primevue/resources/primevue.min.css';
import ToastService from 'primevue/toastservice';
import Tooltip from 'primevue/tooltip';
import { createApp, h, type DefineComponent } from 'vue';
import routes from '../routes.json';

// Use relative paths due to tenancy.
routes.url = '';
const appName = window.location.href.includes('assetfinance') ? 'Asset Finance Exchange' : 'Nodifi';

createInertiaApp({
  title: (title: string) => (title ? `${title} - ${appName}` : `${appName}`),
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
