import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useGetReferralPartners = (options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.Groups.GroupListData[]>({
    queryKey: ['referral-hubs', 'owned', 'available-groups'],
    queryFn: () => client.get(`referral-hubs/owned/available-groups`),
    ...options,
  });
};
