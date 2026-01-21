import { beforeAll, describe, expect, test, vi } from 'vitest';
import { toIsoDate } from '../../toIsoDate';

beforeAll(() => {
  vi.setSystemTime(new Date(2020, 0, 1));
});

describe('toIsoDate function', () => {
  test.each([
    {
      input: new Date(2020, 0, 1),
      expected: '2020-01-01',
    },
    {
      input: new Date(2021, 11, 25),
      expected: '2021-12-25',
    },
    {
      input: new Date(2019, 1, 28),
      expected: '2019-02-28',
    },
    {
      input: new Date(2020, 1, 29), // Leap year
      expected: '2020-02-29',
    },
    {
      input: new Date(1990, 5, 15),
      expected: '1990-06-15',
    },
    {
      input: null,
      expected: null,
    },
  ])('toIsoDate($input) -> $expected', ({ input, expected }) => {
    expect(toIsoDate(input)).toBe(expected);
  });

  test('handles dates with time components', () => {
    const dateWithTime = new Date(2020, 0, 1, 15, 30, 45, 123);
    expect(toIsoDate(dateWithTime)).toBe('2020-01-01');
  });

  test('handles invalid dates', () => {
    const invalidDate = new Date('invalid');
    expect(toIsoDate(invalidDate)).toBe(null);
  });

  test('handles edge case dates', () => {
    expect(toIsoDate(new Date(2000, 0, 1))).toBe('2000-01-01'); // Y2K
    expect(toIsoDate(new Date(1999, 11, 31))).toBe('1999-12-31'); // End of millennium
  });
});
