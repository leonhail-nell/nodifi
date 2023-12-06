import { KeyOfYTDWageCalculatorOutput } from '@/types';
import { CalculatorsEnumFrequency } from '@/types/enums';

export const wageCalculatorHeader: { text: string; field: KeyOfYTDWageCalculatorOutput }[] = [
  { text: 'Amount Per Cycle', field: 'amountPerCycle' },
  { text: 'Annualised Amount', field: 'annualisedAmount' },
  { text: 'Monthly', field: 'ytdMonthly' },
];

export const wageCalculatorFinancialYear: string[] = Array.from({ length: 7 }, (_, index) =>
  (new Date().getFullYear() + index).toString()
);

export const wageCalculatorFrequency = [
  CalculatorsEnumFrequency.Weekly,
  CalculatorsEnumFrequency.Monthly,
  CalculatorsEnumFrequency.Fortnightly,
  CalculatorsEnumFrequency.BiMonthly,
];
