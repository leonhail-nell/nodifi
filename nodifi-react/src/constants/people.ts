import {
  EnumsApplicationsBankruptcyClaimed,
  NodifiEnumValuesCreditStatus,
  NodifiEnumValuesGender,
  NodifiEnumValuesMaritalStatus,
} from '@/types/enums';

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
