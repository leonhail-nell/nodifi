import SvgIcon from '@mui/material/SvgIcon';
import { TypeOfNodifiBrokerBibleEnumsApplicationType } from '@nodifi/types';
import { ApplicantType, LoanType } from '../constants';

export type LoanMapType = {
  [key in TypeOfNodifiBrokerBibleEnumsApplicationType]?: {
    loanType: TypeOfLoanType;
    applicantType: TypeOfApplicantType;
    icon: typeof SvgIcon;
  };
};

export type KeyOfLoanType = keyof typeof LoanType;
export type TypeOfLoanType = (typeof LoanType)[KeyOfLoanType];

export type KeyOfApplicantType = keyof typeof ApplicantType;
export type TypeOfApplicantType = (typeof ApplicantType)[KeyOfApplicantType];
