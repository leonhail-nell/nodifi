import { KeyOfYTDPayCalculatorOutput } from '@/types';
import { CalculatorsYearToDateWagesEnumsFrequency } from '@/types/enums';
import { getYear } from 'date-fns';

export const ytdPayCalculatorHeader: { text: string; field: KeyOfYTDPayCalculatorOutput }[] = [
  { text: 'Amount Per Cycle', field: 'amountPerCycle' },
  { text: 'Annualised Amount', field: 'annualisedAmount' },
  { text: 'Monthly', field: 'ytdMonthly' },
];

export const ytdPayCalculatorFinancialYear: { label: string; value: string }[] = Array.from(
  { length: 7 },
  (_, index) => ({
    label: `${getYear(new Date()) - 1 + index}/${(getYear(new Date()) % 100) + index}`,
    value: (getYear(new Date()) - 1 + index).toString(),
  })
);

export const ytdPayCalculatorFrequency = [
  CalculatorsYearToDateWagesEnumsFrequency.Weekly,
  CalculatorsYearToDateWagesEnumsFrequency.Monthly,
  CalculatorsYearToDateWagesEnumsFrequency.Fortnightly,
  CalculatorsYearToDateWagesEnumsFrequency.BiMonthly,
];
