import {
  EnumsConsumerAssetCustomerPriority,
  EnumsQuoteTermRequested,
  EnumsSettlement,
  NodifiEnumValuesFrequency,
  NodifiEnumValuesPersonalLoanReason,
} from '@nodifi/types';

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

export const personalLoanReasonOptions = [
  {
    value: NodifiEnumValuesPersonalLoanReason.DebtConsolidation,
    label: NodifiEnumValuesPersonalLoanReason.DebtConsolidation,
  },
  {
    value: NodifiEnumValuesPersonalLoanReason.Education,
    label: NodifiEnumValuesPersonalLoanReason.Education,
  },
  {
    value: NodifiEnumValuesPersonalLoanReason.FuneralExpenses,
    label: NodifiEnumValuesPersonalLoanReason.FuneralExpenses,
  },
  {
    value: NodifiEnumValuesPersonalLoanReason.FurnitureAndAppliances,
    label: NodifiEnumValuesPersonalLoanReason.FurnitureAndAppliances,
  },
  {
    value: NodifiEnumValuesPersonalLoanReason.HomeImprovements,
    label: NodifiEnumValuesPersonalLoanReason.HomeImprovements,
  },
  {
    value: NodifiEnumValuesPersonalLoanReason.MedicalExpenses,
    label: NodifiEnumValuesPersonalLoanReason.MedicalExpenses,
  },
  {
    value: NodifiEnumValuesPersonalLoanReason.MotorOrLeisureVehicle,
    label: NodifiEnumValuesPersonalLoanReason.MotorOrLeisureVehicle,
  },
  {
    value: NodifiEnumValuesPersonalLoanReason.Other,
    label: NodifiEnumValuesPersonalLoanReason.Other,
  },
  {
    value: NodifiEnumValuesPersonalLoanReason.SolarEnergy,
    label: NodifiEnumValuesPersonalLoanReason.SolarEnergy,
  },
  {
    value: NodifiEnumValuesPersonalLoanReason.TaxDebt,
    label: NodifiEnumValuesPersonalLoanReason.TaxDebt,
  },
  {
    value: NodifiEnumValuesPersonalLoanReason.Travel,
    label: NodifiEnumValuesPersonalLoanReason.Travel,
  },
  {
    value: NodifiEnumValuesPersonalLoanReason.VehicleRepairs,
    label: NodifiEnumValuesPersonalLoanReason.VehicleRepairs,
  },
  {
    value: NodifiEnumValuesPersonalLoanReason.Repairs,
    label: NodifiEnumValuesPersonalLoanReason.Repairs,
  },
  {
    value: NodifiEnumValuesPersonalLoanReason.Wedding,
    label: NodifiEnumValuesPersonalLoanReason.Wedding,
  },
];
