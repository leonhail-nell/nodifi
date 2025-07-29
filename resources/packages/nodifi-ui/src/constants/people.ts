import {
  ApplicationFormsEnumsIdInformationType,
  EnumsApplicationsBankruptcyClaimed,
  NodifiEnumValuesCreditStatus,
  NodifiEnumValuesFrequency,
  NodifiEnumValuesGender,
  NodifiEnumValuesMaritalStatus,
} from '@nodifi/types';

export const MartialStatusOptions = [
  {
    label: 'Single',
    value: NodifiEnumValuesMaritalStatus.Single,
  },
  {
    label: 'DeFacto',
    value: NodifiEnumValuesMaritalStatus.DeFacto,
  },
  {
    label: 'Married',
    value: NodifiEnumValuesMaritalStatus.Married,
  },
] as const;

export const MaritalValues: string[] = MartialStatusOptions.map((option) => option.value);

export const GenderOptions = [
  {
    label: 'Male',
    value: NodifiEnumValuesGender.Male,
  },
  {
    label: 'Female',
    value: NodifiEnumValuesGender.Female,
  },
  {
    label: 'Other',
    value: NodifiEnumValuesGender.Other,
  },
] as const;

export const CreditDefaultOptions = [
  { label: 'None', value: NodifiEnumValuesCreditStatus.NoInfringements },
  { label: 'Paid', value: NodifiEnumValuesCreditStatus.PaidInfringements },
  { label: 'Unpaid', value: NodifiEnumValuesCreditStatus.UnpaidInfringements },
] as const;

export const BankruptcyStatusOptions = [
  { label: 'None', value: EnumsApplicationsBankruptcyClaimed.Never },
  { label: 'Current', value: EnumsApplicationsBankruptcyClaimed.Current },
  { label: 'Discharged', value: EnumsApplicationsBankruptcyClaimed.Discharged },
] as const;

export const BankruptcyPart9Options = [
  { label: 'Yes', value: true },
  { label: 'No', value: false },
] as const;

export const MinMaxCreditScoreValues = {
  minValue: -9999,
  maxValue: 9999,
} as const;

export const PeopleFrequencyOptions = [
  {
    value: NodifiEnumValuesFrequency.Weekly,
    label: NodifiEnumValuesFrequency.Weekly,
  },
  {
    value: NodifiEnumValuesFrequency.Fortnightly,
    label: NodifiEnumValuesFrequency.Fortnightly,
  },
  {
    value: NodifiEnumValuesFrequency.Monthly,
    label: NodifiEnumValuesFrequency.Monthly,
  },
];

export const IndividualIDInformationType = [
  {
    id: ApplicationFormsEnumsIdInformationType.DriversLicence,
    label: ApplicationFormsEnumsIdInformationType.DriversLicence,
    value: ApplicationFormsEnumsIdInformationType.DriversLicence,
  },
  {
    id: ApplicationFormsEnumsIdInformationType.Medicare,
    label: ApplicationFormsEnumsIdInformationType.Medicare,
    value: ApplicationFormsEnumsIdInformationType.Medicare,
  },
  {
    id: ApplicationFormsEnumsIdInformationType.Passport,
    label: ApplicationFormsEnumsIdInformationType.Passport,
    value: ApplicationFormsEnumsIdInformationType.Passport,
  },
  {
    id: ApplicationFormsEnumsIdInformationType.ProofOfAge,
    label: ApplicationFormsEnumsIdInformationType.ProofOfAge,
    value: ApplicationFormsEnumsIdInformationType.ProofOfAge,
  },
];
