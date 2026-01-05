import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useToggleReferralHubAvailability = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: () => clientApi.post('referral-hubs/owned/toggle-availability'),
    onSuccess: () => queryClient.invalidateQueries({ queryKey: ['referral-hubs', 'owned'] }),
  });
};
