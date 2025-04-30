import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useAccessibleGroups = () => {
  return useQuery<App.Data.Groups.GroupListData[]>({
    queryKey: ['users', 'accessible-groups'],
    queryFn: () => clientApi.get('users/accessible-groups'),
  });
};
