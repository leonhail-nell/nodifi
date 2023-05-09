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

  return {
    headers: ['Trade Low', 'Trade', 'Retail Value'],
    rows: [
      [formatCurrency(autoDetail.tradeLow), formatCurrency(autoDetail.trade), formatCurrency(autoDetail.retail)],
      [
        formatCurrency((kilometersAdjustment?.adjustmentAmount ?? 0) / 3),
        formatCurrency((kilometersAdjustment?.adjustmentAmount ?? 0) / 2),
        formatCurrency(kilometersAdjustment?.adjustmentAmount ?? 0),
      ],
      [
        formatCurrency(Number(autoDetail.tradeLow) + Number(kilometersAdjustment?.adjustmentAmount ?? 0) / 3),
        formatCurrency(Number(autoDetail.trade) + Number(kilometersAdjustment?.adjustmentAmount ?? 0) / 2),
        formatCurrency(Number(autoDetail.retail) + Number(kilometersAdjustment?.adjustmentAmount ?? 0)),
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

function formatCurrency(value: string | number): string {
  return currency(Number(value), { precision: 0 }).format();
}
