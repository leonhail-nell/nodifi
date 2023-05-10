import currency from 'currency.js';
import { toPairs } from 'lodash';

export type TableData = {
  headers: string[];
  rows: string[][];
};

export function getVehicleDetails(autoDetail?: App.Data.GlassGuide.AutoDetailsSpecificationData) {
  if (!autoDetail) {
    return undefined;
  }

  return {
    imageUrl: `https://autoedgenet.com.au/Pictures/Auto/${autoDetail.nvic}.jpg`,
    model: `${autoDetail.manufacturerName} ${autoDetail.familyName}`,
    nvic: `NVIC ${autoDetail.nvic}`,
    newPrice: currency(autoDetail.rrp, { precision: 0 }).format().substring(1),
  };
}

export function getTradeValues(
  autoDetail?: App.Data.GlassGuide.AutoDetailsData,
  kilometersAdjustment?: App.Data.GlassGuide.KilometersAdjustmentData
): TableData {
  if (!autoDetail) {
    return {
      headers: ['Trade Low', 'Trade', 'Retail Value'],
      rows: [],
    };
  }

  const tradeLow = currency(autoDetail.tradeLow, { precision: 0 });
  const trade = currency(autoDetail.trade, { precision: 0 });
  const retail = currency(autoDetail.retail, { precision: 0 });
  const adjustment = currency(kilometersAdjustment?.adjustmentAmount ?? 0, { precision: 0 });

  return {
    headers: ['Trade Low', 'Trade', 'Retail Value'],
    rows: [
      [tradeLow.format(), trade.format(), retail.format()],
      [adjustment.divide(3).format(), adjustment.divide(2).format(), adjustment.format()],
      [
        tradeLow.add(adjustment.divide(3)).format(),
        trade.add(adjustment.divide(2)).format(),
        retail.add(adjustment).format(),
      ],
    ],
  };
}

export function getVehicleSpecifications(
  autoDetails?: App.Data.GlassGuide.AutoDetailsSpecificationData
): Array<[string, string]> {
  if (!autoDetails) {
    return [];
  }

  return toPairs(autoDetails).map(([key, value]) => [key, value.toString()]);
}
