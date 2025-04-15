import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export const useToggleReferralHubAvailability = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: () => client.post('referral-hubs/owned/toggle-availability'),
    onSuccess: () => queryClient.invalidateQueries(['referral-hubs', 'owned']),
  });
};
