import { isValidBSB } from '@nodifi/utils';
import { describe, expect, it } from 'vitest';

describe('isValidBSB function', () => {
  it('should check if the given value is a BSB number', () => {
    expect(isValidBSB('12334g')).toBe(false);
    expect(isValidBSB('test')).toBe(false);
    expect(isValidBSB('undefined')).toBe(false);
    expect(isValidBSB('234 343')).toBe(true);
    expect(isValidBSB('123-456')).toBe(true);
  });
});
