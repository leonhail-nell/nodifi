import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

export const useToggleReferralHubAvailability = () => {
  return useMutation({
    mutationFn: () => clientApi.post('referral-hubs/owned/toggle-availability'),
  });
};
