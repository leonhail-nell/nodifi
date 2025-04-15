import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export const useGetReferralHub = (id?: string) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['referral-hubs', id],
    queryFn: (): Promise<App.ReferralHubs.Data.ReferralHubData> => client.get(`referral-hubs/${id}`),
    enabled: !!id,
  });
};
