import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useGetOwnedReferralHub = (options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['referral-hubs', 'owned'],
    queryFn: (): Promise<App.ReferralHubs.Data.ReferralHubData> => client.get('referral-hubs/owned'),
    ...options,
  });
};
