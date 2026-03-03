export interface BrokerOption {
  id: string;
  name: string;
}

export interface DealStatus {
  label: string;
  count: number;
  colour: string;
}

export interface ActiveDealsData {
  total: number;
  statuses: DealStatus[];
}

export interface ConversionRateData {
  label: string;
  percentage: number;
  markers: number[];
}

export interface DealOverviewData {
  newDeals: {
    total: number;
    statuses: DealStatus[];
  };
  settlements: number;
  amountFinanced: number;
  commissionExGst: number;
}

export interface PipelineBrokerRow {
  broker: string;
  originationFee: number;
  lenderRebate: number;
  brokerage: number;
  totalCommission: number;
  records: number;
}

export interface FinancialYearChartData {
  months: string[];
  currentYear: number[];
  previousYear: number[];
}

export interface FinancialYearData {
  newDeals: FinancialYearChartData;
  settlements: FinancialYearChartData;
  amountFinanced: FinancialYearChartData;
  commissionExGst: FinancialYearChartData;
}
