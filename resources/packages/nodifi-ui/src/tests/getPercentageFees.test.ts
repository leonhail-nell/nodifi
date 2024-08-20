import { getPercentageFees } from '@/utils';
import { describe, expect, it } from 'vitest';

const fees = [
  {
    amount: 2,
    maximum: {
      value: '1000.00',
      currency: '$1,000.00',
    },
  },
  {
    minimumNaf: {
      value: '0.00',
      currency: '$0.00',
    },
    feePaid: {
      value: '233.00',
      currency: '$233.00',
    },
    maximumNaf: {
      value: '2333.00',
      currency: '$2,333.00',
    },
  },
  {
    minimumNaf: {
      value: '2334.00',
      currency: '$2,334.00',
    },
    feePaid: {
      value: '233.00',
      currency: '$233.00',
    },
    maximumNaf: null,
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
