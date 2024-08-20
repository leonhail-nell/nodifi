import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useGetReferralHub = (id?: string) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['useGetReferralHub', id],
    queryFn: (): Promise<App.ReferralHubs.Data.ReferralHubData> => client.get(`referral-hubs/${id}`),
    enabled: !!id,
  });
};
