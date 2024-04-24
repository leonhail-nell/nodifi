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
