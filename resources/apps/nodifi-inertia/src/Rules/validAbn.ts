import { sum } from 'lodash';

const WEIGHTS = [10, 1, 3, 5, 7, 9, 11, 13, 15, 17, 19];

export function validAbn(value: string): boolean {
  if (!value) {
    return false;
  }

  const strippedValue = value.replace(/[^0-9]+/g, '');

  if (strippedValue.length !== 11) {
    return false;
  }

  const digits = strippedValue.split('').map((str) => Number(str));

  if (digits[0] !== undefined) {
    digits[0] -= 1;
  }

  return sum(digits.map((num, index) => num * (WEIGHTS[index] ?? -1))) % 89 === 0;
}
