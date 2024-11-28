import { sum } from 'lodash';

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

  if (digits[0] === undefined) {
    return false;
  }

  digits[0] = digits[0] - 1;

  return sum(digits.map((num, index) => num * (WEIGHTS[index] ?? -1))) % 89 === 0;
};
