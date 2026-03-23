import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { Rates } from '../../types';

interface UpdateReferralSetttingsParam {
  data: {
    available?: boolean;
    rates?: Rates[];
  };
}

export const useUpdateReferralSettings = () => {
  return useMutation({
    mutationKey: ['useUpdateReferralSettings'],
    mutationFn: (request: UpdateReferralSetttingsParam) =>
      clientApi.patch(`referral-hubs/owned/settings`, request.data),
  });
};
