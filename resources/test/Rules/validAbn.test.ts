import { validAbn } from '@/Rules/validAbn';
import { describe, expect, it } from 'vitest';

describe('validAbn', () => {
  it.each(['19 619 419 028', '98-863-373-801', '70605304596', '38asd656asd887asd311'])(
    'should return true for valid ABNs',
    (abn) => {
      expect(validAbn(abn)).toBe(true);
    }
  );

  it.each(['19 619 419 018', '98 853 373 80a', '60-605-304-596', '38656287311'])(
    'should return false for valid ABNs',
    (abn) => {
      expect(validAbn(abn)).toBe(false);
    }
  );
});
