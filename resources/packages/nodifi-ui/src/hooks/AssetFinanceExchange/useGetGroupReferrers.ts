import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export const useGetGroupReferrers = (groupId: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ReferralHubs.Data.Responses.ReferrerData[]>({
    queryKey: ['referral-hubs', 'owned', 'available-referrers', groupId],
    queryFn: () => client.get(`referral-hubs/owned/available-referrers/${groupId}`),
    ...options,
    enabled: !!groupId,
  });
};
