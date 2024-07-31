import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface UpdateReferralHubParam {
  referralHubId?: string;
  data: {
    phone?: string;
    email?: string;
    description?: string;
  };
}

export const useUpdateReferralHub = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useUpdateReferralHub'],
    mutationFn: (request: UpdateReferralHubParam) =>
      client.patch(`referral-hubs/${request.referralHubId}`, request.data),
    onSuccess: () => queryClient.resetQueries({ queryKey: ['useGetReferralHub'] }),
  });
};
