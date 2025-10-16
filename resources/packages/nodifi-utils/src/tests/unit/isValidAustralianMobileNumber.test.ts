import { describe, expect, test } from 'vitest';
import { isValidAustralianMobileNumberPrefix } from '../../isValidAustralianMobileNumber';

describe('isValidAustralianMobileNumber function', () => {
  test.each([
    { mobileNumber: '0431772377', expected: true },
    { mobileNumber: '0123456789', expected: false },
    { mobileNumber: '3242', expected: false },
  ])('isValidAustralianMobileNumber($mobileNumber) -> $expected', ({ mobileNumber, expected }) => {
    expect(isValidAustralianMobileNumberPrefix(mobileNumber)).toBe(expected);
  });
});

describe('isValidAustralianMobileNumberPrefix function', () => {
  test.each([
    { mobileNumber: '0', expected: true },
    { mobileNumber: '6', expected: true },
    { mobileNumber: '61', expected: true },
    { mobileNumber: '614', expected: true },
    { mobileNumber: '+614', expected: true },
    { mobileNumber: '0423', expected: true },
    { mobileNumber: '0431772377', expected: true },
    { mobileNumber: '61431772377', expected: true },
    { mobileNumber: '+61431772377', expected: true },
    { mobileNumber: '0431 772 377', expected: true },
    { mobileNumber: '61 431 772 377', expected: true },
    { mobileNumber: '+61 431 772 377', expected: true },
    { mobileNumber: '612', expected: false },
    { mobileNumber: '023', expected: false },
    { mobileNumber: '+52', expected: false },
    { mobileNumber: '62', expected: false },
    { mobileNumber: '0123456789', expected: false },
    { mobileNumber: '04317723771', expected: false },
    { mobileNumber: '3242', expected: false },
  ])('isValidAustralianMobileNumberPrefix($mobileNumber) -> $expected', ({ mobileNumber, expected }) => {
    expect(isValidAustralianMobileNumberPrefix(mobileNumber)).toBe(expected);
  });
});
