import { getFlatFees } from '@/utils';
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

describe('getFlatFees function', () => {
  it('should return empty data', () => {
    expect(getFlatFees({ fees: [] })).toEqual([]);
  });

  it('should return flat fees data', () => {
    expect(getFlatFees({ fees: fees })).toEqual([
      {
        minimumNaf: '0.00',
        feePaid: '233.00',
        maximumNaf: '2333.00',
      },
      {
        minimumNaf: '2334.00',
        feePaid: '233.00',
        maximumNaf: null,
      },
    ]);
  });
});
