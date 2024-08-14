import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useGetOwnedReferralHub = (options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ReferralHubs.Data.ReferralHubData>({
    queryKey: ['useGetOwnedReferralHub'],
    queryFn: () => client.get('referral-hubs/owned'),
    ...options,
  });
};
