import { NodifiEnumValuesFrequency } from '@nodifi/types';
import { describe, expect, it } from 'vitest';
import { calculateTermsInMonths } from '../../calculateTermInMonths';

describe('calculateTermsInMonths', () => {
  it('should return the correct term in months for annual frequency', () => {
    expect(calculateTermsInMonths(1, NodifiEnumValuesFrequency.Annual)).toBe('12');
    expect(calculateTermsInMonths(25, NodifiEnumValuesFrequency.Annual)).toBe('300');
    expect(calculateTermsInMonths(50, NodifiEnumValuesFrequency.Annual)).toBe('600');
    expect(calculateTermsInMonths(200, NodifiEnumValuesFrequency.Annual)).toBe('2400');
  });

  it('should return the correct term in months for half-yearly frequency', () => {
    expect(calculateTermsInMonths(1, NodifiEnumValuesFrequency.HalfYearly)).toBe('6');
    expect(calculateTermsInMonths(25, NodifiEnumValuesFrequency.HalfYearly)).toBe('150');
    expect(calculateTermsInMonths(50, NodifiEnumValuesFrequency.HalfYearly)).toBe('300');
    expect(calculateTermsInMonths(200, NodifiEnumValuesFrequency.HalfYearly)).toBe('1200');
  });

  it('should return the correct term in months for quarterly frequency', () => {
    expect(calculateTermsInMonths(1, NodifiEnumValuesFrequency.Quarterly)).toBe('3');
    expect(calculateTermsInMonths(25, NodifiEnumValuesFrequency.Quarterly)).toBe('75');
    expect(calculateTermsInMonths(50, NodifiEnumValuesFrequency.Quarterly)).toBe('150');
    expect(calculateTermsInMonths(200, NodifiEnumValuesFrequency.Quarterly)).toBe('600');
  });

  it('should return the correct term in months for fortnightly frequency', () => {
    expect(calculateTermsInMonths(1, NodifiEnumValuesFrequency.Fortnightly)).toBe('0');
    expect(calculateTermsInMonths(25, NodifiEnumValuesFrequency.Fortnightly)).toBe('12');
    expect(calculateTermsInMonths(50, NodifiEnumValuesFrequency.Fortnightly)).toBe('23');
    expect(calculateTermsInMonths(200, NodifiEnumValuesFrequency.Fortnightly)).toBe('92');
  });

  it('should return the correct term in months for weekly frequency', () => {
    expect(calculateTermsInMonths(1, NodifiEnumValuesFrequency.Weekly)).toBe('0');
    expect(calculateTermsInMonths(25, NodifiEnumValuesFrequency.Weekly)).toBe('6');
    expect(calculateTermsInMonths(50, NodifiEnumValuesFrequency.Weekly)).toBe('12');
    expect(calculateTermsInMonths(200, NodifiEnumValuesFrequency.Weekly)).toBe('46');
  });

  it('should return the correct term in months for daily frequency', () => {
    expect(calculateTermsInMonths(1, NodifiEnumValuesFrequency.Daily)).toBe('0');
    expect(calculateTermsInMonths(25, NodifiEnumValuesFrequency.Daily)).toBe('1');
    expect(calculateTermsInMonths(50, NodifiEnumValuesFrequency.Daily)).toBe('2');
    expect(calculateTermsInMonths(200, NodifiEnumValuesFrequency.Daily)).toBe('7');
  });

  it('should return the same term for monthly frequency', () => {
    expect(calculateTermsInMonths(1, NodifiEnumValuesFrequency.Monthly)).toBe('1');
    expect(calculateTermsInMonths(25, NodifiEnumValuesFrequency.Monthly)).toBe('25');
    expect(calculateTermsInMonths(50, NodifiEnumValuesFrequency.Monthly)).toBe('50');
    expect(calculateTermsInMonths(200, NodifiEnumValuesFrequency.Monthly)).toBe('200');
  });

  it('should handle zero terms correctly', () => {
    expect(calculateTermsInMonths(0, NodifiEnumValuesFrequency.Monthly)).toBe('0');
    expect(calculateTermsInMonths(0, NodifiEnumValuesFrequency.Annual)).toBe('0');
  });
});
