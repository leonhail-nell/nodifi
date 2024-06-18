import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useGetReferralHubAgreement = (id?: string) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['useGetReferralHubAgreement', id],
    queryFn: (): Promise<App.ReferralHubs.Data.ReferralHubAgreementMetaData> =>
      client.get(`referral-hubs/${id}/agreement`),
    enabled: !!id,
  });
};
