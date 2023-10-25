import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useAccessibleUsers = (filter: string) => {
  const { client } = useHttpClientContext();

  return useQuery<Array<App.Data.UserListData>>({
    queryKey: ['getAccessibleUsers', filter],
    queryFn: () => client.get('users/accessible-users', { filter }),
  });
};
