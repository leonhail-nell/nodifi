import { beforeAll, describe, expect, test, vi } from 'vitest';
import { isOver18 } from '../../isOver18';

beforeAll(() => {
  vi.setSystemTime(new Date(2020, 0, 1));
});

describe('isOver18 function', () => {
  test.each([
    {
      date: new Date(2002, 0, 1),
      expected: true,
    },
    {
      date: new Date(2002, 0, 2),
      expected: false,
    },
    {
      date: new Date(2001, 11, 31),
      expected: true,
    },
    {
      date: new Date(2020, 0, 1),
      expected: false,
    },
  ])('isOver18($date) -> $expected', ({ date, expected }) => {
    expect(isOver18(date)).toBe(expected);
  });
});
