import { validMobile } from '@/Rules';
import { describe, expect, it } from 'vitest';

describe('validMobile', () => {
  it.each(['0411111111', '0412 345 678', '  04 11ff 23 23sdgf 54 ', 'asdfgas0499999999asdf'])(
    'should return true for valid mobiles',
    (mobile) => {
      expect(validMobile(mobile)).toBe(true);
    }
  );

  it.each(['04111111111', '0512 345 678', '04dfasdfsd'])('should return false for valid mobiless', (mobile) => {
    expect(validMobile(mobile)).toBe(false);
  });
});
