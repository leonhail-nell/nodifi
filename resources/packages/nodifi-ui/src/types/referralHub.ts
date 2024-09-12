import { TypeOfEnumsReferralHubsReferralHubLoanType } from './enums';

export type TypeofReferralHubFilter = {
  name?: string;
  loanTypes: TypeOfEnumsReferralHubsReferralHubLoanType[];
  hasAgreement?: boolean;
};
