import i18n from 'i18next';
import { initReactI18next } from 'react-i18next';
import { z } from 'zod';
import { zodI18nMap } from 'zod-i18n-map';
import en from './locales/en';

// Exports required by i18next.d.ts for intellisense
export const defaultNS = 'en';
export const resources = {
  en,
};

i18n.use(initReactI18next).init({
  interpolation: {
    escapeValue: false,
  },
  lng: 'en',
  defaultNS,
  resources,
});
z.setErrorMap(zodI18nMap);

export default i18n;
