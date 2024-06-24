import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useGetReferralHubOwner = () => {
  const { client } = useHttpClientContext();

  return useQuery<App.ReferralHubs.Data.ReferralHubData>({
    queryKey: ['useGetReferralHubOwner'],
    queryFn: () => client.get('referral-hubs/owned'),
  });
};
