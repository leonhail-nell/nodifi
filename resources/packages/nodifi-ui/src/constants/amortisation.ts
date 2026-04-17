import {
  CalculatorsStructuredPaymentsEnumsPaymentFrequency,
  EnumsApplicationsProductType,
  EnumsFinancialMethod,
  EnumsRepaymentType,
  NodifiEnumValuesFrequency,
  NodifiEnumValuesPaymentTerm,
  TypeOfEnumsApplicationsProductType,
  TypeOfNodifiEnumValuesFrequency,
} from '@nodifi/types';

export const amortisationCalculatorProductOptions = (options?: {
  commercialInvestmentEnabled?: boolean;
}): { label: string; value: TypeOfEnumsApplicationsProductType }[] => {
  const base: { label: string; value: TypeOfEnumsApplicationsProductType }[] = [
    { label: 'Chattel Mortgage / SSA', value: 'chattel-mortgage-ssa' },
    { label: 'Consumer Asset Finance', value: 'consumer-loan' },
    { label: 'Consumer Personal Loan', value: 'personal-loan' },
    { label: 'Lease / Novated Lease', value: 'lease-novated-lease' },
    { label: 'Rental / Operating Lease', value: 'rental-operating-lease' },
    { label: 'Insurance Premium Funding', value: 'insurance-premium-funding' },
  ];

  if (options?.commercialInvestmentEnabled) {
    base.push({ label: 'Investment - Commercial Property', value: 'investment-commercial-property' });
  }

  return base;
};

export const fromApplicationProductType = (
  type: TypeOfEnumsApplicationsProductType
): TypeOfEnumsApplicationsProductType => {
  if (type === EnumsApplicationsProductType.BusinessFunding) {
    throw new Error('Amortisation Calculator does not support the `Business Funding` application product type.');
  }

  return type;
};

export const AmortisationCalculatorPaymentFrequencyOptions = (type: TypeOfEnumsApplicationsProductType) => {
  switch (type) {
    case EnumsApplicationsProductType.ChattelMortgageSSA:
      return [
        { label: 'Weekly', value: NodifiEnumValuesFrequency.Weekly },
        { label: 'Monthly', value: NodifiEnumValuesFrequency.Monthly },
        { label: 'Quarterly', value: NodifiEnumValuesFrequency.Quarterly },
        { label: 'Half Yearly', value: NodifiEnumValuesFrequency.HalfYearly },
        { label: 'Yearly', value: NodifiEnumValuesFrequency.Annual },
        { label: 'Structured', value: 'Structured' },
      ];
    case EnumsApplicationsProductType.LeaseNovatedLease:
    case EnumsApplicationsProductType.RentalOperatingLease:
      return [
        { label: 'Monthly', value: NodifiEnumValuesFrequency.Monthly },
        { label: 'Quarterly', value: NodifiEnumValuesFrequency.Quarterly },
        { label: 'Half Yearly', value: NodifiEnumValuesFrequency.HalfYearly },
        { label: 'Yearly', value: NodifiEnumValuesFrequency.Annual },
        { label: 'Structured', value: 'Structured' },
      ];
    case EnumsApplicationsProductType.InsurancePremiumFunding:
      return [
        { label: 'Weekly', value: NodifiEnumValuesFrequency.Weekly },
        { label: 'Fortnightly', value: NodifiEnumValuesFrequency.Fortnightly },
        { label: 'Monthly', value: NodifiEnumValuesFrequency.Monthly },
        { label: 'Quarterly', value: NodifiEnumValuesFrequency.Quarterly },
        { label: 'Half Yearly', value: NodifiEnumValuesFrequency.HalfYearly },
        { label: 'Yearly', value: NodifiEnumValuesFrequency.Annual },
        { label: 'Structured', value: 'Structured' },
      ];
    case EnumsApplicationsProductType.InvestmentCommercialProperty:
      return [
        { label: 'Monthly', value: NodifiEnumValuesFrequency.Monthly },
        { label: 'Quarterly', value: NodifiEnumValuesFrequency.Quarterly },
        { label: 'Half Yearly', value: NodifiEnumValuesFrequency.HalfYearly },
        { label: 'Yearly', value: NodifiEnumValuesFrequency.Annual },
      ];
    default:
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

export const AmortisationCalculatorDefaultFormValues = {
  name: 'Loan Calculator',
  type: EnumsApplicationsProductType.ChattelMortgageSSA,
  estimatedSettlementDate: new Date(),
  purchaseAmount: '',
  cashDeposit: '',
  tradeInAmount: '',
  payoutAmount: '',
  financedPolicies: '',
  paymentTerms: NodifiEnumValuesPaymentTerm.InAdvance,
  term: '60',
  lender: null,
  otherLenderName: '',
  paymentFrequency: CalculatorsStructuredPaymentsEnumsPaymentFrequency.Monthly,
  wholesaleRate: '6.00',
  fuelEfficient: false,
  isCarLoan: false,
  isGstExempt: false,
  gstFreeAmount: '',
  loanReason: '',
  lctApplies: false,
  purchaseAmountExGst: '',
  balloon: {
    method: EnumsFinancialMethod.Dollar,
    amount: '',
    percentage: '',
  },
  originationFee: '',
  originationFeeFinanced: false,
  lenderRebate: '',
  establishmentFee: '',
  establishmentFeeFinanced: false,
  riskFee: '',
  riskFeeFinanced: false,
  ppsrFee: '',
  ppsrFeeFinanced: false,
  otherBankFees: '',
  otherBankFeesFinanced: false,
  monthlyFee: '',
  financedFees: '',
  upfrontFees: '',
  brokerage: {
    method: EnumsFinancialMethod.Dollar,
    amount: '',
    percentage: '',
  },
  regularRepaymentAdjustment: '',
  itcApplies: false,
  structuredPayments: [],
  notes: '',
  repaymentType: EnumsRepaymentType.PrincipalAndInterest,
};
