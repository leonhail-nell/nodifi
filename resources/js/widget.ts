// Needs to be at the top to prevent tailwind preflight messing with primevue styles
import '../css/widget.css';
//
import { createAndMountIframe, getElementAttribute, getScriptElement } from '@/Services/widget';
import '@vuepic/vue-datepicker/dist/main.css';
import PrimeVue from 'primevue/config';
import 'primevue/resources/primevue.min.css';
import Tooltip from 'primevue/tooltip';
import { createApp } from 'vue';
import WebFont from 'webfontloader';
import '../css/themes/lara-light/theme.css';
import Widget from './Components/MyLeadGenerator/Widget.vue';
import { datadog } from './Plugins/MyLeadGenerator/datadog';

if (!getScriptElement().getAttribute('data-create-widget')) {
  createAndMountIframe();
} else {
  WebFont.load({
    google: {
      families: ['Poppins:100,200,300,400,500,600,700,800,900'],
    },
  });

  const app = createApp(Widget).directive('tooltip', Tooltip).use(PrimeVue, { ripple: true }).use(datadog);
  app.config.globalProperties.window = window;

  app.mount(getElementAttribute());
}
