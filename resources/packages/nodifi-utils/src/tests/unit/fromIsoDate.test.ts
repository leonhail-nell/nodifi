import { beforeAll, describe, expect, test, vi } from 'vitest';
import { fromIsoDate } from '../../fromIsoDate';

beforeAll(() => {
  vi.setSystemTime(new Date(2020, 0, 1));
});

describe('fromIsoDate function', () => {
  test.each([
    {
      input: '2020-01-01',
      expected: new Date(2020, 0, 1),
    },
    {
      input: '2021-12-25',
      expected: new Date(2021, 11, 25),
    },
    {
      input: '2019-02-28',
      expected: new Date(2019, 1, 28),
    },
    {
      input: '2020-02-29',
      expected: new Date(2020, 1, 29), // Leap year
    },
    {
      input: '1990-06-15',
      expected: new Date(1990, 5, 15),
    },
    {
      input: null,
      expected: null,
    },
  ])('fromIsoDate($input) -> $expected', ({ input, expected }) => {
    expect(fromIsoDate(input)).toEqual(expected);
  });

  test('returns date with time set to zero', () => {
    const result = fromIsoDate('2020-01-01');
    expect(result?.getHours()).toBe(0);
    expect(result?.getMinutes()).toBe(0);
    expect(result?.getSeconds()).toBe(0);
    expect(result?.getMilliseconds()).toBe(0);
  });

  test('handles edge cases', () => {
    expect(fromIsoDate('')).toBe(null); // Empty string returns null
    expect(fromIsoDate('invalid-date')).toEqual(new Date(NaN)); // Invalid date for malformed string
  });
});
