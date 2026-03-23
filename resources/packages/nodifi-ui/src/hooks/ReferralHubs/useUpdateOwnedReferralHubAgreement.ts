import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { Rates } from '../../types';

interface UpdateReferralHubParam {
  id?: string;
  rates: Rates[];
}

export const useUpdateOwnedReferralHubAgreement = () => {
  return useMutation({
    mutationKey: ['useUpdateOwnedReferralHubAgreement'],
    mutationFn: (request: UpdateReferralHubParam) =>
      clientApi.patch(`referral-hubs/owned/agreements/${request.id}`, { rates: request.rates }),
  });
};
