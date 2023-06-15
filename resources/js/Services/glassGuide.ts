import currency from 'currency.js';
import { toPairs } from 'lodash';

export type TradeTableData = {
  id: number;
  key: `Glass' value` | 'KM Adjustment' | 'Adjusted Values';
  tradeLow: string;
  trade: string;
  retailValue: string;
};

export function getVehicleDetails(autoDetail?: App.Data.GlassGuide.AutoDetailsSpecificationData) {
  if (!autoDetail) {
    return undefined;
  }

  return {
    imageUrl: `https://autoedgenet.com.au/Pictures/Auto/${autoDetail.nvic}.jpg`,
    model: `${autoDetail.familyName}`,
    manufacturer: `${autoDetail.manufacturerName}`,
    nvic: `${autoDetail.nvic}`,
    newPrice: currency(autoDetail.rrp, { precision: 0 }).format().substring(1),
  };
}

export function getTradeValues(
  autoDetail?: App.Data.GlassGuide.AutoDetailsData,
  kilometersAdjustment?: App.Data.GlassGuide.KilometersAdjustmentData
): TradeTableData[] {
  if (!autoDetail) {
    return [];
  }

  const tradeLow = currency(autoDetail.tradeLow, { precision: 0 });
  const trade = currency(autoDetail.trade, { precision: 0 });
  const retail = currency(autoDetail.retail, { precision: 0 });
  const adjustment = currency(kilometersAdjustment?.adjustmentAmount ?? 0, { precision: 0 });

  return [
    {
      id: 0,
      key: `Glass' value`,
      tradeLow: tradeLow.format(),
      trade: trade.format(),
      retailValue: retail.format(),
    },
    {
      id: 1,
      key: `KM Adjustment`,
      tradeLow: adjustment.divide(3).format(),
      trade: adjustment.divide(2).format(),
      retailValue: adjustment.format(),
    },
    {
      id: 2,
      key: `Adjusted Values`,
      tradeLow: tradeLow.add(adjustment.divide(3)).format(),
      trade: trade.add(adjustment.divide(2)).format(),
      retailValue: retail.add(adjustment).format(),
    },
  ];
}

export function getVehicleSpecifications(
  autoDetails?: App.Data.GlassGuide.AutoDetailsSpecificationData
): Array<[string, string]> {
  if (!autoDetails) {
    return [];
  }

  return toPairs(autoDetails).map(([key, value]) => [key, value.toString()]);
}
