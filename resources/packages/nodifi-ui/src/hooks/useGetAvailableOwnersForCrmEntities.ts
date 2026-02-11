import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
import { Paginator } from '../types';

export const useGetAvailableOwnersForCrmEntities = ({ enabled }: { enabled?: boolean }) => {
  return useQuery<Paginator<App.Data.UserListData>>({
    queryKey: ['users', 'available-owners'],
    queryFn: () => clientApi.get('users/available-owners'),
    enabled,
  });
};
