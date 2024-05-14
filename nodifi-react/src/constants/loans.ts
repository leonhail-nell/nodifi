import { LoanMapType } from '@/types';
import { NodifiBrokerBibleEnumsIndustry, NodifiEnumValuesAppLoanType } from '@/types/enums';
import { Business, CarRental, Note, Person, Work } from '@mui/icons-material';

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
  [NodifiEnumValuesAppLoanType.ConsumerAsset]: 'Consumer',
  [NodifiEnumValuesAppLoanType.PersonalLoan]: 'Consumer',
  [NodifiEnumValuesAppLoanType.CommercialAsset]: 'Commercial',
  [NodifiEnumValuesAppLoanType.BusinessFunding]: 'Commercial',
};

export const AppLoanTypeNameMap = {
  [NodifiEnumValuesAppLoanType.ConsumerAsset]: 'Consumer Asset',
  [NodifiEnumValuesAppLoanType.CommercialAsset]: 'Commercial Asset',
  [NodifiEnumValuesAppLoanType.NoDoc]: 'Commercial Asset Low Doc',
  [NodifiEnumValuesAppLoanType.PersonalLoan]: 'Unsecured Consumer',
  [NodifiEnumValuesAppLoanType.BusinessFunding]: 'Unsecured Business Funding',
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
  [NodifiEnumValuesAppLoanType.ConsumerAsset]: {
    loanType: LoanType.Secured,
    applicantType: ApplicantType.Consumer,
    icon: CarRental,
  },
  [NodifiEnumValuesAppLoanType.CommercialAsset]: {
    loanType: LoanType.Secured,
    applicantType: ApplicantType.Commercial,
    icon: Business,
  },
  [NodifiEnumValuesAppLoanType.NoDoc]: {
    loanType: NodifiEnumValuesAppLoanType.NoDoc,
    applicantType: ApplicantType.Commercial,
    icon: Note,
  },
  [NodifiEnumValuesAppLoanType.PersonalLoan]: {
    loanType: LoanType.Unsecured,
    applicantType: ApplicantType.Consumer,
    icon: Person,
  },
  [NodifiEnumValuesAppLoanType.BusinessFunding]: {
    loanType: LoanType.Unsecured,
    applicantType: ApplicantType.Commercial,
    icon: Work,
  },
};
