import type {
  ActiveDealsData,
  BrokerOption,
  ConversionRateData,
  DealOverviewData,
  FinancialYearData,
  PipelineBrokerRow,
} from '@nodifi/ui';

// ── Mock Data ────────────────────────────────────────────────────────────

export const brokerOptions: BrokerOption[] = [
  { id: '1', name: 'Greg Ultimo' },
  { id: '2', name: 'John Ultimo' },
  { id: '3', name: 'Krystal Ultimo' },
  { id: '4', name: 'Tony Ultimo' },
  { id: '5', name: 'Fiona Ultimo' },
];

export const activeDeals: ActiveDealsData = {
  total: 453,
  statuses: [
    { label: 'New', count: 120, colour: '#4FC3F7' },
    { label: 'Review', count: 85, colour: '#FFB74D' },
    { label: 'Submitted', count: 95, colour: '#CE93D8' },
    { label: 'Approved', count: 108, colour: '#81C784' },
    { label: 'Settled', count: 45, colour: '#4DB6AC' },
  ],
};

export const conversionRates: ConversionRateData[] = [
  { label: 'New to Settled', percentage: 25, markers: [15, 22, 32, 40] },
  { label: 'New to Review', percentage: 25, markers: [15, 22, 32, 40] },
  { label: 'Review to Submitted', percentage: 52, markers: [30, 45, 60, 75] },
  { label: 'Approved to Settled', percentage: 90, markers: [70, 80, 92, 98] },
];

export const dealOverview: DealOverviewData = {
  newDeals: {
    total: 453,
    statuses: [
      { label: 'New', count: 120, colour: '#4FC3F7' },
      { label: 'Review', count: 85, colour: '#FFB74D' },
      { label: 'Submitted', count: 95, colour: '#CE93D8' },
      { label: 'Approved', count: 108, colour: '#81C784' },
      { label: 'Settled', count: 45, colour: '#4DB6AC' },
    ],
  },
  settlements: 9,
  amountFinanced: 1234567,
  commissionExGst: 1234567,
};

export const pipelineSettlements: PipelineBrokerRow[] = [
  {
    broker: 'Greg Ultimo',
    originationFee: 2500,
    lenderRebate: 1800,
    brokerage: 4200,
    totalCommission: 8500,
    records: 12,
  },
  {
    broker: 'John Ultimo',
    originationFee: 1900,
    lenderRebate: 1400,
    brokerage: 3100,
    totalCommission: 6400,
    records: 8,
  },
  {
    broker: 'Krystal Ultimo',
    originationFee: 3200,
    lenderRebate: 2100,
    brokerage: 5400,
    totalCommission: 10700,
    records: 15,
  },
  {
    broker: 'Tony Ultimo',
    originationFee: 1500,
    lenderRebate: 1100,
    brokerage: 2800,
    totalCommission: 5400,
    records: 6,
  },
  {
    broker: 'Fiona Ultimo',
    originationFee: 2800,
    lenderRebate: 1900,
    brokerage: 4800,
    totalCommission: 9500,
    records: 11,
  },
];

export const pipelineProjected: PipelineBrokerRow[] = [
  {
    broker: 'Greg Ultimo',
    originationFee: 3100,
    lenderRebate: 2200,
    brokerage: 5100,
    totalCommission: 10400,
    records: 14,
  },
  {
    broker: 'John Ultimo',
    originationFee: 2400,
    lenderRebate: 1700,
    brokerage: 3900,
    totalCommission: 8000,
    records: 10,
  },
  {
    broker: 'Krystal Ultimo',
    originationFee: 3800,
    lenderRebate: 2600,
    brokerage: 6200,
    totalCommission: 12600,
    records: 18,
  },
  {
    broker: 'Tony Ultimo',
    originationFee: 1900,
    lenderRebate: 1400,
    brokerage: 3400,
    totalCommission: 6700,
    records: 8,
  },
  {
    broker: 'Fiona Ultimo',
    originationFee: 3400,
    lenderRebate: 2300,
    brokerage: 5600,
    totalCommission: 11300,
    records: 13,
  },
];

const financialYearMonths = ['Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];

export const financialYear: FinancialYearData = {
  newDeals: {
    months: financialYearMonths,
    currentYear: [38, 42, 35, 48, 51, 44, 39, 46, 0, 0, 0, 0],
    previousYear: [32, 36, 41, 38, 45, 40, 37, 43, 47, 39, 44, 41],
  },
  settlements: {
    months: financialYearMonths,
    currentYear: [12, 15, 11, 18, 14, 16, 13, 9, 0, 0, 0, 0],
    previousYear: [10, 13, 14, 12, 16, 11, 15, 13, 17, 12, 14, 13],
  },
  amountFinanced: {
    months: financialYearMonths,
    currentYear: [820000, 950000, 780000, 1100000, 1050000, 920000, 870000, 1234567, 0, 0, 0, 0],
    previousYear: [710000, 830000, 890000, 760000, 980000, 850000, 790000, 910000, 1020000, 780000, 870000, 840000],
  },
  commissionExGst: {
    months: financialYearMonths,
    currentYear: [24600, 28500, 23400, 33000, 31500, 27600, 26100, 37037, 0, 0, 0, 0],
    previousYear: [21300, 24900, 26700, 22800, 29400, 25500, 23700, 27300, 30600, 23400, 26100, 25200],
  },
};
