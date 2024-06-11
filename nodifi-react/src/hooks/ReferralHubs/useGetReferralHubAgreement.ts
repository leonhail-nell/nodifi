import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useGetReferralHubAgreement = (id?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['useGetReferralHubAgreement', id],
    queryFn: (): Promise<App.ReferralHubs.Data.ReferralHubAgreementMetaData> =>
      client.get(`referral-hubs/owned/agreements/${id}`),
    enabled: !!id,
    ...options,
  });
};
