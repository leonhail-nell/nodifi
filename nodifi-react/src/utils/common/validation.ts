import sum from 'lodash/sum';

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

/**
 * Checks if the provided string is a correctly formatted ABN
 *
 * This logic is based on the documentation found at the following URL:
 * https://abr.business.gov.au/Help/AbnFormat
 *
 * @param value - The ABN input to be validated
 * @returns - Returns true if the provided string is a valid ABN as per the rules above
 */
export const isValidABN = (value: string): boolean => {
  if (!value) {
    return false;
  }

  const WEIGHTS = [10, 1, 3, 5, 7, 9, 11, 13, 15, 17, 19];
  const strippedValue = value.replace(/[^0-9]+/g, '');

  if (strippedValue.length !== 11) {
    return false;
  }

  const digits = strippedValue.split('').map((str) => Number(str));
  digits[0] -= 1;

  return sum(digits.map((num, index) => num * (WEIGHTS[index] ?? -1))) % 89 === 0;
};

/**
 * Checks if the provided string is a correctly calculated ACN
 *
 * This logic is based on the documentation found at the following URL
 * https://asic.gov.au/for-business/registering-a-company/steps-to-register-a-company/australian-company-numbers/australian-company-number-digit-check/
 *
 * @param value - The ACN input to be validated
 * @returns - Returns true if the provided string is a valid ACN as per the rules above
 */
export const isValidACN = (value: string): boolean => {
  if (!value) {
    return false;
  }

  const strippedValue = value.replace(/[^0-9]+/g, '');

  if (strippedValue.length !== 9) {
    return false;
  }

  const digits = strippedValue.split('').map((str) => Number(str));
  const complement = 10 - (sum(digits.map((num, index) => num * (8 - index))) % 10);

  return complement === digits.pop();
};
