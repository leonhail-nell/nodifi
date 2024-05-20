/**
 * Checks if the provided string is a valid Australian mobile number.
 *
 * - Mobile numbers: Start with 04, followed by 8 digits.
 *
 * @param value - The string to be tested against the Australian mobile format.
 * @returns - Returns true if the string matches an Australian phone number format, false otherwise.
 */
export const isValidAustralianMobileNumber = (value: string): boolean => {
  const numberRegex = /^04\d{8}$/;

  return numberRegex.test(value);
};
