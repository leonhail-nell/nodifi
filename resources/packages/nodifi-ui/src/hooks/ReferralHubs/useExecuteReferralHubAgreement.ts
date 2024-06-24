import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface ExecuteReferralHubAgreementRequest {
  referralHub?: string;
}

export const useExecuteReferralHubAgreement = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ referralHub }: ExecuteReferralHubAgreementRequest) =>
      client.post(`referral-hubs/${referralHub}/agreement/execute`),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['useGetReferralHubAgreement'] });
      queryClient.invalidateQueries({ queryKey: ['useGetOwnedReferralHubAgreement'] });
      queryClient.invalidateQueries({ queryKey: ['useInfiniteReferralHubs'] });
    },
  });
};
