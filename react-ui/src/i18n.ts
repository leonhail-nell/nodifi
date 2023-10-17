import i18n from 'i18next';
import { initReactI18next } from 'react-i18next';

i18n.use(initReactI18next).init({
  interpolation: {
    // React already does escaping
    escapeValue: false,
  },
  lng: 'en',
  resources: {
    en: {
      translation: {
        schema: {
          error: { required: '{{value}} is required', valid: '{{value}} is not valid' },
        },
      },
    },
  },
});

export default i18n;
