import { useHttpClientContext } from '@/providers';
import { TypeOfEnumsReferralHubsReferralHubFeeType, TypeOfEnumsReferralHubsReferralHubLoanType } from '@/types/enums';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type FlatFee = {
  minimumNaf: string | null;
  maximumNaf: string | null;
  feePaid: string | null;
};

type PercentageFee = {
  amount: string | null;
  maximum: string | null;
};

type Rates = {
  loanType: TypeOfEnumsReferralHubsReferralHubLoanType;
  feeType: TypeOfEnumsReferralHubsReferralHubFeeType;
  fees: Array<FlatFee | PercentageFee>;
};

interface UpdateReferralSetttingsParam {
  data: {
    available?: boolean;
    rates?: Rates[];
  };
}

export const useUpdateReferralSettings = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useUpdateReferralSettings'],
    mutationFn: (request: UpdateReferralSetttingsParam) => client.patch(`referral-hubs/owned/settings`, request.data),
    onSuccess: () => {
      queryClient.resetQueries({ queryKey: ['useGetReferralHub'] });
      queryClient.resetQueries({ queryKey: ['useGetOwnedReferralHub'] });
    },
  });
};
