import { describe, expect, it } from 'vitest';
import { formatAbnAcn } from '../../formatAbnAcn';

describe('formatAbnAcn function', () => {
  it('should format number', () => {
    expect(formatAbnAcn('123456789')).toBe('123 456 789');
    expect(formatAbnAcn('123456789023')).toBe('123 456 789 023');
    expect(formatAbnAcn('12345678902')).toBe('12 345 678 902');
  });

  it('should strip existing spaces before formatting', () => {
    expect(formatAbnAcn('123 456 789')).toBe('123 456 789');
    expect(formatAbnAcn('12 345 678 902')).toBe('12 345 678 902');
    expect(formatAbnAcn('1 2 3 4 5 6 7 8 9')).toBe('123 456 789');
  });

  it('should strip plus signs before formatting', () => {
    expect(formatAbnAcn('+123456789')).toBe('123 456 789');
    expect(formatAbnAcn('123+456+789')).toBe('123 456 789');
    expect(formatAbnAcn('+12+345+678+902+')).toBe('12 345 678 902');
  });

  it('should strip both spaces and plus signs', () => {
    expect(formatAbnAcn('+ 123 456 789')).toBe('123 456 789');
    expect(formatAbnAcn('12 +345 +678 902')).toBe('12 345 678 902');
  });

  it('should return empty string for undefined or empty input', () => {
    expect(formatAbnAcn(undefined)).toBe('');
    expect(formatAbnAcn('')).toBe('');
    expect(formatAbnAcn('   ')).toBe('');
    expect(formatAbnAcn('+++')).toBe('');
    expect(formatAbnAcn('+ + +')).toBe('');
  });
});
