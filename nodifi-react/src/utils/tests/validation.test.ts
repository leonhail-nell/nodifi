import { describe, expect, it } from 'vitest';
import { isNonFutureDate, isValidAustralianPhoneNumber, isValidVIN } from '../common/validation';

describe('isValidAustralianPhoneNumber function', () => {
  it('should check if number is a valid AU phone number', () => {
    expect(isValidAustralianPhoneNumber('0423373772')).toBe(true);
    expect(isValidAustralianPhoneNumber('0255515678')).toBe(true);
    expect(isValidAustralianPhoneNumber('123456789')).toBe(false);
  });
});

describe('isValidVIN function', () => {
  it('should check if vin number is valid', () => {
    expect(isValidVIN('ZFAEFA261RX123456')).toBe(true);
    expect(isValidVIN('test')).toBe(false);
  });
});

describe('isNonFutureDate function', () => {
  it('should check if date is non future date', () => {
    expect(isNonFutureDate(new Date(2021, 6, 1))).toBe(true);
    expect(isNonFutureDate(new Date(2024, 6, 1))).toBe(false);
  });
});
