import { TypeOfEnumsReferralHubsReferralHubFeeType } from '@nodifi/types';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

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
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: useUpdateCpddDetailsRequest) =>
      client.patch(`applications/${application}/enablement/cpdd`, data),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries(['applications', application]);
    },
  });
};
