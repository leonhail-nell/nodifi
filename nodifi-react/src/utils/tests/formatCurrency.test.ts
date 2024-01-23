import currency from 'currency.js';
import { describe, expect, it } from 'vitest';
import { formatCurrency } from '../common/formatCurrency';

describe('formatCurrency function', () => {
  it('it should format strings', () => {
    expect(formatCurrency('1000')).toBe('$ 1,000.00');
    expect(formatCurrency('10000')).toBe('$ 10,000.00');
    expect(formatCurrency('100000')).toBe('$ 100,000.00');
    expect(formatCurrency('1000000')).toBe('$ 1,000,000.00');
  });

  it('should format numbers', () => {
    expect(formatCurrency(100.0)).toBe('$ 100.00');
    expect(formatCurrency(1000.0)).toBe('$ 1,000.00');
    expect(formatCurrency(10000.0)).toBe('$ 10,000.00');
    expect(formatCurrency(100000.0)).toBe('$ 100,000.00');
    expect(formatCurrency(1000000.0)).toBe('$ 1,000,000.00');
  });

  it('should handle currency objects', () => {
    expect(formatCurrency(currency(1000))).toBe('$ 1,000.00');
    expect(formatCurrency(currency('10000'))).toBe('$ 10,000.00');
    expect(formatCurrency(currency('100000'))).toBe('$ 100,000.00');
    expect(formatCurrency(currency('1000000'))).toBe('$ 1,000,000.00');
  });
});
