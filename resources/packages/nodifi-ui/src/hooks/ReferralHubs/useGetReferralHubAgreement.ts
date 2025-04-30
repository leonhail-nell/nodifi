import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetReferralHubAgreement = (id?: string, options?: { useErrorBoundary: boolean }) => {
  return useQuery({
    queryKey: ['referral-hubs', id, 'agreement'],
    queryFn: (): Promise<App.ReferralHubs.Data.ReferralHubAgreementMetaData> =>
      clientApi.get(`referral-hubs/${id}/agreement`),
    enabled: !!id,
    ...options,
  });
};
