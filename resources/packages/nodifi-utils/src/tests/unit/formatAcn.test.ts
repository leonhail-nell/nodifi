import { describe, expect, it } from 'vitest';
import { formatAcn } from '../../formatAcn';

describe('calls formatAcn', () => {
  it('should return a correctly formatted string', () => {
    expect(formatAcn('111111111')).toBe('111 111 111');
  });

  it('should return an empty string when given an empty string', () => {
    expect(formatAcn('')).toBe('');
  });

  it('should return the input string when it is already formatted correctly', () => {
    expect(formatAcn('222222222')).toBe('222 222 222');
  });

  it("shouldn't format string if incorrect length", () => {
    expect(formatAcn('2222')).toBe('2222');
  });

  it("shouldn't format string if it contains non numeric characters", () => {
    expect(formatAcn('abcde6789')).toBe('abcde6789');
  });
});
