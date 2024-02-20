import {
  EnumsApplicationsBankruptcyStatus,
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
  { label: 'None', value: EnumsApplicationsBankruptcyStatus.Never },
  { label: 'Current', value: EnumsApplicationsBankruptcyStatus.Current },
  { label: 'Discharged', value: EnumsApplicationsBankruptcyStatus.Discharged },
] as const;

export const BankruptcyPart9Options = [
  { label: 'Yes', value: true },
  { label: 'No', value: false },
] as const;
