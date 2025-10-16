import { describe, expect, it } from 'vitest';
import { isValidEmail } from '../../isValidEmail';

describe('isValidEmail function', () => {
  it('should check if the given value is a valid email', () => {
    expect(isValidEmail('johndoe@gmail.com')).toBe(true);
    expect(isValidEmail('johndoe.com')).toBe(false);
    expect(isValidEmail('123456')).toBe(false);
    expect(isValidEmail('john_doe15@lmg.broker')).toBe(true);
    expect(isValidEmail('firstname+lastname@example.com')).toBe(true);
    expect(isValidEmail('()<>[]:;@\,!\"example.com')).toBe(true);
  });
});
