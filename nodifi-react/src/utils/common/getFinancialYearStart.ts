import { setMonth, startOfMonth } from 'date-fns';

/**
 * get a the financial year start
 *
 * @param value - The financial year.
 * @returns The financial year start value.
 */
export function getFinancialYearStart(year: string): Date {
  return startOfMonth(setMonth(year, 6));
}
