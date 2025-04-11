import { TypeOfEnumsReferralHubsReferralHubLoanType } from '@nodifi/types';

export type TypeofReferralHubFilter = {
  name?: string;
  loanTypes: TypeOfEnumsReferralHubsReferralHubLoanType[];
  hasAgreement?: boolean;
};
