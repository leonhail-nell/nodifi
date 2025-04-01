import sum from 'lodash/sum';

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

  const check = digits.pop();

  const complement = 10 - (sum(digits.map((num, index) => num * (8 - index))) % 10);

  return (complement === 10 ? 0 : complement) === check;
};
