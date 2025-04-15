import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

interface ExecuteReferralHubAgreementRequest {
  referralHub?: string;
}

export const useExecuteReferralHubAgreement = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ referralHub }: ExecuteReferralHubAgreementRequest) =>
      client.post(`referral-hubs/${referralHub}/agreement/execute`),
    onSuccess: () => queryClient.resetQueries({ queryKey: ['referral-hubs'] }),
  });
};
