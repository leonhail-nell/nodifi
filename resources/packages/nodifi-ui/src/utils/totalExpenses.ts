import currency from 'currency.js';
import { formatCurrency } from './formatCurrency';

/**
 * Calculates the total expenses based on the given expense values.
 *
 * @param expenseValues - An array of string values representing the expenses.
 * @returns The formatted total expenses as a string.
 */
export const totalExpenses = (expenseValues: string[]) => {
  const total = expenseValues.reduce(
    (acc, curr) => {
      return acc.add(currency(curr));
    },
    currency(0, { precision: 0 })
  );

  return formatCurrency(total);
};
