import { describe, expect, it } from 'vitest';
import { isValidAccountNumber } from '../../isValidAccountNumber';

describe('isValidAccountNumber function', () => {
  it('should check if the given value is a account number', () => {
    expect(isValidAccountNumber('test')).toBe(false);
    expect(isValidAccountNumber('null')).toBe(false);
    expect(isValidAccountNumber('undefined')).toBe(false);
    expect(isValidAccountNumber('234 343')).toBe(true);
    expect(isValidAccountNumber('234343')).toBe(true);
  });
});
