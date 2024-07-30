import { NodifiEnumValuesFrequency, NodifiEnumValuesPaymentTerm, TypeOfNodifiEnumValuesFrequency } from '@/types/enums';

export const AmortisationCalculatorType = {
  ChattelMortgageSSA: 'chattel-mortgage-ssa',
  ConsumerLoan: 'consumer-loan',
  PersonalLoan: 'personal-loan',
  LeaseNovatedLease: 'lease-novated-lease',
  RentalOperatingLease: 'rental-operating-lease',
  InsurancePremiumFunding: 'insurance-premium-funding',
} as const;

export type TypeOfAmortisationCalculatorType =
  (typeof AmortisationCalculatorType)[keyof typeof AmortisationCalculatorType];

export const AmortisationCalculatorProductOptions = [
  { label: 'Chattel Mortgage / SSA', value: 'chattel-mortgage-ssa' },
  { label: 'Consumer Loan', value: 'consumer-loan' },
  { label: 'Personal Loan', value: 'personal-loan' },
  { label: 'Lease / Novated Lease', value: 'lease-novated-lease' },
  { label: 'Rental / Operating Lease', value: 'rental-operating-lease' },
  { label: 'Insurance Premium Funding', value: 'insurance-premium-funding' },
] as const;

export const AmortisationCalculatorPaymentFrequencyOptions = (type: TypeOfAmortisationCalculatorType) => {
  switch (type) {
    case AmortisationCalculatorType.ChattelMortgageSSA:
    case AmortisationCalculatorType.LeaseNovatedLease:
    case AmortisationCalculatorType.RentalOperatingLease:
      return [
        { label: 'Monthly', value: NodifiEnumValuesFrequency.Monthly },
        { label: 'Quarterly', value: NodifiEnumValuesFrequency.Quarterly },
        { label: 'Half Yearly', value: NodifiEnumValuesFrequency.HalfYearly },
        { label: 'Yearly', value: NodifiEnumValuesFrequency.Annual },
        { label: 'Structured', value: 'Structured' },
      ];
    case AmortisationCalculatorType.InsurancePremiumFunding:
      return [
        { label: 'Weekly', value: NodifiEnumValuesFrequency.Weekly },
        { label: 'Fortnightly', value: NodifiEnumValuesFrequency.Fortnightly },
        { label: 'Monthly', value: NodifiEnumValuesFrequency.Monthly },
        { label: 'Quarterly', value: NodifiEnumValuesFrequency.Quarterly },
        { label: 'Half Yearly', value: NodifiEnumValuesFrequency.HalfYearly },
        { label: 'Yearly', value: NodifiEnumValuesFrequency.Annual },
        { label: 'Structured', value: 'Structured' },
      ];
    case AmortisationCalculatorType.ConsumerLoan:
    case AmortisationCalculatorType.PersonalLoan:
      return [
        { label: 'Weekly', value: NodifiEnumValuesFrequency.Weekly },
        { label: 'Fortnightly', value: NodifiEnumValuesFrequency.Fortnightly },
        { label: 'Monthly', value: NodifiEnumValuesFrequency.Monthly },
      ];
  }
};

export const AmortisationCalculatorPaymentFrequencyDefault = {
  label: 'Monthly',
  value: NodifiEnumValuesFrequency.Monthly,
};

export const PaymentFrequencyTermMap = {
  [NodifiEnumValuesFrequency.Weekly]: 'Weeks',
  [NodifiEnumValuesFrequency.Fortnightly]: 'Fortnights',
  [NodifiEnumValuesFrequency.Monthly]: 'Months',
  [NodifiEnumValuesFrequency.Quarterly]: 'Quarters',
  [NodifiEnumValuesFrequency.HalfYearly]: 'Half Years',
  [NodifiEnumValuesFrequency.Annual]: 'Years',
  Structured: 'Months',
} as const;

export type AmortisationPaymentFrequencyOptionsType = Exclude<TypeOfNodifiEnumValuesFrequency, 'Daily'> | 'Structured';

export const PaymentTermsOptions = [NodifiEnumValuesPaymentTerm.InArrears, NodifiEnumValuesPaymentTerm.InAdvance];
