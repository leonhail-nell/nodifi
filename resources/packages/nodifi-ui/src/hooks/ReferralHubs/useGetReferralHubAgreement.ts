import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export const useGetReferralHubAgreement = (id?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['referral-hubs', id, 'agreement'],
    queryFn: (): Promise<App.ReferralHubs.Data.ReferralHubAgreementMetaData> =>
      client.get(`referral-hubs/${id}/agreement`),
    enabled: !!id,
    ...options,
  });
};
