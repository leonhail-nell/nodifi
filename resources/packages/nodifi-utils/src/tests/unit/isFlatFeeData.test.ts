import { describe, expect, it } from 'vitest';
import { isFlatFeeData } from '../../isFlatFeeData';

describe('isFlatFeeData function', () => {
  it('should check if the given object is a flat fee data', () => {
    expect(
      isFlatFeeData({
        minimumNaf: {
          value: '2334.00',
          currency: '$2,334.00',
        },
        feePaid: {
          value: '233.00',
          currency: '$233.00',
        },
        maximumNaf: null,
      })
    ).toBe(true);
    expect(
      isFlatFeeData({
        amount: 2,
        maximum: {
          value: '1000.00',
          currency: '$1,000.00',
        },
      })
    ).toBe(false);
  });
});
