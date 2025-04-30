import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetOwnedReferralHubAgreement = (id?: string, options?: { useErrorBoundary: boolean }) => {
  return useQuery({
    queryKey: ['referral-hubs', 'owned', 'agreements', id],
    queryFn: (): Promise<App.ReferralHubs.Data.ReferralHubAgreementMetaData> =>
      clientApi.get(`referral-hubs/owned/agreements/${id}`),
    enabled: !!id,
    ...options,
  });
};
