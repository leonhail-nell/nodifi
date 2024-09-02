import { useHttpClientContext } from '@/providers';
import { Rates } from '@/types';
import { useMutation, useQueryClient } from '@tanstack/react-query';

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
