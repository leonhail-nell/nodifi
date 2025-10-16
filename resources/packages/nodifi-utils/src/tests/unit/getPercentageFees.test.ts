import { describe, expect, it } from 'vitest';
import { getPercentageFees } from '../../getPercentageFees';

const fees: App.ReferralHubs.Data.Responses.ReferralFees.PercentageFeeData[] = [
  {
    amount: 2,
    maximum: {
      value: '1000.00',
      currency: '$1,000.00',
    },
  },
];

describe('getPercentageFees function', () => {
  it('should return empty data', () => {
    expect(getPercentageFees({ fees: [] })).toEqual([]);
  });

  it('should return percentage fees data', () => {
    expect(getPercentageFees({ fees: fees })).toEqual([
      {
        amount: '2',
        maximum: '1000.00',
      },
    ]);
  });
});
