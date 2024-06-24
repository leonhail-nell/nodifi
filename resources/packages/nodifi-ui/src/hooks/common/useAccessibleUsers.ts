import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useAccessibleUsers = (filter?: string, groupId?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.UserListData[]>({
    queryKey: ['getAccessibleUsers', filter, groupId],
    queryFn: () => client.get('users/accessible-users', { filter, groupId }),
  });
};
