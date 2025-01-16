import { LoanMapType } from '@/types';
import { NodifiBrokerBibleEnumsApplicationType, NodifiBrokerBibleEnumsIndustry } from '@/types/enums';
import Business from '@mui/icons-material/Business';
import CarRental from '@mui/icons-material/CarRental';
import Note from '@mui/icons-material/Note';
import Person from '@mui/icons-material/Person';
import Work from '@mui/icons-material/Work';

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
