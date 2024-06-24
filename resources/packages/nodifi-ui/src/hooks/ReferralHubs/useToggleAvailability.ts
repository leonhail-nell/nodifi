import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useToggleReferralHubAvailability = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: () => client.post('referral-hubs/owned/toggle-availability'),
    onSuccess: () => queryClient.invalidateQueries(['useGetReferralHubOwner']),
  });
};
