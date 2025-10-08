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

/**
 * Similar to above, this confirms string is conforming to be a possible
 * Australian mobile number.
 *
 * Mobile numbers: Start with 04, 61 or +61 followed by 8 digits.
 *
 * Regex is testing the following:
 * Matches a string starting with "+614" followed by up to 8 digits
 * Matches a string starting with "614" followed by up to 8 digits
 * Matches a string starting with "04" followed by up to 8 digits
 * Matches prefix is either "+61" "61" or "0"
 *
 * @param value - The string being enter could conform to the Australian mobile format (strips white space).
 * @returns - Returns true if the string is still within the realm of Australian phone number format parameters, false otherwise.
 */
export const isValidAustralianMobileNumberPrefix = (value: string): boolean => {
  const numberRegex = /^(?!^$)(?:(\+6[1]4\d{0,8})|([6][1][4]\d{0,8})|([0][4]\d{0,8})|(\+6[1]?)|([6][1]?)|([0]?))$/;

  return numberRegex.test(value.replaceAll(' ', ''));
};
