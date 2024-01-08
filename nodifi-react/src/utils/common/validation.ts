/**
 * Checks if the provided string is a valid Australian phone number.
 *
 * Australian phone numbers can have several formats:
 * - Landline numbers (with area code): 02, 03, 07, 08 followed by 8 digits.
 * - Mobile numbers: Start with 04, followed by 8 or 9 digits.
 * - 13 numbers: Start with 13, followed by 4 digits.
 * - 1300 numbers: Start with 1300, followed by 6 digits.
 * - Premium numbers: Start with 1800, 1900, or 1902, followed by 6 digits.
 *
 * @param value - The string to be tested against the Australian phone number format.
 * @returns - Returns true if the string matches an Australian phone number format, false otherwise.
 */
export const isValidAustralianPhoneNumber = (value: string): boolean => {
  const numberRegex = /(^1300\d{6}$)|(^1800|1900|1902\d{6}$)|(^0[2|3|7|8]{1}[0-9]{8}$)|(^13\d{4}$)|(^04\d{2,3}\d{6}$)/;

  return numberRegex.test(value);
};

/**
 * Validates a Vehicle Identification Number (VIN).
 *
 * A VIN is a 17 character alpha-numeric string that is used to uniquely identify motor vehicles.
 * The VIN must not contain the characters "I", "O", and "Q" to avoid confusion with the digits 1 and 0.
 *
 * @param value - The VIN string to validate.
 * @returns - Returns true if the string is a valid VIN, false otherwise.
 */
export const isValidVIN = (value: string): boolean => {
  const vinRegex = /^[A-HJ-NPR-Z0-9]{17}$/;

  return vinRegex.test(value);
};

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
