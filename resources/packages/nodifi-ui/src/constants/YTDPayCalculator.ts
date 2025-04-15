import { CalculatorsYearToDateWagesEnumsFrequency } from '@nodifi/types';
import { addYears, getYear, subYears } from 'date-fns';
import { KeyOfYTDPayCalculatorOutput } from '../types';

export const ytdPayCalculatorHeader: { text: string; field: KeyOfYTDPayCalculatorOutput }[] = [
  { text: 'Amount Per Cycle', field: 'amountPerCycle' },
  { text: 'Annualised Amount', field: 'annualisedAmount' },
  { text: 'Monthly', field: 'ytdMonthly' },
];

export const ytdPayCalculatorFinancialYear: { label: string; value: string }[] = Array.from(
  { length: 4 },
  (_, index) => ({
    label: `${getYear(subYears(new Date(), index))}/${getYear(subYears(addYears(new Date(), 1), index)) % 100}`,
    value: getYear(subYears(new Date(), index)).toString(),
  })
);

export const ytdPayCalculatorFrequency = [
  CalculatorsYearToDateWagesEnumsFrequency.Weekly,
  CalculatorsYearToDateWagesEnumsFrequency.Monthly,
  CalculatorsYearToDateWagesEnumsFrequency.Fortnightly,
  CalculatorsYearToDateWagesEnumsFrequency.BiMonthly,
];
