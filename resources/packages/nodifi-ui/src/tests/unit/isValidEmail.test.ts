import { describe, expect, it } from 'vitest';
import { isValidEmail } from '../../utils';

describe('isValidEmail function', () => {
  it('should check if the given value is a valid email', () => {
    expect(isValidEmail('johndoe@gmail.com')).toBe(true);
    expect(isValidEmail('johndoe.com')).toBe(false);
    expect(isValidEmail('123456')).toBe(false);
    expect(isValidEmail('john_doe15@gmail.com')).toBe(true);
  });
});
