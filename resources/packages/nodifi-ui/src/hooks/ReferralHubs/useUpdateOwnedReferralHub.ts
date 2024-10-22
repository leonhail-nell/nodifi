import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface UpdateReferralHubParam {
  data: {
    phone?: string;
    email?: string;
    description?: string;
  };
}

export const useUpdateOwnedReferralHub = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useUpdateReferralHub'],
    mutationFn: (request: UpdateReferralHubParam) => client.patch(`referral-hubs/owned`, request.data),
    onSuccess: () => queryClient.resetQueries({ queryKey: ['referral-hubs', 'owned'] }),
  });
};
