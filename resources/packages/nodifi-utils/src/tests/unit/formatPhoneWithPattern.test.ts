import { describe, expect, it } from 'vitest';
import { formatPhoneWithPattern } from '../../formatPhoneWithPattern';

describe('formatPhoneWithPattern function', () => {
  it('should transform mobile numbers regardless of length', () => {
    expect(formatPhoneWithPattern('0411223')).toBe('0411 223');
    expect(formatPhoneWithPattern('61411223')).toBe('+61411 223');
    expect(formatPhoneWithPattern('041122333')).toBe('0411 223 33');
    expect(formatPhoneWithPattern('6141122333')).toBe('+61411 223 33');
    expect(formatPhoneWithPattern('6141')).toBe('+6141');
    expect(formatPhoneWithPattern('0411223333')).toBe('0411 223 333');
    expect(formatPhoneWithPattern('61411223334')).toBe('+61411 223 334');
  });

  it('should transform australian numbers regardless of length', () => {
    expect(formatPhoneWithPattern('0823423')).toBe('08 2342 3');
    expect(formatPhoneWithPattern('02393')).toBe('02 393');
    expect(formatPhoneWithPattern('6134239')).toBe('+613 4239');
    expect(formatPhoneWithPattern('61324')).toBe('+613 24');
    expect(formatPhoneWithPattern('6111')).toBe('+611 1');
    expect(formatPhoneWithPattern('0123333234')).toBe('01 2333 3234');
    expect(formatPhoneWithPattern('61311223334')).toBe('+613 1122 3334');
    expect(formatPhoneWithPattern('1300123123')).toBe('1300 123 123');
    expect(formatPhoneWithPattern('1800123123')).toBe('1800 123 123');
    expect(formatPhoneWithPattern('131112')).toBe('13 11 12');
  });
});
