/**
 * Checks if the provided date is not in the future.
 *
 * This function compares the given date to the current date and time.
 * It validates that the given date is either the current date or a past date.
 * It's particularly useful for ensuring that a date value does not represent a future time point.
 *
 * @param value - The date to be checked.
 * @returns - Returns true if the provided date is today or a past date, false if it's in the future.
 */
export const isNonFutureDate = (value: Date): boolean => {
  return value <= new Date();
};
