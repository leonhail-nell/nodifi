import { clientApi } from '@nodifi/client-api';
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
  return useQuery<App.Data.UserListData[]>({
    queryKey: ['users', 'accessible-users', filter, groupId],
    queryFn: () => clientApi.get('users/accessible-users', { filter, groupId }),
    enabled: enabled,
  });
};
