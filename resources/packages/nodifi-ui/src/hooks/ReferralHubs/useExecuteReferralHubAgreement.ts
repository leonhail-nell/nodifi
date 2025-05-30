import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface ExecuteReferralHubAgreementRequest {
  referralHub?: string;
}

export const useExecuteReferralHubAgreement = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ referralHub }: ExecuteReferralHubAgreementRequest) =>
      clientApi.post(`referral-hubs/${referralHub}/agreement/execute`),
    onSuccess: () => queryClient.invalidateQueries({ queryKey: ['referral-hubs'] }),
  });
};
