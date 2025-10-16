import { beforeAll, describe, expect, it, vi } from 'vitest';
import { isNonFutureDate } from '../../isNonFutureDate';
import { isValidABN } from '../../isValidABN';
import { isValidACN } from '../../isValidACN';
import { isValidAustralianPhoneNumber } from '../../isValidAustralianPhoneNumber';
import { isValidVIN } from '../../isValidVIN';

beforeAll(() => {
  vi.setSystemTime(new Date(2020, 0, 1));
});

describe('isValidAustralianPhoneNumber function', () => {
  it('should check if number is a valid AU phone number', () => {
    expect(isValidAustralianPhoneNumber('0423373772')).toBe(true);
    expect(isValidAustralianPhoneNumber('0255515678')).toBe(true);
    expect(isValidAustralianPhoneNumber('123456789')).toBe(false);
  });

  it('should check if vin number is valid', () => {
    expect(isValidVIN('ZFAEFA261RX123456')).toBe(true);
    expect(isValidVIN('test')).toBe(false);
  });

  it('should check if date is non future date', () => {
    expect(isNonFutureDate(new Date(2000, 6, 1))).toBe(true);
    expect(isNonFutureDate(new Date(2024, 6, 1))).toBe(false);
  });

  it.each(['51824753556', '51 824 753 556'])('should return true for valid ABNs', (abn) => {
    expect(isValidABN(abn)).toBe(true);
  });

  it.each(['19 619 419 018', '98 853 373 80a', '60-605-304-596', '01 824 753 557'])(
    'should return false for invalid ABNs',
    (abn) => {
      expect(isValidABN(abn)).toBe(false);
    }
  );

  it.each(['002 249 998', '002249998', '006 249 976', '010 249 966', '008 749 979', '003 249 992', '605 427 870'])(
    'should return true for valid ACNs',
    (abn) => {
      expect(isValidACN(abn)).toBe(true);
    }
  );

  it.each(['51 824 753 556', '51824753556', 'dasdasd', '006 249 977'])(
    'should return false for invalid ACNs',
    (abn) => {
      expect(isValidACN(abn)).toBe(false);
    }
  );
});
