import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export const useGetOwnedReferralHubAgreement = (id?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['referral-hubs', 'owned', 'agreements', id],
    queryFn: (): Promise<App.ReferralHubs.Data.ReferralHubAgreementMetaData> =>
      client.get(`referral-hubs/owned/agreements/${id}`),
    enabled: !!id,
    ...options,
  });
};
