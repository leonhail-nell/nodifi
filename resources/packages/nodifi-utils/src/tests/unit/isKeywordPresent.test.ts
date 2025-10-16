import { describe, expect, it } from 'vitest';
import { isKeywordPresent } from '../../isKeywordPresent';

describe('isKeywordPresent', () => {
  it('returns true if keyword exists', () => {
    expect(isKeywordPresent('Fox', 'A quick brown fox')).toBe(true);
  });

  it('returns false if keyword do not exist', () => {
    expect(isKeywordPresent('john', 'A quick brown fox')).toBe(false);
  });
});
