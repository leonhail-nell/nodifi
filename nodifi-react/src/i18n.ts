import { NodifiEnumKindsExpense } from '@/types/enums';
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
      kinds: {
        [NodifiEnumKindsExpense.LivingWithParents]: 'Living With Parents',
        [NodifiEnumKindsExpense.EmployerProvided]: 'Employer Provided',
        [NodifiEnumKindsExpense.Boarder]: 'Boarder',
        [NodifiEnumKindsExpense.RenterAgent]: 'Renter - Agent',
        [NodifiEnumKindsExpense.RenterPrivate]: 'Renter - Private',
      },
      fields: {
        date: {
          over18: 'You must be over 18 years old',
          invalid: 'Date is not valid',
        },
      },
    },
  },
});
z.setErrorMap(zodI18nMap);

export default i18n;
