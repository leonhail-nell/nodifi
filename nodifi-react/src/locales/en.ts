import { NodifiEnumKindsExpense, NodifiEnumKindsPart, NodifiEnumValuesEmploymentJobStatus } from '@/types/enums';
import translation from 'zod-i18n-map/locales/en/zod.json';

export default {
  zod: translation,
  kinds: {
    [NodifiEnumKindsExpense.LivingWithParents]: 'Living With Parents',
    [NodifiEnumKindsExpense.EmployerProvided]: 'Employer Provided',
    [NodifiEnumKindsExpense.Boarder]: 'Boarder',
    [NodifiEnumKindsExpense.RenterAgent]: 'Renter - Agent',
    [NodifiEnumKindsExpense.RenterPrivate]: 'Renter - Private',
    [NodifiEnumKindsPart.Applicant]: 'Applicant',
    [NodifiEnumKindsPart.NonBorrowingSpouse]: 'Non Borrowing Spouse',
    [NodifiEnumValuesEmploymentJobStatus.FullTime]: 'Full-Time',
    [NodifiEnumValuesEmploymentJobStatus.PartTime]: 'Part-Time',
    [NodifiEnumValuesEmploymentJobStatus.Casual]: 'Casual',
    [NodifiEnumValuesEmploymentJobStatus.Contract]: 'Contract',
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
      mobileNumber: 'Invalid mobile number',
    },
    autocomplete: {
      keyContact: 'You must select an existing person to add as a key contact',
      ownerId: 'You must select an owner for this credit paper application',
      groupId: 'You must select a group for this credit paper application',
      parties: 'You must select an entity',
      scenario: 'Please select a scenario',
      business: 'Please select a business entity',
    },
    common: {
      required: '{{field}} is required',
    },
  },
  notification: {
    error: {
      create: 'Failed to create {{resource}}',
      update: 'Failed to update {{resource}}',
      delete: 'Failed to delete {{resource}}',
    },
  },
} as const;
