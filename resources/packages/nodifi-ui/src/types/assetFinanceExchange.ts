import { TypeOfEnumsReferralHubsReferralHubFeeType, TypeOfEnumsReferralHubsReferralHubLoanType } from '@nodifi/types';

export type DashboardFiltersType = {
  dateFrom: {
    active: boolean;
    value: string | null;
  };
  dateTo: {
    active: boolean;
    value: string | null;
  };
  user: {
    active: boolean;
    value: string;
  };
  referralHub: {
    active: boolean;
    value: string;
  };
  statuses: {
    active: boolean;
    value: string[];
  };
};

export type OverviewFiltersType = {
  interval: {
    active: boolean;
    value: string;
  };
  referralHub: {
    active: boolean;
    value: string;
  };
  showOwnReferrals: {
    active: boolean;
    value: string;
  };
};

export type FlatFee = {
  minimumNaf: string | null;
  maximumNaf: string | null;
  feePaid: string | null;
};

export type PercentageFee = {
  amount: string | null;
  maximum: string | null;
};

export type Rates = {
  loanType: TypeOfEnumsReferralHubsReferralHubLoanType;
  feeType: TypeOfEnumsReferralHubsReferralHubFeeType;
  fees: Array<FlatFee | PercentageFee>;
};
