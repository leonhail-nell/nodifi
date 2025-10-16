import { describe, expect, it } from 'vitest';
import { formatBytes } from '../../formatBytes';

describe('formatBytes', () => {
  it.each([
    [10.123, '10.12 bytes'],
    [1_200, '1.2 KB'],
    [1_000_000, '1 MB'],
    [1_000_000_000, '1 GB'],
    [1_554_000_000, '1.55 GB'],
  ])('should return a correctly formatted amount of bytes', (bytes, expected) => {
    expect(formatBytes(bytes)).toBe(expected);
  });
});
