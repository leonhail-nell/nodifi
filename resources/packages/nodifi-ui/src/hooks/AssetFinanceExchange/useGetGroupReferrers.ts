import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetGroupReferrers = (groupId: string, options?: { throwOnError?: boolean; enabled?: boolean }) => {
  return useQuery<App.ReferralHubs.Data.Responses.ReferrerData[]>({
    queryKey: ['referral-hubs', 'owned', 'available-referrers', groupId],
    queryFn: () => clientApi.get(`referral-hubs/owned/available-referrers/${groupId}`),
    ...options,
    enabled: !!groupId && options?.enabled,
  });
};
