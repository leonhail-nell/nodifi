/**
 * Checks if the provided string is a valid Account number
 *
 * @param value - The Account number input to be validated
 * @returns - Returns true if the provided string is a valid Account Number
 */
export const isValidAccountNumber = (value: string): boolean => {
  const accountNumberRegex = /^[0-9\s]+$/;

  return accountNumberRegex.test(value);
};
