import { NodifiEnumValuesGender, NodifiEnumValuesMaritalStatus } from '@/types/enums';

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
