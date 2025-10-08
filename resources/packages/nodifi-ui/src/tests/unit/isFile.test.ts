import { isFile } from '@nodifi/utils';
import { describe, expect, it } from 'vitest';

describe('isFile function', () => {
  it('should check if the given value is a file type', () => {
    const file = new File([], 'picture.png');
    expect(isFile('file')).toBe(false);
    expect(isFile(234)).toBe(false);
    expect(isFile(null)).toBe(false);
    expect(isFile(undefined)).toBe(false);
    expect(isFile(file)).toBe(true);
  });
});
