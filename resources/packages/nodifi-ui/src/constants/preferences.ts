import {
  EnumsConsumerAssetCustomerPriority,
  EnumsLoanReason,
  EnumsQuoteTermRequested,
  EnumsSettlement,
  NodifiEnumValuesFrequency,
} from '@/types/enums';

export const CustomerPriorityOptions = [
  {
    id: 'Fast Settlement',
    value: EnumsConsumerAssetCustomerPriority.FastSettlement,
  },
  {
    id: 'Loan Flexibility',
    value: EnumsConsumerAssetCustomerPriority.LoanFlexibility,
  },
  {
    id: 'Lowest Repayments',
    value: EnumsConsumerAssetCustomerPriority.LowestRepayments,
  },
  {
    id: 'Low Early Payout Fees',
    value: EnumsConsumerAssetCustomerPriority.LowEarlyPayoutFees,
  },
  {
    id: 'Maximum Pre-Approval Limit',
    value: EnumsConsumerAssetCustomerPriority.MaximumPreapprovalLimit,
  },
] as const;

export const termOptions = [
  {
    value: EnumsQuoteTermRequested.TERM_12_MONTHS,
    label: EnumsQuoteTermRequested.TERM_12_MONTHS + ' months',
  },
  {
    value: EnumsQuoteTermRequested.TERM_24_MONTHS,
    label: EnumsQuoteTermRequested.TERM_24_MONTHS + ' months',
  },
  {
    value: EnumsQuoteTermRequested.TERM_36_MONTHS,
    label: EnumsQuoteTermRequested.TERM_36_MONTHS + ' months',
  },
  {
    value: EnumsQuoteTermRequested.TERM_48_MONTHS,
    label: EnumsQuoteTermRequested.TERM_48_MONTHS + ' months',
  },
  {
    value: EnumsQuoteTermRequested.TERM_60_MONTHS,
    label: EnumsQuoteTermRequested.TERM_60_MONTHS + ' months',
  },
  {
    value: EnumsQuoteTermRequested.TERM_72_MONTHS,
    label: EnumsQuoteTermRequested.TERM_72_MONTHS + ' months',
  },
  {
    value: EnumsQuoteTermRequested.TERM_84_MONTHS,
    label: EnumsQuoteTermRequested.TERM_84_MONTHS + ' months',
  },
];

export const frequencyOptions = [
  {
    value: NodifiEnumValuesFrequency.Weekly,
    label: NodifiEnumValuesFrequency.Weekly,
  },
  {
    value: NodifiEnumValuesFrequency.Fortnightly,
    label: NodifiEnumValuesFrequency.Fortnightly,
  },
  {
    value: NodifiEnumValuesFrequency.Monthly,
    label: NodifiEnumValuesFrequency.Monthly,
  },
];

export const settlementOptions = [
  {
    value: EnumsSettlement.Asap,
    label: EnumsSettlement.Asap,
  },
  {
    value: EnumsSettlement.Days7,
    label: 'Next 7 Days',
  },
  {
    value: EnumsSettlement.Days14,
    label: 'Next 14 Days',
  },
  {
    value: EnumsSettlement.Days30,
    label: 'Next 30 Days',
  },
  {
    value: EnumsSettlement.Days30Plus,
    label: '30+ Days',
  },
];

export const loanReasonOptions = [
  {
    value: EnumsLoanReason.DebtConsolidation,
    label: EnumsLoanReason.DebtConsolidation,
  },
  {
    value: EnumsLoanReason.Education,
    label: EnumsLoanReason.Education,
  },
  {
    value: EnumsLoanReason.FuneralExpenses,
    label: EnumsLoanReason.FuneralExpenses,
  },
  {
    value: EnumsLoanReason.FurnitureAndAppliances,
    label: EnumsLoanReason.FurnitureAndAppliances,
  },
  {
    value: EnumsLoanReason.HomeImprovements,
    label: EnumsLoanReason.HomeImprovements,
  },
  {
    value: EnumsLoanReason.MedicalExpenses,
    label: EnumsLoanReason.MedicalExpenses,
  },
  {
    value: EnumsLoanReason.MotorLeisureVehicle,
    label: EnumsLoanReason.MotorLeisureVehicle,
  },
  {
    value: EnumsLoanReason.Other,
    label: EnumsLoanReason.Other,
  },
  {
    value: EnumsLoanReason.SolarEnergy,
    label: EnumsLoanReason.SolarEnergy,
  },
  {
    value: EnumsLoanReason.TaxDebt,
    label: EnumsLoanReason.TaxDebt,
  },
  {
    value: EnumsLoanReason.Travel,
    label: EnumsLoanReason.Travel,
  },
  {
    value: EnumsLoanReason.VehicleRepairs,
    label: EnumsLoanReason.VehicleRepairs,
  },
  {
    value: EnumsLoanReason.Repairs,
    label: EnumsLoanReason.Repairs,
  },
  {
    value: EnumsLoanReason.Wedding,
    label: EnumsLoanReason.Wedding,
  },
];
