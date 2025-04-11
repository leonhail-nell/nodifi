import { type ApplicationConfiguration } from '@/Types';
import { NodifiEnumValuesAppLoanType } from '@nodifi/types';

export const LoanRows = {
  Lender: 'actual-lender-quote-algorithm-slug',
  LenderRiskTier: 'lender-risk-tier',
  LoanReference: 'actual-loan-reference',
  FinanceForBusinessPurposes: 'finance-for-business-purposes',
  LoanProduct: 'loan-product',
  LoanType: 'loan-type',
  LoanTerm: 'actual-term-months',
  Balloon: 'actual-balloon',
  LoanRate: 'actual-customer-rate',
  BaseRate: 'actual-base-rate',
  BrokerCommission: 'actual-broker-commission-inc-gst',
  BrokerFee: 'actual-broker-fee',
  PaymentFrequency: 'actual-payment-frequency',
  PaymentTerms: 'actual-payment-terms',
  MonthlyPayments: 'actual-monthly-payments',
  AccountFee: 'actual-account-fee',
  LoanReason: 'personal-loan-reason',
  SaleType: 'sale-type',
  PurchasePrice: 'sum-purchase-price',
  Deposit: 'cash-deposit',
  TradeInAmount: 'trade-in-amount',
  PayoutAmount: 'payout-amount',
  RequiredLoanAmount: 'required-loan-amount',
  OriginationFee: 'origination-fee',
  EstablishmentFee: 'establishment-fee',
  RiskFee: 'risk-fee',
  PPSRFee: 'ppsr-fee',
  TotalBankFees: 'total-bank-fees',
  BankFeesFinanced: 'bank-fees-financed',
  NAFBeforeInsurance: 'naf-before-insurance',
  FinancedPremium: 'financed-premium',
} as const;

export const RequirementRows = {
  SaleType: 'Sale Type',
  PurchasePrice: 'Purchase Price',
  Deposit: 'Deposit',
  TradeInAmount: 'Trade In Amount',
  PayoutAmount: 'Payout Amount',
  RequiredLoanAmount: 'Required Loan Amount',
} as const;

export const FeesAndInsuranceRows = {
  OriginationFee: 'Origination Fee',
  EstablishmentFee: 'Establishment Fee',
  RiskFee: 'Risk Fee',
  PPSRFee: 'PPSR Fee',
  TotalBankFees: 'Total Bank Fees',
  BankFeesFinanced: 'Bank Fees Financed',
  NAFBeforeInsurance: 'NAF Before Insurance',
  FinancedPremium: 'Financed Premium',
} as const;

export const LoanDetailsConfiguration: ApplicationConfiguration = {
  [NodifiEnumValuesAppLoanType.CommercialAsset]: {
    rows: [
      LoanRows.Balloon,
      LoanRows.PaymentTerms,
      LoanRows.SaleType,
      LoanRows.PurchasePrice,
      LoanRows.Deposit,
      LoanRows.TradeInAmount,
      LoanRows.PayoutAmount,
      LoanRows.RequiredLoanAmount,
      LoanRows.PPSRFee,
      LoanRows.NAFBeforeInsurance,
      LoanRows.FinancedPremium,
    ],
    details: [],
  },
  [NodifiEnumValuesAppLoanType.BusinessFunding]: {
    rows: [],
    details: [],
  },
  [NodifiEnumValuesAppLoanType.ConsumerAsset]: {
    rows: [
      LoanRows.Balloon,
      LoanRows.PaymentTerms,
      LoanRows.SaleType,
      LoanRows.PurchasePrice,
      LoanRows.Deposit,
      LoanRows.TradeInAmount,
      LoanRows.PayoutAmount,
      LoanRows.RequiredLoanAmount,
      LoanRows.PPSRFee,
      LoanRows.NAFBeforeInsurance,
      LoanRows.FinancedPremium,
    ],
    details: [],
  },
  [NodifiEnumValuesAppLoanType.PersonalLoan]: {
    rows: [LoanRows.LoanReason],
    details: [],
  },
};
