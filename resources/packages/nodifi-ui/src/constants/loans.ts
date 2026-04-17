import Business from '@mui/icons-material/Business';
import CarRental from '@mui/icons-material/CarRental';
import Note from '@mui/icons-material/Note';
import Person from '@mui/icons-material/Person';
import Work from '@mui/icons-material/Work';
import {
  EnumsApplicationsProductType,
  NodifiBrokerBibleEnumsApplicationType,
  NodifiBrokerBibleEnumsIndustry,
  NodifiEnumValuesFrequency,
  TypeOfEnumsApplicationsApplicationFormType,
  TypeOfEnumsApplicationsProductType,
  TypeOfNodifiEnumValuesFrequency,
} from '@nodifi/types';
import { validProductTypes } from '@nodifi/utils';
import { LoanMapType } from '../types';

export const LoanType = {
  Secured: 'Secured',
  Unsecured: 'Unsecured',
  NoDoc: 'No Doc',
} as const;

export const ApplicantType = {
  Consumer: 'Consumer',
  Commercial: 'Commercial',
} as const;

export const AppLoanTypeMap = {
  [NodifiBrokerBibleEnumsApplicationType.ConsumerAsset]: 'Consumer',
  [NodifiBrokerBibleEnumsApplicationType.PersonalLoan]: 'Consumer',
  [NodifiBrokerBibleEnumsApplicationType.CommercialAsset]: 'Commercial',
  [NodifiBrokerBibleEnumsApplicationType.BusinessFunding]: 'Commercial',
};

export const AppLoanTypeNameMap = {
  [NodifiBrokerBibleEnumsApplicationType.ConsumerAsset]: 'Consumer Asset',
  [NodifiBrokerBibleEnumsApplicationType.CommercialAsset]: 'Commercial Asset',
  [NodifiBrokerBibleEnumsApplicationType.NoDoc]: 'Commercial Asset Low Doc',
  [NodifiBrokerBibleEnumsApplicationType.PersonalLoan]: 'Unsecured Consumer',
  [NodifiBrokerBibleEnumsApplicationType.BusinessFunding]: 'Unsecured Business Funding',
} as const;

export const IndustryNameMap = {
  [NodifiBrokerBibleEnumsIndustry.Medical]: 'Medical Specialist',
  [NodifiBrokerBibleEnumsIndustry.AlliedHealth]: 'Allied Health',
  [NodifiBrokerBibleEnumsIndustry.Pharmacy]: 'Pharmacists',
  [NodifiBrokerBibleEnumsIndustry.Specialist]: 'Specialist',
  [NodifiBrokerBibleEnumsIndustry.Accounting]: 'Accounting',
  [NodifiBrokerBibleEnumsIndustry.FinancialPlanning]: 'Financial Planning',
  [NodifiBrokerBibleEnumsIndustry.Legal]: 'Legal',
  [NodifiBrokerBibleEnumsIndustry.InsuranceBroking]: 'Insurance Broking',
  [NodifiBrokerBibleEnumsIndustry.FinanceBroking]: 'Finance Broking',
  [NodifiBrokerBibleEnumsIndustry.RealEstate]: 'Real Estate Agent',
  [NodifiBrokerBibleEnumsIndustry.CommercialConstruction]: 'Commercial Construction',
  [NodifiBrokerBibleEnumsIndustry.PreDevelopment]: 'Pre-Development',
  [NodifiBrokerBibleEnumsIndustry.VacantLand]: 'Vacant Land',
  [NodifiBrokerBibleEnumsIndustry.ResidualStock]: 'Residual Stock',
  [NodifiBrokerBibleEnumsIndustry.LeaseDoc]: 'Lease Doc',
  [NodifiBrokerBibleEnumsIndustry.SmallBusiness]: 'Small Business',
  [NodifiBrokerBibleEnumsIndustry.Commercial]: 'Commercial',
} as const;

export const ApplicantTypeMap: LoanMapType = {
  [NodifiBrokerBibleEnumsApplicationType.ConsumerAsset]: {
    loanType: LoanType.Secured,
    applicantType: ApplicantType.Consumer,
    icon: CarRental,
  },
  [NodifiBrokerBibleEnumsApplicationType.CommercialAsset]: {
    loanType: LoanType.Secured,
    applicantType: ApplicantType.Commercial,
    icon: Business,
  },
  [NodifiBrokerBibleEnumsApplicationType.NoDoc]: {
    loanType: LoanType.NoDoc,
    applicantType: ApplicantType.Commercial,
    icon: Note,
  },
  [NodifiBrokerBibleEnumsApplicationType.PersonalLoan]: {
    loanType: LoanType.Unsecured,
    applicantType: ApplicantType.Consumer,
    icon: Person,
  },
  [NodifiBrokerBibleEnumsApplicationType.BusinessFunding]: {
    loanType: LoanType.Unsecured,
    applicantType: ApplicantType.Commercial,
    icon: Work,
  },
};

