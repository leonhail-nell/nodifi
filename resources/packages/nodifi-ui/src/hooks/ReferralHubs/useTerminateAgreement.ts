import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface TerminateAgreementParams {
  id?: string;
}

export const useTerminateAgreement = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useTerminateAgreement'],
    mutationFn: (request: TerminateAgreementParams) => client.put(`referral-hubs/owned/agreements/${request.id}`),
    onSuccess: () => {
      queryClient.resetQueries({ queryKey: ['useGetOwnedReferralHubAgreement'] });
      queryClient.resetQueries({ queryKey: ['useGetOwnedReferralHubAgreements'] });
    },
  });
};
