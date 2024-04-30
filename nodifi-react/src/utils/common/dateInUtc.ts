/**
 * Returns the date component of the `date` at the start of the day in UTC.
 * This effectively strips the time component from the `Date` object,
 * allowing us to send dates without time in payloads.
 */
export const dateInUtc = (date: Date | null): Date | null => {
  if (date === null) {
    return date;
  }

  return new Date(Date.UTC(date.getFullYear(), date.getMonth(), date.getDate()));
};
