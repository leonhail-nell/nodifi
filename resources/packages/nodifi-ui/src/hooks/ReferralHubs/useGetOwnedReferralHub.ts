import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetOwnedReferralHub = (options?: { useErrorBoundary: boolean }) => {
  return useQuery({
    queryKey: ['referral-hubs', 'owned'],
    queryFn: (): Promise<App.ReferralHubs.Data.ReferralHubData> => clientApi.get('referral-hubs/owned'),
    ...options,
  });
};
