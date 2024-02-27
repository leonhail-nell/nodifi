export type BASCalculatorQuarterOption = {
  quarter: number;
  startDate: Date;
  endDate: Date;
};

export type BASCalculatorSelectedQuartersOption = {
  selected?: BASCalculatorQuarterOption;
  quarters: BASCalculatorQuarterOption[];
};
