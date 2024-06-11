import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useGetReferralHub = (id?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ReferralHubs.Data.ReferralHubData>({
    queryKey: ['useGetReferralHub', id],
    queryFn: () => client.get(`referral-hubs/${id}`),
    enabled: !!id,
  });
};
