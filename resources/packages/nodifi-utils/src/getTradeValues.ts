import currency from 'currency.js';

type TradeTableData = {
  id: number;
  key: string;
  valuation: string;
  retail: string;
};

const fmt = (value: number): string => currency(value, { precision: 0 }).format();

const fmtSigned = (value: number): string => {
  const formatted = currency(Math.abs(value), { precision: 0 }).format();
  if (value < 0) return `-${formatted}`;
  if (value > 0) return `+${formatted}`;
  return formatted;
};

export function getTradeValues(
  valuation?: App.Autograb.Data.ValuationPredictionData,
  baseValuation?: App.Autograb.Data.ValuationPredictionData
): TradeTableData[] {
  if (!valuation) {
    return [];
  }

  const base = baseValuation ?? valuation;

  return [
    {
      id: 0,
      key: 'Valuation',
      valuation: fmt(base.tradePrice),
      retail: fmt(base.retailPrice),
    },
    {
      id: 1,
      key: 'Adjustment',
      valuation: fmtSigned(valuation.tradePrice - base.tradePrice),
      retail: fmtSigned(valuation.retailPrice - base.retailPrice),
    },
    {
      id: 2,
      key: 'Adjusted Valuation',
      valuation: fmt(valuation.tradePrice),
      retail: fmt(valuation.retailPrice),
    },
  ];
}
