import { describe, expect, it } from 'vitest';
import { formatAbn } from '../../formatAbn';

describe('calls formatAbn', () => {
  it('should return a correctly formatted string', () => {
    expect(formatAbn('11111111111')).toBe('11 111 111 111');
  });

  it('should return an empty string when given an empty string', () => {
    expect(formatAbn('')).toBe('');
  });

  it('should return the input string when it is already formatted correctly', () => {
    expect(formatAbn('12 345 678 901')).toBe('12 345 678 901');
  });

  it("shouldn't format string if incorrect length", () => {
    expect(formatAbn('2222')).toBe('2222');
  });

  it("shouldn't format string if it contains non numeric characters", () => {
    expect(formatAbn('abcde6789')).toBe('abcde6789');
  });
});
