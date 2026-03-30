import { describe, expect, it } from 'vitest';
import { formatCurrencyCompact } from '../../formatCurrencyCompact';

describe('formatCurrencyCompact', () => {
  it('should format values under 1,000 as plain dollars', () => {
    expect(formatCurrencyCompact(0)).toBe('$0');
    expect(formatCurrencyCompact(500)).toBe('$500');
    expect(formatCurrencyCompact(999)).toBe('$999');
  });

  it('should format thousands with k suffix', () => {
    expect(formatCurrencyCompact(1_000)).toBe('$1k');
    expect(formatCurrencyCompact(5_000)).toBe('$5k');
    expect(formatCurrencyCompact(40_000)).toBe('$40k');
    expect(formatCurrencyCompact(150_000)).toBe('$150k');
    expect(formatCurrencyCompact(999_999)).toBe('$1,000.0k');
  });

  it('should format millions with M suffix', () => {
    expect(formatCurrencyCompact(1_000_000)).toBe('$1.0M');
    expect(formatCurrencyCompact(1_500_000)).toBe('$1.5M');
    expect(formatCurrencyCompact(10_000_000)).toBe('$10.0M');
    expect(formatCurrencyCompact(25_750_000)).toBe('$25.8M');
  });

  it('should handle negative values', () => {
    expect(formatCurrencyCompact(-5_000)).toBe('-$5k');
    expect(formatCurrencyCompact(-1_500_000)).toBe('-$1.5M');
    expect(formatCurrencyCompact(-500)).toBe('-$500');
  });
});