export const ProductTypeOptions: { label: string; value: TypeOfEnumsApplicationsProductType }[] = [
  { label: 'Chattel Mortgage / SSA', value: 'chattel-mortgage-ssa' },
  { label: 'Consumer Asset Finance', value: 'consumer-loan' },
  { label: 'Consumer Personal Loan', value: 'personal-loan' },
  { label: 'Lease / Novated Lease', value: 'lease-novated-lease' },
  { label: 'Rental / Operating Lease', value: 'rental-operating-lease' },
  { label: 'Insurance Premium Funding', value: 'insurance-premium-funding' },
  { label: 'Cashflow / Business Funding', value: 'business-funding' },
  { label: 'Investment - Commercial Property', value: 'investment-commercial-property' },
] as const;

export const productTypeOptionsForApplication = (
  applicationFormType?: TypeOfEnumsApplicationsApplicationFormType,
  isForBusinessPurposes: boolean = false,
  options?: { commercialInvestmentEnabled?: boolean }
) => {
  if (applicationFormType === undefined) {
    return [];
  }

  return ProductTypeOptions.filter((o) =>
    (validProductTypes(applicationFormType, isForBusinessPurposes, options) as string[]).includes(o.value)
  );
};

export const LoanPaymentFrequencyOptions = (
  type: TypeOfEnumsApplicationsProductType
): { label: string; value: TypeOfNodifiEnumValuesFrequency }[] => {
  switch (type) {
    case EnumsApplicationsProductType.ChattelMortgageSSA:
      return [
        { label: 'Weekly', value: NodifiEnumValuesFrequency.Weekly },
        { label: 'Monthly', value: NodifiEnumValuesFrequency.Monthly },
        { label: 'Quarterly', value: NodifiEnumValuesFrequency.Quarterly },
        { label: 'Half Yearly', value: NodifiEnumValuesFrequency.HalfYearly },
        { label: 'Yearly', value: NodifiEnumValuesFrequency.Annual },
        { label: 'Structured', value: NodifiEnumValuesFrequency.Structured },
      ];
    case EnumsApplicationsProductType.LeaseNovatedLease:
    case EnumsApplicationsProductType.RentalOperatingLease:
      return [
        { label: 'Monthly', value: NodifiEnumValuesFrequency.Monthly },
        { label: 'Quarterly', value: NodifiEnumValuesFrequency.Quarterly },
        { label: 'Half Yearly', value: NodifiEnumValuesFrequency.HalfYearly },
        { label: 'Yearly', value: NodifiEnumValuesFrequency.Annual },
        { label: 'Structured', value: NodifiEnumValuesFrequency.Structured },
      ];
    case EnumsApplicationsProductType.InsurancePremiumFunding:
      return [
        { label: 'Weekly', value: NodifiEnumValuesFrequency.Weekly },
        { label: 'Fortnightly', value: NodifiEnumValuesFrequency.Fortnightly },
        { label: 'Monthly', value: NodifiEnumValuesFrequency.Monthly },
        { label: 'Quarterly', value: NodifiEnumValuesFrequency.Quarterly },
        { label: 'Half Yearly', value: NodifiEnumValuesFrequency.HalfYearly },
        { label: 'Yearly', value: NodifiEnumValuesFrequency.Annual },
        { label: 'Structured', value: NodifiEnumValuesFrequency.Structured },
      ];
    case EnumsApplicationsProductType.ConsumerLoan:
    case EnumsApplicationsProductType.PersonalLoan:
    case EnumsApplicationsProductType.BusinessFunding:
      return [
        { label: 'Weekly', value: NodifiEnumValuesFrequency.Weekly },
        { label: 'Fortnightly', value: NodifiEnumValuesFrequency.Fortnightly },
        { label: 'Monthly', value: NodifiEnumValuesFrequency.Monthly },
      ];
    case EnumsApplicationsProductType.InvestmentCommercialProperty:
      return [
        { label: 'Monthly', value: NodifiEnumValuesFrequency.Monthly },
        { label: 'Quarterly', value: NodifiEnumValuesFrequency.Quarterly },
        { label: 'Half Yearly', value: NodifiEnumValuesFrequency.HalfYearly },
        { label: 'Yearly', value: NodifiEnumValuesFrequency.Annual },
      ];
  }
};

export const isRequiredAmountEnabled = (productType?: TypeOfEnumsApplicationsProductType | null) =>
  productType === EnumsApplicationsProductType.PersonalLoan ||
  productType === EnumsApplicationsProductType.BusinessFunding ||
  productType === EnumsApplicationsProductType.InsurancePremiumFunding;
