import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface UpdateReferralHubParam {
  data: {
    phone?: string;
    email?: string;
    description?: string;
  };
}

export const useUpdateOwnedReferralHub = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useUpdateReferralHub'],
    mutationFn: (request: UpdateReferralHubParam) => clientApi.patch(`referral-hubs/owned`, request.data),
    onSuccess: () => queryClient.resetQueries({ queryKey: ['referral-hubs', 'owned'] }),
  });
};
