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
          over18: 'Must be over 18 years old',
          future: 'Must be a date in the future',
          past: 'Must be a date in the past',
          invalid: 'Date is not valid',
          after: 'Date must be after {{date}}',
        },
        maskedNumber: {
          medicare: 'Medicare number must be 10 digits',
          abn: 'ABN number must be 11 digits',
          acn: 'ACN number must be 9 digits',
        },
        string: {
          phone: 'Invalid phone number',
        },
        autocomplete: {
          keyContact: 'You must select an existing person to add as a key contact',
          ownerId: 'You must select an owner for this credit paper application',
          groupId: 'You must select a group for this credit paper application',
          parties: 'You must select an entity',
          scenario: 'Please select a scenario',
          business: 'Please select a business entity',
        },
      },
    },
  },
});
z.setErrorMap(zodI18nMap);

export default i18n;
