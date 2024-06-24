import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useGetOwnedReferralHub = () => {
  const { client } = useHttpClientContext();

  return useQuery<App.ReferralHubs.Data.ReferralHubData>({
    queryKey: ['useGetOwnedReferralHub'],
    queryFn: () => client.get('referral-hubs/owned'),
  });
};
