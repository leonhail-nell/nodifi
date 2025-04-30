import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetReferralPartners = (options?: { useErrorBoundary: boolean }) => {
  return useQuery<App.Data.Groups.GroupListData[]>({
    queryKey: ['referral-hubs', 'owned', 'available-groups'],
    queryFn: () => clientApi.get(`referral-hubs/owned/available-groups`),
    ...options,
  });
};
