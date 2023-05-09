import currency from 'currency.js';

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
      [
        `${currency(autoDetail.tradeLow, { precision: 0 }).format()}`,
        `${currency(autoDetail.trade, { precision: 0 }).format()}`,
        `${currency(autoDetail.retail, { precision: 0 }).format()}`,
      ],
      [
        `${currency((kilometersAdjustment?.adjustmentAmount ?? 0) / 3, { precision: 0 }).format()}`,
        `${currency((kilometersAdjustment?.adjustmentAmount ?? 0) / 2, { precision: 0 }).format()}`,
        `${currency(kilometersAdjustment?.adjustmentAmount ?? 0, { precision: 0 }).format()}`,
      ],
      [
        `${currency(Number(autoDetail.tradeLow) + Number(kilometersAdjustment?.adjustmentAmount ?? 0) / 3, {
          precision: 0,
        }).format()}`,
        `${currency(Number(autoDetail.trade) + Number(kilometersAdjustment?.adjustmentAmount ?? 0) / 2, {
          precision: 0,
        }).format()}`,
        `${currency(Number(autoDetail.retail) + Number(kilometersAdjustment?.adjustmentAmount ?? 0), {
          precision: 0,
        }).format()}`,
      ],
    ],
  };
}
