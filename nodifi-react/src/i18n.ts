import i18n from 'i18next';
import { initReactI18next } from 'react-i18next';
import { z } from 'zod';
import { zodI18nMap } from 'zod-i18n-map';
import translation from 'zod-i18n-map/locales/en/zod.json';

i18n.use(initReactI18next).init({
  interpolation: {
    // React already does escaping
    escapeValue: false,
  },
  lng: 'en',
  resources: {
    en: {
      zod: translation,
    },
  },
});
z.setErrorMap(zodI18nMap);

export default i18n;
