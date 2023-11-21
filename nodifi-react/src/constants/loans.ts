import { LoanMapType } from '@/types';
import { NodifiEnumValuesAppLoanType } from '@/types/enums';
import { Business, CarRental, Person, Work } from '@mui/icons-material';

export const LoanType = {
  Secured: 'Secured',
  Unsecured: 'Unsecured',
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
  [NodifiEnumValuesAppLoanType.PersonalLoan]: 'Unsecured Consumer',
  [NodifiEnumValuesAppLoanType.BusinessFunding]: 'Unsecured Business Funding',
} as const;

export const ApplicantTypeMap: LoanMapType = {
  [NodifiEnumValuesAppLoanType.ConsumerAsset]: {
    loanType: LoanType.Secured,
    applicantType: ApplicantType.Consumer,
    icon: CarRental,
  },
  [NodifiEnumValuesAppLoanType.PersonalLoan]: {
    loanType: LoanType.Unsecured,
    applicantType: ApplicantType.Consumer,
    icon: Person,
  },
  [NodifiEnumValuesAppLoanType.CommercialAsset]: {
    loanType: LoanType.Secured,
    applicantType: ApplicantType.Commercial,
    icon: Business,
  },
  [NodifiEnumValuesAppLoanType.BusinessFunding]: {
    loanType: LoanType.Unsecured,
    applicantType: ApplicantType.Commercial,
    icon: Work,
  },
};
