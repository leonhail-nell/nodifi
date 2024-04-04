import { setMonth, startOfMonth, subYears } from 'date-fns';

/**
 * get a the financial year start
 *
 * @param value - The financial year.
 * @returns The financial year start value.
 */
export function getFinancialYearStart(year: string): Date {
  return subYears(startOfMonth(setMonth(year, 6)), 1);
}
