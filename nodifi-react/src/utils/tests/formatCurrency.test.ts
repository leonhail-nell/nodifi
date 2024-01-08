import { describe, expect, it } from 'vitest';
import { formatCurrency } from '../common/formatCurrency';

describe('formatCurrency function', () => {
  it('should remove thousand separators from the value', () => {
    expect(formatCurrency('1,000')).toBe('1000');
    expect(formatCurrency('10,000')).toBe('10000');
    expect(formatCurrency('100,000')).toBe('100000');
    expect(formatCurrency('1,000,000')).toBe('1000000');
  });

  it('should remove thousand separators from the value and not effect decimal place', () => {
    expect(formatCurrency('1,000.00')).toBe('1000.00');
    expect(formatCurrency('10,000.00')).toBe('10000.00');
    expect(formatCurrency('100,000.00')).toBe('100000.00');
    expect(formatCurrency('1,000,000.00')).toBe('1000000.00');
  });

  it('should not modify the value if there are no thousand separators', () => {
    expect(formatCurrency('1000')).toBe('1000');
    expect(formatCurrency('10000')).toBe('10000');
    expect(formatCurrency('100000')).toBe('100000');
    expect(formatCurrency('1000000')).toBe('1000000');
  });
});
