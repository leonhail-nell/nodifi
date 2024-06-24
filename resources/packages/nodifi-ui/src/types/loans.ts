import { ApplicantType, LoanType } from '@/constants';
import { SvgIconComponent } from '@mui/icons-material';
import { TypeOfNodifiBrokerBibleEnumsApplicationType } from './enums';

export type LoanMapType = {
  [key in TypeOfNodifiBrokerBibleEnumsApplicationType]?: {
    loanType: TypeOfLoanType;
    applicantType: TypeOfApplicantType;
    icon: SvgIconComponent;
  };
};

export type KeyOfLoanType = keyof typeof LoanType;
export type TypeOfLoanType = (typeof LoanType)[KeyOfLoanType];

export type KeyOfApplicantType = keyof typeof ApplicantType;
export type TypeOfApplicantType = (typeof ApplicantType)[KeyOfApplicantType];
