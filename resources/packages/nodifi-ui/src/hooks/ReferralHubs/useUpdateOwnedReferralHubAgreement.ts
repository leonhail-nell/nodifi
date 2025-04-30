import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { Rates } from '../../types';

interface UpdateReferralHubParam {
  id?: string;
  rates: Rates[];
}

export const useUpdateOwnedReferralHubAgreement = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useUpdateOwnedReferralHubAgreement'],
    mutationFn: (request: UpdateReferralHubParam) =>
      clientApi.patch(`referral-hubs/owned/agreements/${request.id}`, { rates: request.rates }),
    onSuccess: () => {
      queryClient.resetQueries({ queryKey: ['referral-hubs'] });
    },
  });
};
