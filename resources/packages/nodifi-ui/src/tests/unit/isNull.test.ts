import { isNull } from '@nodifi/utils';
import { describe, expect, test } from 'vitest';

describe('isNull function', () => {
  test.each([
    [null, true],
    [undefined, false],
    ['foo', false],
    [{}, false],
    [[], false],
    [420, false],
  ])('isNull(%i) -> %i', (a, expected) => {
    expect(isNull(a)).toBe(expected);
  });
});
