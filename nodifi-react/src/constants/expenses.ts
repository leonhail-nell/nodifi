import { NodifiEnumKindsExpense, NodifiEnumValuesFrequency } from '@/types/enums';
import { t } from 'i18next';
import '../i18n';

export const situationOptions = [
  {
    value: NodifiEnumKindsExpense.EmployerProvided,
    label: t(NodifiEnumKindsExpense.EmployerProvided, { ns: 'kinds' }),
  },
  { value: NodifiEnumKindsExpense.Boarder, label: t(NodifiEnumKindsExpense.Boarder, { ns: 'kinds' }) },
  {
    value: NodifiEnumKindsExpense.LivingWithParents,
    label: t(NodifiEnumKindsExpense.LivingWithParents, { ns: 'kinds' }),
  },
  { value: NodifiEnumKindsExpense.RenterAgent, label: t(NodifiEnumKindsExpense.RenterAgent, { ns: 'kinds' }) },
  { value: NodifiEnumKindsExpense.RenterPrivate, label: t(NodifiEnumKindsExpense.RenterPrivate, { ns: 'kinds' }) },
] as const;

export const expensesFrequencyOptions = [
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
  {
    value: NodifiEnumValuesFrequency.Annual,
    label: NodifiEnumValuesFrequency.Annual,
  },
] as const;
