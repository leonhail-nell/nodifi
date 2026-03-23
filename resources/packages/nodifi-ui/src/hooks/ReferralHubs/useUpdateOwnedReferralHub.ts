import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

interface UpdateReferralHubParam {
  data: {
    phone?: string;
    email?: string;
    description?: string;
  };
}

export const useUpdateOwnedReferralHub = () => {
  return useMutation({
    mutationKey: ['useUpdateReferralHub'],
    mutationFn: (request: UpdateReferralHubParam) => clientApi.patch(`referral-hubs/owned`, request.data),
  });
};
