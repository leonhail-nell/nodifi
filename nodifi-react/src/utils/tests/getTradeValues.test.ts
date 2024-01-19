import { describe, expect, it } from 'vitest';
import { getTradeValues } from '../common/getTradeValues';

const autoDetail: App.Data.GlassGuide.AutoDetailsData = {
  nvic: 'test',
  model: 'test',
  name: 'test',
  rrp: {
    value: '1000',
    currency: '$1,000',
  },
  year: '2024',
  tradeLow: {
    value: '1000',
    currency: '$1,000',
  },
  trade: {
    value: '1000',
    currency: '$1,000',
  },
  retail: {
    value: '1000',
    currency: '$1,000',
  },
  classCode: '0',
  className: '0',
  releaseDate: '0',
  averageKilometers: 0,
  averageKilometersFor: 0,
  averageKilometersThen: 0,
  calculatedKilometers: 0,
};

const kilometersAdjustment = {
  adjustmentAmount: 100,
  adjustedActual: 0,
} as App.Data.GlassGuide.KilometersAdjustmentData;

describe('getTradeValues function', () => {
  it('should get trade values', () => {
    const tradeValues = getTradeValues(autoDetail, kilometersAdjustment);
    expect(tradeValues).toEqual([
      {
        id: 0,
        key: "Glass' value",
        tradeLow: '$1,000',
        trade: '$1,000',
        retailValue: '$1,000',
      },
      {
        id: 1,
        key: 'KM Adjustment',
        tradeLow: '$33',
        trade: '$50',
        retailValue: '$100',
      },
      {
        id: 2,
        key: 'Adjusted Values',
        tradeLow: '$1,033',
        trade: '$1,050',
        retailValue: '$1,100',
      },
    ]);
  });
});
