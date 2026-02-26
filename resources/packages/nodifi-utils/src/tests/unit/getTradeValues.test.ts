import { describe, expect, it } from 'vitest';
import { getTradeValues } from '../../getTradeValues';

const baseValuation: App.Autograb.Data.ValuationPredictionData = {
  id: 'val_abc123',
  vehicleId: '5655899674771456',
  kms: 85000,
  price: 32500,
  score: 0.92,
  retailPrice: 35000,
  tradePrice: 30000,
  adjustment: null,
  rrp: 65000,
};

const adjustedValuation: App.Autograb.Data.ValuationPredictionData = {
  id: 'val_abc456',
  vehicleId: '5655899674771456',
  kms: 100000,
  price: 31500,
  score: 0.92,
  retailPrice: 34000,
  tradePrice: 29000,
  adjustment: null,
  rrp: 65000,
};

describe('getTradeValues function', () => {
  it('should return empty array when no valuation provided', () => {
    expect(getTradeValues(undefined)).toEqual([]);
  });

  it('should show zero adjustment when no base valuation provided', () => {
    const tradeValues = getTradeValues(baseValuation);
    expect(tradeValues).toEqual([
      { id: 0, key: 'Valuation', valuation: '$30,000', retail: '$35,000' },
      { id: 1, key: 'Adjustment', valuation: '$0', retail: '$0' },
      { id: 2, key: 'Adjusted Valuation', valuation: '$30,000', retail: '$35,000' },
    ]);
  });

  it('should calculate km adjustment from base valuation', () => {
    const tradeValues = getTradeValues(adjustedValuation, baseValuation);
    expect(tradeValues).toEqual([
      { id: 0, key: 'Valuation', valuation: '$30,000', retail: '$35,000' },
      { id: 1, key: 'Adjustment', valuation: '-$1,000', retail: '-$1,000' },
      { id: 2, key: 'Adjusted Valuation', valuation: '$29,000', retail: '$34,000' },
    ]);
  });
});
