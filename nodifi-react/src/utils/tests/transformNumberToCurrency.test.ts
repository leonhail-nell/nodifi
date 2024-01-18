import { describe, expect, it } from 'vitest';
import {
  transformCurrencyToStringNumeric,
  transformNumberToCurrency,
  transformStringToCurrency,
} from '../common/transformNumberToCurrency';

describe('transformNumberToCurrency function', () => {
  it('should transform number to currency', () => {
    expect(transformNumberToCurrency(1200)).toBe('1,200');
  });
});

describe('transformStringToCurrency function', () => {
  it('should transform string to currency', () => {
    expect(transformStringToCurrency('1000')).toBe('1,000');
  });
});

describe('transformCurrencyToStringNumeric function', () => {
  it('should transform string to numeric', () => {
    expect(transformCurrencyToStringNumeric('1234')).toBe('1234');
  });
});
