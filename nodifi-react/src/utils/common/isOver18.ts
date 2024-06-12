import { differenceInYears } from 'date-fns';

/**
 * Checks if the provided date is over or equal to 18 years ago.
 *
 * @param date - The date to check
 * @returns - Returns true if the provided date is equal to or over 18 years ago, false otherwise.
 */
export const isOver18 = (date: Date) => {
  return differenceInYears(new Date(), date) >= 18;
};
