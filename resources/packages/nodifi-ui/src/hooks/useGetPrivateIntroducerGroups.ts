import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetPrivateIntroducerGroups = (options?: { throwOnError: boolean }) => {
  return useQuery<App.Data.Groups.GroupListData[]>({
    queryKey: ['referral-hubs', 'owned', 'private-introducer-groups'],
    queryFn: () => clientApi.get('referral-hubs/owned/private-introducer-groups'),
    ...options,
  });
};
