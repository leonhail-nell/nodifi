import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { Rates } from '../../types';

interface UpdateReferralSetttingsParam {
  data: {
    available?: boolean;
    rates?: Rates[];
  };
}

export const useUpdateReferralSettings = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useUpdateReferralSettings'],
    mutationFn: (request: UpdateReferralSetttingsParam) =>
      clientApi.patch(`referral-hubs/owned/settings`, request.data),
    onSuccess: () => queryClient.resetQueries({ queryKey: ['referral-hubs'] }),
  });
};
