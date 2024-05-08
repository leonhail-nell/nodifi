import { KeyOfYTDPayCalculatorOutput } from '@/types';
import { CalculatorsYearToDateWagesEnumsFrequency } from '@/types/enums';

export const ytdPayCalculatorHeader: { text: string; field: KeyOfYTDPayCalculatorOutput }[] = [
  { text: 'Amount Per Cycle', field: 'amountPerCycle' },
  { text: 'Annualised Amount', field: 'annualisedAmount' },
  { text: 'Monthly', field: 'ytdMonthly' },
];

export const ytdPayCalculatorFinancialYear: string[] = Array.from({ length: 7 }, (_, index) =>
  (new Date().getFullYear() - 1 + index).toString()
);

export const ytdPayCalculatorFrequency = [
  CalculatorsYearToDateWagesEnumsFrequency.Weekly,
  CalculatorsYearToDateWagesEnumsFrequency.Monthly,
  CalculatorsYearToDateWagesEnumsFrequency.Fortnightly,
  CalculatorsYearToDateWagesEnumsFrequency.BiMonthly,
];
