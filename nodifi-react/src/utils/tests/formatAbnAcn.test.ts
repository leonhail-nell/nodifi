import { describe, expect, it } from 'vitest';
import { formatAbnAcn } from '../common/formatAbnAcn';

describe('formatAbnAcn function', () => {
  it('should format number', () => {
    expect(formatAbnAcn('123456789')).toBe('123 456 789');
    expect(formatAbnAcn('123456789023')).toBe('123 456 789 023');
  });
});
