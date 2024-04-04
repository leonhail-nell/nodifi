import { endOfMonth, setMonth } from 'date-fns';

/**
 * get a the financial year end
 *
 * @param value - The financial year.
 * @returns The financial year end value.
 */
export function getFinancialYearEnd(year: string): Date {
  return endOfMonth(setMonth(year, 5));
}
