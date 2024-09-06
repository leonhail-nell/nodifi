import { useHttpClientContext } from '@/providers';
import { Rates } from '@/types';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface UpdateReferralHubParam {
  id?: string;
  rates: Rates[];
}

export const useUpdateOwnedReferralHubAgreement = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useUpdateOwnedReferralHubAgreement'],
    mutationFn: (request: UpdateReferralHubParam) =>
      client.patch(`referral-hubs/owned/agreements/${request.id}`, { rates: request.rates }),
    onSuccess: () => {
      queryClient.resetQueries({ queryKey: ['useGetReferralHubAgreement'] });
      queryClient.resetQueries({ queryKey: ['useGetOwnedReferralHubAgreements'] });
    },
  });
};
