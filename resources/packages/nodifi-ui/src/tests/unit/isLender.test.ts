import { isLender } from '@nodifi/utils';
import { describe, expect, it } from 'vitest';

describe('isLender', () => {
  it('returns true for valid lender strings', () => {
    expect(isLender('plenti')).toBe(true);
  });

  it('returns false for invalid lender strings', () => {
    expect(isLender('plenti-of-invalid-lenders')).toBe(false);
  });
});
