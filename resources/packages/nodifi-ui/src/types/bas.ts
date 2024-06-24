export type BASCalculatorQuarterOption = {
  quarter: number;
  startDate: string;
  endDate: string;
  totalSalesExGst?: string;
  gstOnSales?: string;
  totalPurchasesExGst?: string;
  gstOnPurchases?: string;
  adjustments?: string;
  salariesAndWages?: string;
};

export type BASCalculatorSelectedQuartersOption = {
  selected?: BASCalculatorQuarterOption;
  quarters: BASCalculatorQuarterOption[];
};
