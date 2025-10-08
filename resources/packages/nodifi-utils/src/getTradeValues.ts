import currency from 'currency.js';

export type TradeTableData = {
  id: number;
  key: `Glass' value` | 'KM Adjustment' | 'Adjusted Values';
  tradeLow: string;
  trade: string;
  retailValue: string;
};

export function getTradeValues(
  autoDetail?: App.Data.GlassGuide.AutoDetailsData,
  kilometersAdjustment?: App.Data.GlassGuide.KilometersAdjustmentData
): TradeTableData[] {
  if (!autoDetail) {
    return [];
  }

  const tradeLow = currency(autoDetail.tradeLow.value, { precision: 0 });
  const trade = currency(autoDetail.trade.value, { precision: 0 });
  const retail = currency(autoDetail.retail.value, { precision: 0 });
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
