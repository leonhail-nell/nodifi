import { clientApi } from '@nodifi/client-api';
import { TypeOfEnumsReferralHubsReferralHubFeeType } from '@nodifi/types';
import { useMutation } from '@tanstack/react-query';

type useUpdateCpddDetailsRequest = {
  application?: string;
  data: {
    meetsTargetMarketDetermination: boolean | null;
    whyCustomerDoesNotMeetTargetMarket?: string;
    payingReferralFees: boolean | null;
    referralPartnerName?: string;
    referralFeeMethod?: TypeOfEnumsReferralHubsReferralHubFeeType;
    referralFeeEstimate?: string;
    hasChangingCircumstances: boolean | null;
    changingCircumstancesDetails?: string;
  };
};

export const useUpdateCpddDetails = () => {
  return useMutation({
    mutationFn: ({ application, data }: useUpdateCpddDetailsRequest) =>
      clientApi.patch(`applications/${application}/enablement/cpdd`, data),
  });
};
