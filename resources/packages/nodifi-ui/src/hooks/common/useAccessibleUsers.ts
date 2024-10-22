import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useAccessibleUsers = ({
  filter,
  groupId,
  enabled = true,
}: {
  filter?: string;
  groupId?: string;
  enabled?: boolean;
}) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.UserListData[]>({
    queryKey: ['users', 'accessible-users', filter, groupId],
    queryFn: () => client.get('users/accessible-users', { filter, groupId }),
    enabled: enabled,
  });
};
