import { describe, expect, test } from 'vitest';
import { calculateYearsToAdd } from '../../generateYearsOptions';

describe('Calculated the active years based on scorecard config', () => {
  test.each([
    { toYear: '2022', periodLength: 1, expected: ['2022'] },
    { toYear: '2023', periodLength: 2, expected: ['2023', '2022'] },
    { toYear: '2022', periodLength: 3, expected: ['2022', '2021', '2020'] },
    { toYear: '2020', periodLength: 3, expected: ['2020', '2019', '2018'] },
    { toYear: '2020', periodLength: 4, expected: ['2020', '2019', '2018', '2017'] },
    { toYear: '2023', periodLength: 2, expected: ['2023', '2022'] },
  ])('calculateYearsToAdd($a, $b) -> $expected', ({ toYear, periodLength, expected }) => {
    expect(calculateYearsToAdd(toYear, periodLength)).toStrictEqual(expected);
  });
});
