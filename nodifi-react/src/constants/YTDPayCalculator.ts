import { KeyOfYTDPayCalculatorOutput } from '@/types';
import { CalculatorsYearToDateWagesEnumsFrequency } from '@/types/enums';
import { getYear } from 'date-fns';

export const ytdPayCalculatorHeader: { text: string; field: KeyOfYTDPayCalculatorOutput }[] = [
  { text: 'Amount Per Cycle', field: 'amountPerCycle' },
  { text: 'Annualised Amount', field: 'annualisedAmount' },
  { text: 'Monthly', field: 'ytdMonthly' },
];

export const ytdPayCalculatorFinancialYear: { label: string; value: string }[] = Array.from(
  { length: 3 },
  (_, index) => ({
    label: `${getYear(new Date()) - (index + 1)}/${(getYear(new Date()) - index) % 100}`,
    value: (getYear(new Date()) - (index + 1)).toString(),
  })
);

export const ytdPayCalculatorFrequency = [
  CalculatorsYearToDateWagesEnumsFrequency.Weekly,
  CalculatorsYearToDateWagesEnumsFrequency.Monthly,
  CalculatorsYearToDateWagesEnumsFrequency.Fortnightly,
  CalculatorsYearToDateWagesEnumsFrequency.BiMonthly,
];
